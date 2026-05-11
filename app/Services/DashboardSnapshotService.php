<?php

namespace App\Services;

use App\Models\MatchModel;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardSnapshotService
{
    public function __construct(
        private MatchingService $matchingService,
        private ChatService $chatService,
        private DailyDiscoveryService $dailyDiscovery,
    ) {
        //
    }

    /**
     * @return array<string, mixed>
     */
    public function build(User $user): array
    {
        $user->load(['preference']);
        $user->loadCount([
            'media',
            'interestTopics as interests_count',
        ]);

        $this->dailyDiscovery->ensureTodayDeck($user);
        $deck = $this->dailyDiscovery->todayDeckMatches($user);
        $suggestions = $deck->map(function (MatchModel $m) use ($user) {
            $other = $m->user_one_id === $user->id ? $m->userTwo : $m->userOne;
            if (! $other) {
                return null;
            }
            $other->setAttribute('compatibility_score', $m->compatibility_score);
            $other->setAttribute('discovery_unlocked_at', $m->discovery_unlocked_at);
            $other->setAttribute('match_id', $m->id);

            return $other;
        })->filter()->values();

        $matchesCount = MatchModel::query()
            ->where(function ($query) use ($user) {
                $query->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })
            ->count();

        $conversationSummaries = $this->chatService->conversationSummariesForUser($user, 200);
        $recentChats = array_slice($conversationSummaries, 0, 6);
        $unreadChats = collect($conversationSummaries)->where('unread', true)->count();

        $notifications = $user->notifications()
            ->latest()
            ->limit(12)
            ->get();

        return [
            'profile' => $this->profileCard($user),
            'stats' => [
                'profile_completion' => $this->profileCompletionPercent($user),
                'matches' => $matchesCount,
                'conversations' => $user->conversations()->count(),
                'unread_notifications' => $user->unreadNotifications()->count(),
                'unread_messages' => $unreadChats,
            ],
            'recent_chats' => $recentChats,
            'notifications' => $this->formatNotifications($notifications),
            'suggested_matches' => $this->mapSuggestions($suggestions),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profileCard(User $user): array
    {
        return [
            'full_name' => $user->full_name,
            'username' => $user->username,
            'slug' => $user->slug,
            'bio' => $user->bio ? Str::limit(strip_tags((string) $user->bio), 160) : null,
            'intention' => $user->intention,
            'initials' => $user->initials,
            'avatar_url' => $user->avatar_url,
            'interests_count' => (int) ($user->interests_count ?? 0),
            'media_count' => (int) ($user->media_count ?? 0),
            'age' => $user->age,
            'joined_at_human' => $user->joined_at_human,
            'last_active_at_human' => $user->last_active_at_human,
        ];
    }

    private function profileCompletionPercent(User $user): int
    {
        $score = 0;
        $max = 0;

        $bump = function (bool $ok, int $weight) use (&$score, &$max) {
            $max += $weight;
            if ($ok) {
                $score += $weight;
            }
        };

        $bump((bool) $user->avatar_url, 20);
        $bump($user->bio && mb_strlen(trim(strip_tags((string) $user->bio))) >= 40, 20);
        $bump($user->interests_count >= 3, 15);
        $bump((bool) $user->intention, 10);
        $bump(($user->media_count ?? 0) >= 1, 15);
        $bump(true, 10); // registered basics present
        $bump((bool) $user->onboarded_at && $user->is_profile_completed, 10);

        return $max === 0 ? 0 : (int) round(100 * $score / $max);
    }

    /**
     * @param  Collection<int, DatabaseNotification>  $rows
     * @return array<int, array<string, mixed>>
     */
    private function formatNotifications(Collection $rows): array
    {
        return $rows->map(function ($n) {
            $data = is_array($n->data) ? $n->data : [];

            $label = match (class_basename($n->type)) {
                'NewChatMessageNotification' => isset($data['from_name'])
                    ? "New message from {$data['from_name']}"
                    : 'New message',
                default => Str::limit((string) ($data['message'] ?? $data['title'] ?? 'Something new happened'), 80),
            };

            return [
                'id' => $n->id,
                'type' => class_basename($n->type),
                'label' => $label,
                'preview' => $data['preview'] ?? null,
                'read_at' => $n->read_at,
                'created_at' => $n->created_at,
                'conversation_id' => $data['conversation_id'] ?? null,
            ];
        })->values()->all();
    }

    /**
     * @param  Collection<int, User>  $suggestions
     * @return array<int, array<string, mixed>>
     */
    private function mapSuggestions(Collection $suggestions): array
    {
        return $suggestions->map(static function (User $u) {
            return [
                'id' => $u->id,
                'slug' => $u->slug,
                'full_name' => $u->full_name,
                'initials' => $u->initials,
                'avatar_url' => $u->avatar_url,
                'score' => (int) round((float) $u->getAttribute('compatibility_score')),
                'match_id' => $u->getAttribute('match_id'),
                'discovery_unlocked' => (bool) $u->getAttribute('discovery_unlocked_at'),
            ];
        })->values()->all();
    }
}
