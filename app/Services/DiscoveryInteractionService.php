<?php

namespace App\Services;

use App\Models\MatchModel;
use Illuminate\Support\Facades\DB;

class DiscoveryInteractionService
{
    public function savePromptAnswer(MatchModel $match, int $userId, string $body): MatchModel
    {
        return $this->mutateProgress($match, function (array $p) use ($userId, $body): array {
            $p['prompt'] ??= [];
            $p['prompt'][(string) $userId] = mb_substr(trim($body), 0, 1200);

            return $p;
        });
    }

    /**
     * @param  array<int, string>  $cardIds
     */
    public function saveCardVotes(MatchModel $match, int $userId, array $cardIds): MatchModel
    {
        return $this->mutateProgress($match, function (array $p) use ($userId, $cardIds): array {
            $p['cards'] ??= [];
            $p['cards'][(string) $userId] = array_values(array_slice(array_unique($cardIds), 0, 2));

            return $p;
        });
    }

    /**
     * @param  array<string, string>  $answers  question id => option key
     */
    public function saveQuiz(MatchModel $match, int $userId, array $answers): MatchModel
    {
        return $this->mutateProgress($match, function (array $p) use ($userId, $answers): array {
            $p['quiz'] ??= [];
            $clean = [];
            foreach ($answers as $k => $v) {
                $clean[preg_replace('/[^a-z0-9_]/i', '', (string) $k)] = strtoupper(mb_substr((string) $v, 0, 1));
            }
            $p['quiz'][(string) $userId] = $clean;

            return $p;
        });
    }

    /**
     * @param  callable(array):array  $fn
     */
    private function mutateProgress(MatchModel $match, callable $fn): MatchModel
    {
        return DB::transaction(function () use ($match, $fn): MatchModel {
            /** @var MatchModel $fresh */
            $fresh = MatchModel::query()->whereKey($match->id)->lockForUpdate()->firstOrFail();
            $p = $fn($fresh->discovery_progress ?? []);
            $fresh->discovery_progress = $p;
            $fresh->save();
            $this->maybeUnlock($fresh);

            return $fresh->fresh();
        });
    }

    private function maybeUnlock(MatchModel $match): void
    {
        $match->refresh();

        if ($match->discovery_unlocked_at) {
            return;
        }

        $u1 = (string) $match->user_one_id;
        $u2 = (string) $match->user_two_id;
        $p = $match->discovery_progress ?? [];

        $prompts = $p['prompt'] ?? [];
        $cards = $p['cards'] ?? [];
        $quiz = $p['quiz'] ?? [];

        $promptOk = isset($prompts[$u1], $prompts[$u2]) && mb_strlen((string) $prompts[$u1]) > 2 && mb_strlen((string) $prompts[$u2]) > 2;
        $cardsOk = isset($cards[$u1], $cards[$u2]) && count($cards[$u1]) >= 1 && count($cards[$u2]) >= 1;
        $quizOk = isset($quiz[$u1], $quiz[$u2]) && count($quiz[$u1]) >= 2 && count($quiz[$u2]) >= 2;

        if (! $promptOk || ! $cardsOk || ! $quizOk) {
            return;
        }

        $match->forceFill([
            'discovery_stage' => 'unlocked',
            'discovery_unlocked_at' => now(),
            'status' => 'matched',
        ]);
        $match->save();
    }
}
