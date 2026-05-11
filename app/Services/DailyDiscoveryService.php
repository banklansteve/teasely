<?php

namespace App\Services;

use App\Models\DailyMatchDeckItem;
use App\Models\MatchModel;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DailyDiscoveryService
{
    public function __construct(
        private MatchingService $matching,
    ) {
        //
    }

    /**
     * Build today's curated deck if missing (idempotent per user per day).
     */
    public function ensureTodayDeck(User $user, ?CarbonInterface $on = null): void
    {
        $date = ($on ?? now())->toDateString();

        if (DailyMatchDeckItem::query()->where('user_id', $user->id)->where('deck_date', $date)->exists()) {
            return;
        }

        $min = max(1, (int) config('discovery.daily_min', 5));
        $max = max($min, (int) config('discovery.daily_max', 12));
        $target = random_int($min, $max);

        $candidates = $this->matching->suggestFor($user, $target * 4)->take($target);

        if ($candidates->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($user, $candidates, $date, $target): void {
            $position = 0;
            $promptPool = config('discovery.shared_prompts', []);

            foreach ($candidates->take($target) as $candidate) {
                $defaultPrompt = is_array($promptPool) && count($promptPool) > 0
                    ? (string) $promptPool[array_rand($promptPool)]
                    : 'What recharges you most in a busy week?';
                /** @var User $candidate */
                if ($candidate->id === $user->id) {
                    continue;
                }

                $pair = MatchModel::normalizedPairIds($user->id, $candidate->id);

                $match = MatchModel::query()->firstOrCreate(
                    [
                        'user_one_id' => $pair[0],
                        'user_two_id' => $pair[1],
                    ],
                    [
                        'compatibility_score' => (float) ($candidate->getAttribute('compatibility_score') ?? 0),
                        'status' => 'suggested',
                        'score_breakdown' => $candidate->getAttribute('score_breakdown'),
                        'matched_at' => now(),
                        'discovery_stage' => 'intro',
                        'discovery_progress' => [
                            'shared_prompt' => $defaultPrompt,
                            'prompt' => [],
                            'cards' => [],
                            'quiz' => [],
                        ],
                        'discovery_unlocked_at' => null,
                    ],
                );

                if (! $match->discovery_unlocked_at) {
                    $progress = $match->discovery_progress ?? [];
                    if (empty($progress['shared_prompt'])) {
                        $progress['shared_prompt'] = $defaultPrompt;
                    }
                    $progress['prompt'] ??= [];
                    $progress['cards'] ??= [];
                    $progress['quiz'] ??= [];

                    $match->forceFill([
                        'compatibility_score' => (float) ($candidate->getAttribute('compatibility_score') ?? $match->compatibility_score),
                        'score_breakdown' => $candidate->getAttribute('score_breakdown') ?? $match->score_breakdown,
                        'discovery_progress' => $progress,
                    ]);
                    $match->save();
                }

                DailyMatchDeckItem::query()->firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'deck_date' => $date,
                        'match_id' => $match->id,
                    ],
                    [
                        'position' => $position++,
                    ],
                );
            }
        });
    }

    /**
     * @return Collection<int, MatchModel>
     */
    public function todayDeckMatches(User $user, ?CarbonInterface $on = null): Collection
    {
        $date = ($on ?? now())->toDateString();

        $ids = DailyMatchDeckItem::query()
            ->where('user_id', $user->id)
            ->where('deck_date', $date)
            ->orderBy('position')
            ->pluck('match_id');

        if ($ids->isEmpty()) {
            return collect();
        }

        return MatchModel::query()
            ->whereIn('id', $ids)
            ->with([
                'userOne:id,first_name,last_name,username,slug,profile_photo_url,intention,last_active_at,show_online_status',
                'userTwo:id,first_name,last_name,username,slug,profile_photo_url,intention,last_active_at,show_online_status',
            ])
            ->get()
            ->sortBy(fn (MatchModel $m) => $ids->search($m->id));
    }
}
