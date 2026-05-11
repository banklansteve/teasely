<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\DailyDiscoveryService;
use Illuminate\Console\Command;

class BuildDailyDiscoveryDecksCommand extends Command
{
    protected $signature = 'discovery:build-decks {--user= : Only build for a single user ID}';

    protected $description = 'Ensure every onboarded member has a curated daily discovery deck (idempotent per day).';

    public function handle(DailyDiscoveryService $daily): int
    {
        $only = $this->option('user');

        if ($only) {
            $user = User::query()->find((int) $only);

            if (! $user) {
                $this->error('User not found.');

                return self::FAILURE;
            }

            $daily->ensureTodayDeck($user);
            $this->info("Deck ensured for user {$user->id}.");

            return self::SUCCESS;
        }

        User::query()
            ->active()
            ->whereNotNull('onboarded_at')
            ->where('is_hidden', false)
            ->orderBy('id')
            ->chunkById(100, function ($users) use ($daily): void {
                foreach ($users as $user) {
                    $daily->ensureTodayDeck($user);
                }
            });

        $this->info('Daily discovery decks refreshed.');

        return self::SUCCESS;
    }
}
