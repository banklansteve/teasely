<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use App\Models\User;
use App\Support\PresenceVisibility;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class PublicProfileController extends Controller
{
    /**
     * Minimal, public-facing profile for other signed-in visitors.
     *
     * @throws HttpExceptionInterface
     */
    public function show(string $slug): Response
    {
        $viewer = auth()->user();

        $subject = User::query()
            ->active()
            ->where('slug', $slug)
            ->with([
                'interestTopics' => fn ($q) => $q->orderByDesc('user_interests.weight')->limit(8),
            ])
            ->firstOrFail();

        if ($subject->is_hidden && (! $viewer || (int) $viewer->id !== (int) $subject->id)) {
            abort(404);
        }

        $first = trim((string) $subject->first_name);
        $last = trim((string) $subject->last_name);
        $displayName = $last !== ''
            ? "{$first} ".Str::upper(Str::substr($last, 0, 1)).'.'
            : $first;

        $interestLabels = $subject->interestTopics->pluck('name')->take(6)->values()->all();

        $canMessage = false;

        if ($viewer instanceof User && (int) $viewer->id !== (int) $subject->id) {
            $canMessage =
                ! $viewer->hasBlocked($subject)
                && ! $viewer->isBlockedBy($subject);

            if (config('messaging.requires_match', true)) {
                $canMessage = $canMessage && MatchModel::allowsMessagingBetween($viewer->id, $subject->id);
            }
        }

        $isOwner = $viewer instanceof User && (int) $viewer->id === (int) $subject->id;

        // Media visibility:
        // Premium choice: only users who can message (matches) see another user's media.
        $canViewMedia = $isOwner || $canMessage;

        $photos = [];
        if ($canViewMedia) {
            $photos = $subject->media()
                ->where('is_approved', true)
                ->where('media_type', 'image')
                ->orderBy('position')
                ->limit(5)
                ->get()
                ->map(fn ($item) => $item->secure_url)
                ->filter()
                ->values()
                ->all();
        }

        $presence = PresenceVisibility::payloadForSubject($viewer instanceof User ? $viewer : null, $subject);

        return Inertia::render('Profile/PublicShow', [
            'profile' => [
                'slug' => $subject->slug,
                'display_name' => Str::squish($displayName),
                'city' => $subject->city,
                'approx_age' => $subject->age,
                'intention' => $subject->intention,
                'bio_excerpt' => $subject->bio ? Str::limit(strip_tags((string) $subject->bio), 220) : null,
                'member_since_year' => $subject->created_at?->year,
                'interest_labels' => $interestLabels,
                'photos' => $photos,
                'presence' => $presence,
                'initials' => $subject->initials,
                'avatar_url' => $subject->avatar_url,
                'recipient_id' => $subject->id,
            ],
            'can_manage' => $isOwner,
            'can_send_message' => $canMessage,
        ]);
    }
}
