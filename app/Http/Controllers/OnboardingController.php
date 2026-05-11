<?php

namespace App\Http\Controllers;

use App\Models\Interest;
use App\Models\User;
use App\Models\UserPreference;
use App\Services\DailyDiscoveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $user->loadMissing('preference');

        return Inertia::render('Onboarding/Index', [
            'savedStep' => $user->onboarding_step ?? 1,
            'savedAnswers' => $user->onboarding_answers ?? [],
            'preference' => $user->preference,
            'suggestedInterests' => Interest::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(40)
                ->get(['id', 'name', 'slug', 'category']),
        ]);
    }

    public function saveStep(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'step' => 'required|integer|min:1|max:5',
            'answers' => 'required|array',
            'answers.intention' => 'nullable|string|max:80',
            'answers.bio' => 'nullable|string|max:1200',
            'answers.interests' => 'nullable|array',
            'answers.interests.*' => 'string|max:120',
            'answers.preferred_genders' => 'nullable|array',
            'answers.preferred_genders.*' => 'string|max:30',
            'answers.relationship_goals' => 'nullable|array',
            'answers.relationship_goals.*' => 'string|max:80',
            'answers.min_age' => 'nullable|integer|min:18|max:99',
            'answers.max_age' => 'nullable|integer|min:18|max:99',
            'answers.max_distance_km' => 'nullable|integer|min:5|max:3000',
            'answers.sleep_schedule' => 'nullable|string|max:40',
            'answers.social_energy' => 'nullable|string|max:40',
            'answers.drinking' => 'nullable|string|max:40',
            'answers.smoking' => 'nullable|string|max:40',
            'answers.ambition_level' => 'nullable|string|max:40',
            'answers.communication_style' => 'nullable|string|max:40',
            'answers.attachment_style' => 'nullable|string|max:40',
            'answers.conflict_style' => 'nullable|string|max:40',
            'answers.emotional_upset' => 'nullable|string|max:600',
            'answers.emotional_loved' => 'nullable|string|max:600',
            'answers.emotional_green_flag' => 'nullable|string|max:600',
            'answers.emotional_fails' => 'nullable|string|max:600',
        ]);

        /** @var User $user */
        $user = $request->user();
        $answers = array_merge($user->onboarding_answers ?? [], $data['answers']);

        $user->forceFill([
            'intention' => $answers['intention'] ?? $user->intention,
            'bio' => $answers['bio'] ?? $user->bio,
            'interests' => $answers['interests'] ?? $user->interests,
            'onboarding_step' => max((int) $user->onboarding_step, (int) $data['step']),
            'onboarding_answers' => $answers,
        ])->save();

        $this->syncPersonalityAnswers($user, $answers);

        if (! empty($answers['interests'])) {
            $interestIds = collect($answers['interests'])
                ->map(function (string $name) {
                    return Interest::firstOrCreate(
                        ['slug' => str($name)->slug()->toString()],
                        ['name' => $name, 'category' => 'lifestyle', 'is_active' => true],
                    )->id;
                })
                ->all();

            $user->interestTopics()->sync($interestIds);
        }

        UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            [
                'min_age' => $answers['min_age'] ?? 18,
                'max_age' => $answers['max_age'] ?? 60,
                'max_distance_km' => $answers['max_distance_km'] ?? 50,
                'preferred_genders' => $answers['preferred_genders'] ?? [],
                'relationship_goals' => $answers['relationship_goals'] ?? [],
            ],
        );

        return back()->with('status', 'Onboarding progress saved.');
    }

    public function complete(Request $request, DailyDiscoveryService $dailyDiscovery): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Ensure seeded/returning users already have personality answers saved.
        $this->syncPersonalityAnswers($user, $user->onboarding_answers ?? []);

        $user->forceFill([
            'is_profile_completed' => true,
            'onboarded_at' => now(),
            'onboarding_step' => 5,
            'status' => User::STATUS_ACTIVE,
            'last_active_at' => now(),
        ])->save();

        $dailyDiscovery->ensureTodayDeck($user);

        return redirect()->route('matches.index')->with('status', __('Your first curated deck is ready — take it one meaningful intro at a time.'));
    }

    /**
     * @param  array<string, mixed>  $answers
     */
    private function syncPersonalityAnswers(User $user, array $answers): void
    {
        $map = [
            'sleep_schedule' => 'lifestyle',
            'social_energy' => 'lifestyle',
            'drinking' => 'lifestyle',
            'smoking' => 'lifestyle',
            'ambition_level' => 'lifestyle',
            'communication_style' => 'lifestyle',
            'attachment_style' => 'lifestyle',
            'conflict_style' => 'lifestyle',
            'emotional_upset' => 'emotional',
            'emotional_loved' => 'emotional',
            'emotional_green_flag' => 'emotional',
            'emotional_fails' => 'emotional',
            'intention' => 'core',
        ];

        foreach ($map as $key => $tier) {
            if (! array_key_exists($key, $answers) || $answers[$key] === null || $answers[$key] === '') {
                continue;
            }

            $value = is_string($answers[$key]) ? trim($answers[$key]) : (string) $answers[$key];

            if ($value === '') {
                continue;
            }

            $user->personalityAnswers()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'tier' => $tier],
            );
        }
    }
}
