<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use App\Models\User;
use App\Services\DailyDiscoveryService;
use App\Services\MatchingService;
use App\Support\PresenceVisibility;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MatchController extends Controller
{
    public function index(Request $request, DailyDiscoveryService $dailyDiscovery, MatchingService $matchingService): Response
    {
        /** @var User $user */
        $user = $request->user();

        $dailyDiscovery->ensureTodayDeck($user);

        $todayDeck = $dailyDiscovery->todayDeckMatches($user)->map(function (MatchModel $match) use ($user) {
            $other = $match->user_one_id === $user->id ? $match->userTwo : $match->userOne;

            return [
                'match_id' => $match->id,
                'compatibility_score' => $match->compatibility_score,
                'discovery_stage' => $match->discovery_stage,
                'discovery_unlocked_at' => $match->discovery_unlocked_at,
                'candidate' => $other ? [
                    'id' => $other->id,
                    'full_name' => $other->full_name,
                    'username' => $other->username,
                    'slug' => $other->slug,
                    'age' => $other->age,
                    'initials' => $other->initials,
                    'profile_photo_url' => $other->profile_photo_url,
                    'intention' => $other->intention,
                    'presence' => PresenceVisibility::payloadForSubject($user, $other),
                ] : null,
            ];
        })->values()->all();

        $savedMatches = MatchModel::query()
            ->where(function ($query) use ($user) {
                $query->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })
            ->whereNotNull('discovery_unlocked_at')
            ->with(['userOne', 'userTwo'])
            ->orderByDesc('compatibility_score')
            ->limit(24)
            ->get();

        $refinementTips = [
            'Answer the optional emotional prompts in onboarding to deepen your chemistry score.',
            'Complete the three-step discovery warmup before messaging — it keeps chats intentional.',
            'Your deck refreshes daily — fewer people, higher signal.',
            'Widen age or distance in profile preferences if you want a broader pool tomorrow.',
        ];

        return Inertia::render('Matches/Index', [
            'todayDeck' => $todayDeck,
            'deckMeta' => [
                'min' => (int) config('discovery.daily_min', 5),
                'max' => (int) config('discovery.daily_max', 12),
            ],
            'savedMatches' => $savedMatches,
            'refinementTips' => $refinementTips,
            'browsePreview' => $matchingService->suggestFor($user, 6)->values()->all(),
        ]);
    }
}
