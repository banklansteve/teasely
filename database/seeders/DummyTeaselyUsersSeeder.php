<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

/**
 * Thirty verified, active personas around Sunderland (SR) postcodes for local QA.
 *
 * Note: In this codebase {@see User::ROLE_ADMIN} is 1. Seeded accounts use {@see User::ROLE_USER} (2)
 * so they never inherit admin routes. Password for every account is "password".
 */
class DummyTeaselyUsersSeeder extends Seeder
{
    public function run(): void
    {
        $postcodes = [
            'SR1 1DH', 'SR1 3AX', 'SR2 0AF', 'SR2 7JQ', 'SR2 8JB', 'SR3 1AT', 'SR3 2BX', 'SR3 4PE',
            'SR4 6SN', 'SR4 7HT', 'SR5 1AB', 'SR5 4NW', 'SR5 0AQ', 'SR6 0PL', 'SR6 7AA', 'SR6 9QT',
            'SR1 2JD', 'SR2 9QQ', 'SR3 3DU', 'SR4 8HJ', 'SR5 2QY', 'SR1 1EE', 'SR2 3DS', 'SR4 0LS',
            'SR5 3BW', 'SR6 8BB', 'SR1 4NB', 'SR2 1LG', 'SR3 1LG', 'SR4 6QT', 'SR6 9NG',
        ];

        $firstNames = [
            'Charlotte', 'Oliver', 'Amelia', 'Harry', 'Freya', 'Jack', 'Emily', 'George', 'Poppy', 'Noah',
            'Grace', 'Leo', 'Isla', 'Arthur', 'Evie', 'Theo', 'Lily', 'Oscar', 'Sophie', 'Henry',
            'Mia', 'James', 'Ella', 'William', 'Ruby', 'Thomas', 'Hannah', 'Benjamin', 'Chloe', 'Samuel',
        ];

        $lastNames = [
            'Murray', 'Patel', 'Hughes', 'Khan', 'Davies', 'Campbell', 'Kelly', 'Roberts', 'Clarke', 'Turner',
            'Morgan', 'Lewis', 'Walker', 'Young', 'Hall', 'Allen', 'Wright', 'Scott', 'Green', 'Baker',
            'Adams', 'Nelson', 'Hill', 'Carter', 'Mitchell', 'Roberts', 'Phillips', 'Evans', 'Cooper', 'Reed',
        ];

        $bios = [
            'Coastal walks, good coffee, and slow Sunday roasts. Looking for something steady with room to laugh.',
            'Runner, reader, and occasional baker. I like plans with wiggle room and honest check-ins.',
            'Night shifts sometimes, early gym sometimes. I value calm communication and small thoughtful gestures.',
            'Love live music, indie films, and trying new recipes. Friendship-first is welcome; chemistry matters.',
            'Introvert with a social battery — I recharge solo but show up fully for people I care about.',
            'Dog person, park regular, and trying to learn piano badly. Seeking kindness with a bit of adventure.',
            'Career-focused weekdays, unplugged weekends. I appreciate directness and gentle humor.',
            'Yoga, podcasts, and long drives. I want a partner who can talk things through without scorekeeping.',
            'Food markets, board games, and rainy-day museums. I believe trust is built in small consistent moments.',
            'Family nearby, friends everywhere. Looking for someone emotionally available and gently ambitious.',
        ];

        $intentions = [
            'Long-term partnership',
            'Casual dating',
            'Friendship first',
            'Marriage-minded',
            'Activity partner',
            'Open to possibilities',
        ];

        foreach (range(1, 30) as $index) {
            $i = $index - 1;
            $gender = match ($i % 3) {
                0 => 'female',
                1 => 'male',
                default => 'non-binary',
            };

            $dob = Carbon::now()->subYears(24 + ($i % 17))->subMonths(($i % 11) + 1)->subDays($i % 28);

            User::query()->updateOrCreate(
                ['email' => "teasely.dummy.sr.{$index}@example.test"],
                [
                    'role_id' => User::ROLE_USER,
                    'status' => User::STATUS_ACTIVE,
                    'first_name' => $firstNames[$i],
                    'last_name' => $lastNames[$i],
                    'username' => "sr_dummy_{$index}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'date_of_birth' => $dob->toDateString(),
                    'gender' => $gender,
                    'postcode' => $postcodes[$i],
                    'country_code' => 'GB',
                    'city' => 'Sunderland',
                    'intention' => $intentions[$i % count($intentions)],
                    'bio' => $bios[$i % count($bios)],
                    'hobbies' => ['Walking', 'Coffee', 'Music'],
                    'interests' => ['Travel', 'Cooking', 'Reading'],
                    'is_profile_completed' => false,
                    'is_hidden' => false,
                    'show_online_status' => $i % 2 === 0,
                    'last_active_at' => now()->subMinutes(($i * 13 % 180) + 5),
                    'onboarded_at' => null,
                    'onboarding_step' => 1,
                    'onboarding_answers' => null,
                    'profile_photo_url' => null,
                ],
            );
        }
    }
}
