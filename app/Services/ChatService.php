<?php

namespace App\Services;

use App\Events\MessageDeletedEvent;
use App\Events\MessageSentEvent;
use App\Events\MessageUpdatedEvent;
use App\Models\Conversation;
use App\Models\MatchModel;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewChatMessageNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

class ChatService
{
    public function assertCanMessage(User $from, User $to): void
    {
        if ($from->id === $to->id) {
            throw new AccessDeniedHttpException('Cannot message yourself.');
        }

        if ($from->hasBlocked($to) || $from->isBlockedBy($to)) {
            throw new AccessDeniedHttpException('Messaging is blocked between these users.');
        }

        if (config('messaging.requires_match', true) && ! MatchModel::allowsMessagingBetween($from->id, $to->id)) {
            throw new AccessDeniedHttpException('Messaging is limited to matched members. Upgrade may unlock more options later.');
        }
    }

    public function findExistingDirectConversation(User $a, User $b): ?Conversation
    {
        $idsForA = DB::table('conversation_participants')
            ->where('user_id', $a->id)
            ->pluck('conversation_id');

        if ($idsForA->isEmpty()) {
            return null;
        }

        return Conversation::query()
            ->whereIn('id', $idsForA)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $b->id))
            ->has('participants', '=', 2)
            ->first();
    }

    public function openOrCreateConversation(User $from, User $to): Conversation
    {
        $this->assertCanMessage($from, $to);

        return DB::transaction(function () use ($from, $to) {
            $existing = $this->findExistingDirectConversation($from, $to);
            if ($existing) {
                return $existing;
            }

            $match = MatchModel::findForUsers($from->id, $to->id);

            $conversation = Conversation::create([
                'match_id' => $match?->id,
                'subject' => null,
                'last_message_at' => null,
            ]);

            $conversation->participants()->syncWithoutDetaching([$from->id, $to->id]);

            return $conversation;
        });
    }

    public function sendMessage(User $sender, Conversation $conversation, string $body): Message
    {
        if (! $conversation->participants()->where('users.id', $sender->id)->exists()) {
            throw new AccessDeniedHttpException('You are not in this conversation.');
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'body' => trim($body),
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        broadcast(new MessageSentEvent($message))->toOthers();

        $conversation->participants()->where('users.id', '!=', $sender->id)->each(function (User $recipient) use ($message, $sender, $conversation) {
            $recipient->notify(new NewChatMessageNotification($sender, $conversation, $message));
        });

        return $message->load('sender:id,first_name,last_name,username,slug,profile_photo_url');
    }

    public function updateMessage(User $user, Message $message, string $body): Message
    {
        if ($message->sender_id !== $user->id) {
            throw new AccessDeniedHttpException('You can only edit your own messages.');
        }

        if ($message->trashed()) {
            throw new AccessDeniedHttpException('This message was deleted.');
        }

        if (! $message->isEditableWithinWindow()) {
            throw new AccessDeniedHttpException('The edit window has expired.');
        }

        $message->update([
            'body' => trim($body),
            'edited_at' => now(),
            'edit_count' => $message->edit_count + 1,
        ]);

        try {
            broadcast(new MessageUpdatedEvent($message->fresh()));
        } catch (Throwable $e) {
            report($e);
        }

        return $message->load('sender:id,first_name,last_name,username,slug,profile_photo_url');
    }

    public function deleteMessage(User $user, Message $message): void
    {
        if ($message->sender_id !== $user->id) {
            throw new AccessDeniedHttpException('You can only delete your own messages.');
        }

        $conversationId = $message->conversation_id;
        $messageId = $message->id;

        $message->delete();

        try {
            broadcast(new MessageDeletedEvent($conversationId, $messageId));
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function formatMessagePayload(Message $m): array
    {
        $m->loadMissing('sender:id,first_name,last_name,username,slug,profile_photo_url');

        return [
            'id' => $m->id,
            'conversation_id' => $m->conversation_id,
            'sender_id' => $m->sender_id,
            'body' => $m->body,
            'edited_at' => $m->edited_at,
            'edit_count' => $m->edit_count,
            'created_at' => $m->created_at,
            'sender' => $m->sender ? [
                'id' => $m->sender->id,
                'full_name' => trim("{$m->sender->first_name} {$m->sender->last_name}"),
                'username' => $m->sender->username,
                'slug' => $m->sender->slug,
            ] : null,
        ];
    }

    public function userCanAccessConversation(User $user, Conversation $conversation): bool
    {
        return $conversation->participants()->where('users.id', $user->id)->exists();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function conversationSummariesForUser(User $user, int $limit = 40): array
    {
        return $user->conversations()
            ->with([
                'latestMessage.sender:id,first_name,last_name,username,slug,profile_photo_url',
                'participants' => fn ($q) => $q->withPivot(['last_read_at', 'muted_at']),
            ])
            ->orderByDesc('conversations.last_message_at')
            ->orderByDesc('conversations.updated_at')
            ->limit($limit)
            ->get()
            ->map(function (Conversation $c) use ($user) {
                $other = $c->participants->first(static fn ($p) => $p->id !== $user->id);
                $me = $c->participants->first(static fn ($p) => $p->id === $user->id);
                $last = $c->latestMessage;

                $lastRead = $me && $me->pivot?->last_read_at
                    ? Carbon::parse($me->pivot->last_read_at)
                    : null;

                $unread = $last && $other
                    && (int) $last->sender_id !== (int) $user->id
                    && ($lastRead === null || $last->created_at->greaterThan($lastRead));

                return [
                    'id' => $c->id,
                    'last_message_at' => $c->last_message_at,
                    'other_user' => $other ? [
                        'id' => $other->id,
                        'full_name' => trim("{$other->first_name} {$other->last_name}"),
                        'username' => $other->username,
                        'slug' => $other->slug,
                        'initials' => strtoupper(mb_substr((string) $other->first_name, 0, 1).mb_substr((string) $other->last_name, 0, 1)),
                        'avatar_url' => $other->profile_photo_url,
                    ] : null,
                    'preview' => $last ? mb_substr(strip_tags($last->body), 0, 80) : null,
                    'unread' => $unread,
                ];
            })
            ->values()
            ->all();
    }
}
