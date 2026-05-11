<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class MatchingService
{
    public function suggestFor(User $user, int $limit = 12): Collection
    {
        $user->loadMissing('personalityAnswers');

        $preferences = $user->preference;

        $candidates = User::query()
            ->active()
            ->where('id', '!=', $user->id)
            ->where('is_hidden', false)
            ->when($preferences, function ($query) use ($preferences) {
                $query->whereNotNull('date_of_birth');

                if ($preferences->min_age) {
                    $query->whereDate('date_of_birth', '<=', now()->subYears($preferences->min_age));
                }

                if ($preferences->max_age) {
                    $query->whereDate('date_of_birth', '>=', now()->subYears($preferences->max_age + 1));
                }
            })
            ->with(['primaryMedia', 'personalityAnswers'])
            ->limit(80)
            ->get();

        return $candidates
            ->map(function (User $candidate) use ($user) {
                $scoreBreakdown = $this->scoreBreakdown($user, $candidate);
                $candidate->setAttribute('compatibility_score', round(array_sum($scoreBreakdown), 2));
                $candidate->setAttribute('score_breakdown', $scoreBreakdown);

                return $candidate;
            })
            ->sortByDesc('compatibility_score')
            ->take($limit)
            ->values();
    }

    private function scoreBreakdown(User $user, User $candidate): array
    {
        $interestScore = $this->interestScore($user, $candidate) * 32;
        $intentionScore = $this->intentionScore($user, $candidate) * 20;
        $activityScore = $this->activityScore($candidate) * 15;
        $profileScore = $this->profileQualityScore($candidate) * 8;
        $personalityScore = $this->personalityOverlapScore($user, $candidate) * 25;

        return [
            'interests' => $interestScore,
            'intention' => $intentionScore,
            'activity' => $activityScore,
            'profile_quality' => $profileScore,
            'personality' => $personalityScore,
        ];
    }

    private function personalityOverlapScore(User $user, User $candidate): float
    {
        $a = $user->personalityAnswers->pluck('value', 'key');
        $b = $candidate->personalityAnswers->pluck('value', 'key');

        if ($a->isEmpty() || $b->isEmpty()) {
            return 0.35;
        }

        $keys = $a->keys()->intersect($b->keys());

        if ($keys->isEmpty()) {
            return 0.2;
        }

        $matches = 0;
        foreach ($keys as $key) {
            if (mb_strtolower(trim((string) $a[$key])) === mb_strtolower(trim((string) $b[$key]))) {
                $matches++;
            }
        }

        return min(1.0, $matches / max($keys->count(), 1));
    }

    private function interestScore(User $user, User $candidate): float
    {
        $a = collect($user->interests ?? [])->map(fn ($v) => mb_strtolower((string) $v))->unique();
        $b = collect($candidate->interests ?? [])->map(fn ($v) => mb_strtolower((string) $v))->unique();

        if ($a->isEmpty() || $b->isEmpty()) {
            return 0.2;
        }

        $intersection = $a->intersect($b)->count();
        $union = $a->merge($b)->unique()->count();

        return $union > 0 ? ($intersection / $union) : 0;
    }

    private function intentionScore(User $user, User $candidate): float
    {
        if (! $user->intention || ! $candidate->intention) {
            return 0.25;
        }

        return mb_strtolower($user->intention) === mb_strtolower($candidate->intention) ? 1 : 0.35;
    }

    private function activityScore(User $candidate): float
    {
        if (! $candidate->last_active_at) {
            return 0.2;
        }

        $hours = $candidate->last_active_at->diffInHours(now());

        return match (true) {
            $hours <= 6 => 1.0,
            $hours <= 24 => 0.8,
            $hours <= 72 => 0.55,
            default => 0.25,
        };
    }

    private function profileQualityScore(User $candidate): float
    {
        $score = 0;
        $score += $candidate->bio ? 0.2 : 0;
        $score += $candidate->profile_photo_url ? 0.2 : 0;
        $score += ! empty($candidate->interests) ? 0.2 : 0;
        $score += $candidate->is_profile_completed ? 0.2 : 0;
        $score += ($candidate->personalityAnswers && $candidate->personalityAnswers->count() >= 5) ? 0.2 : 0;

        return min(1.0, $score);
    }
}
