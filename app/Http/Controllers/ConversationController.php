<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\MatchModel;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConversationController extends Controller
{
    public function __construct(
        private ChatService $chat,
    ) {
        //
    }

    /**
     * Main chat UI — conversation list + optional active conversation embedded.
     */
    public function inbox(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $conversationsPayload = $this->chat->conversationSummariesForUser($user);

        $matchUsers = [];
        if (config('messaging.requires_match', true)) {
            $rows = MatchModel::query()
                ->where(fn ($q) => $q->where('user_one_id', $user->id)->orWhere('user_two_id', $user->id))
                ->where(function ($q) {
                    $q->whereNotNull('discovery_unlocked_at')
                        ->orWhereIn('status', ['matched', 'mutual', 'active']);
                })
                ->get(['user_one_id', 'user_two_id']);

            $ids = $rows->map(fn (MatchModel $row) => $row->user_one_id === $user->id ? $row->user_two_id : $row->user_one_id)->unique()->values();

            $matches = User::query()
                ->whereIn('id', $ids)
                ->active()
                ->orderBy('first_name')
                ->limit(300)
                ->get(['users.id', 'users.first_name', 'users.last_name', 'users.username', 'users.slug', 'users.profile_photo_url']);

            foreach ($matches as $m) {
                if ($m->id === $user->id) {
                    continue;
                }

                if ($user->hasBlocked($m) || $user->isBlockedBy($m)) {
                    continue;
                }

                $matchUsers[] = [
                    'id' => $m->id,
                    'full_name' => trim("{$m->first_name} {$m->last_name}"),
                    'username' => $m->username,
                    'slug' => $m->slug,
                    'initials' => strtoupper(mb_substr((string) $m->first_name, 0, 1).mb_substr((string) $m->last_name, 0, 1)),
                    'avatar_url' => $m->profile_photo_url,
                ];
            }
        }

        return Inertia::render('Messages/Index', [
            'conversations' => $conversationsPayload,
            'matchUsers' => $matchUsers,
            'activeConversation' => null,
            'messages' => [],
            'pagination' => [
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => (int) config('messaging.messages_per_page', 50),
                'total' => 0,
            ],
            'requiresMatch' => (bool) config('messaging.requires_match', true),
            'editWindowMinutes' => (int) config('messaging.message_edit_minutes', 15),
            'authUserId' => $user->id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        /** @var User $user */
        $user = $request->user();
        $other = User::query()->findOrFail($data['user_id']);

        $conversation = $this->chat->openOrCreateConversation($user, $other);

        return redirect()->route('messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): Response
    {
        /** @var User $user */
        $user = $request->user();

        if (! $this->chat->userCanAccessConversation($user, $conversation)) {
            abort(403);
        }

        $perPage = (int) config('messaging.messages_per_page', 50);
        $paginator = $conversation->messages()
            ->with(['sender:id,first_name,last_name,username,slug,profile_photo_url'])
            ->orderByDesc('id')
            ->paginate($perPage);

        $messages = collect($paginator->items())
            ->reverse()
            ->values()
            ->map(fn ($m) => $this->chat->formatMessagePayload($m));

        $other = $conversation->otherParticipant($user);

        return Inertia::render('Messages/Index', [
            'conversations' => $this->chat->conversationSummariesForUser($user),
            'matchUsers' => [],
            'activeConversation' => [
                'id' => $conversation->id,
                'other_user' => $other ? [
                    'id' => $other->id,
                    'full_name' => $other->full_name,
                    'username' => $other->username,
                    'slug' => $other->slug,
                    'initials' => $other->initials,
                    'avatar_url' => $other->avatar_url,
                ] : null,
            ],
            'messages' => $messages,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'requiresMatch' => (bool) config('messaging.requires_match', true),
            'editWindowMinutes' => (int) config('messaging.message_edit_minutes', 15),
            'authUserId' => $user->id,
        ]);
    }
}
