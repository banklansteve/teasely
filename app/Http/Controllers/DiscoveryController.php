<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiscoveryCardsRequest;
use App\Http\Requests\DiscoveryPromptRequest;
use App\Http\Requests\DiscoveryQuizRequest;
use App\Models\MatchModel;
use App\Models\User;
use App\Services\DailyDiscoveryService;
use App\Services\DiscoveryInteractionService;
use App\Support\PresenceVisibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class DiscoveryController extends Controller
{
    public function __construct(
        private DailyDiscoveryService $dailyDiscovery,
        private DiscoveryInteractionService $discovery,
    ) {
        //
    }

    public function index(Request $request): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->onboarded_at) {
            return redirect()->route('onboarding.index');
        }

        $this->dailyDiscovery->ensureTodayDeck($user);
        $items = $this->dailyDiscovery->todayDeckMatches($user)->map(fn (MatchModel $m) => $this->deckPayload($m, $user));

        return Inertia::render('Discover/Index', [
            'items' => $items,
            'deckMeta' => [
                'min' => (int) config('discovery.daily_min', 5),
                'max' => (int) config('discovery.daily_max', 12),
            ],
        ]);
    }

    public function show(Request $request, MatchModel $match): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->onboarded_at) {
            return redirect()->route('onboarding.index');
        }

        $this->assertParticipant($user, $match);

        $other = $match->user_one_id === $user->id ? $match->userTwo : $match->userOne;
        if (! $other) {
            abort(404);
        }

        $p = $match->discovery_progress ?? [];
        $viewer = (string) $user->id;
        $partner = (string) $match->otherUserId($user->id);

        return Inertia::render('Discover/Show', [
            'match' => [
                'id' => $match->id,
                'compatibility_score' => $match->compatibility_score,
                'discovery_stage' => $match->discovery_stage,
                'discovery_unlocked_at' => $match->discovery_unlocked_at,
            ],
            'shared_prompt' => (string) ($p['shared_prompt'] ?? ''),
            'progress' => [
                'prompt' => $p['prompt'] ?? [],
                'cards' => $p['cards'] ?? [],
                'quiz' => $p['quiz'] ?? [],
            ],
            'viewer' => [
                'prompt_done' => isset($p['prompt'][$viewer]),
                'cards_done' => isset($p['cards'][$viewer]),
                'quiz_done' => isset($p['quiz'][$viewer]),
            ],
            'partner' => [
                'prompt_done' => $partner && isset($p['prompt'][$partner]),
                'cards_done' => $partner && isset($p['cards'][$partner]),
                'quiz_done' => $partner && isset($p['quiz'][$partner]),
            ],
            'other' => [
                'id' => $other->id,
                'slug' => $other->slug,
                'first_name' => $other->first_name,
                'initials' => $other->initials,
                'photo' => $other->profile_photo_url,
                'presence' => PresenceVisibility::payloadForSubject($user, $other),
                'intention' => $other->intention,
            ],
            'personality_cards' => config('discovery.personality_cards', []),
            'quiz' => config('discovery.quiz', []),
        ]);
    }

    public function storePrompt(DiscoveryPromptRequest $request, MatchModel $match): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->assertParticipant($user, $match);

        $this->discovery->savePromptAnswer($match, $user->id, $request->validated()['body']);

        return redirect()
            ->route('discover.show', ['match' => $match->id])
            ->with('status', __('Saved — nice, that helps the chemistry.'));
    }

    public function storeCards(DiscoveryCardsRequest $request, MatchModel $match): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->assertParticipant($user, $match);

        $this->discovery->saveCardVotes($match, $user->id, $request->validated()['card_ids']);

        return redirect()
            ->route('discover.show', ['match' => $match->id])
            ->with('status', __('Vibes saved — keep going when it feels right.'));
    }

    public function storeQuiz(DiscoveryQuizRequest $request, MatchModel $match): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->assertParticipant($user, $match);

        $updated = $this->discovery->saveQuiz($match, $user->id, $request->validated()['answers']);

        $updated->refresh();

        if ($updated->discovery_unlocked_at) {
            return redirect()
                ->route('matches.index')
                ->with('status', __('Warm up completed — your chat is unlocked in Messages.'));
        }

        return redirect()
            ->route('discover.show', ['match' => $match->id])
            ->with('status', __('Compatibility game saved — one step closer.'));
    }

    private function assertParticipant(User $user, MatchModel $match): void
    {
        if ($match->user_one_id !== $user->id && $match->user_two_id !== $user->id) {
            throw new AccessDeniedHttpException('Not part of this intro.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function deckPayload(MatchModel $match, User $viewer): array
    {
        $other = $match->user_one_id === $viewer->id ? $match->userTwo : $match->userOne;

        $presence = $other ? PresenceVisibility::payloadForSubject($viewer, $other) : null;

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
                'presence' => $presence,
            ] : null,
        ];
    }
}
