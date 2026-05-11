<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileDeactivateRequest;
use App\Http\Requests\ProfilePrivacyUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\MatchModel;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Private profile hub (tabs: overview, matches, interests, contacts, account, privacy, danger zone).
     */
    public function edit(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user()->load([
            'interestTopics' => fn ($q) => $q->orderByDesc('user_interests.weight'),
            'preference',
            'media' => fn ($q) => $q->where('is_approved', true)->orderBy('position'),
        ]);

        $contactRows = DB::table('conversation_participants as a')
            ->join('conversation_participants as b', function ($join) {
                $join->on('a.conversation_id', '=', 'b.conversation_id')
                    ->whereColumn('b.user_id', '!=', 'a.user_id');
            })
            ->where('a.user_id', $user->id)
            ->distinct()
            ->limit(240)
            ->pluck('b.user_id');

        $contacts = User::query()
            ->whereIn('id', $contactRows->all())
            ->active()
            ->orderBy('first_name')
            ->limit(80)
            ->get(['users.id', 'users.first_name', 'users.last_name', 'users.username', 'users.slug', 'users.profile_photo_url'])
            ->filter(function (User $peer) use ($user) {
                if ($peer->id === $user->id) {
                    return false;
                }

                return ! $user->hasBlocked($peer) && ! $user->isBlockedBy($peer);
            })
            ->values()
            ->map(fn (User $p) => [
                'id' => $p->id,
                'full_name' => $p->full_name,
                'username' => $p->username,
                'slug' => $p->slug,
                'initials' => $p->initials,
                'avatar_url' => $p->avatar_url,
            ])
            ->all();

        $matches = MatchModel::query()
            ->where(function ($q) use ($user) {
                $q->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })
            ->with([
                'userOne:id,first_name,last_name,username,slug,profile_photo_url',
                'userTwo:id,first_name,last_name,username,slug,profile_photo_url',
            ])
            ->orderByDesc('compatibility_score')
            ->limit(40)
            ->get()
            ->map(function (MatchModel $row) use ($user) {
                $other = $row->user_one_id === $user->id ? $row->userTwo : $row->userOne;
                if (! $other || $user->hasBlocked($other) || $user->isBlockedBy($other)) {
                    return null;
                }

                return [
                    'id' => $row->id,
                    'status' => $row->status,
                    'score' => $row->compatibility_score,
                    'user' => [
                        'id' => $other->id,
                        'full_name' => $other->full_name,
                        'username' => $other->username,
                        'slug' => $other->slug,
                        'initials' => $other->initials,
                        'avatar_url' => $other->avatar_url,
                    ],
                ];
            })
            ->filter()
            ->values()
            ->all();

        $preferences = [];
        $prefModel = $user->preference;

        if ($prefModel !== null) {
            $preferences = [
                'min_age' => $prefModel->min_age,
                'max_age' => $prefModel->max_age,
                'max_distance_km' => $prefModel->max_distance_km,
                'show_me_globally' => $prefModel->show_me_globally,
            ];
        }

        return Inertia::render('Profile/Hub', [
            'mustVerifyEmail' => $user instanceof MustVerifyEmail,
            'status' => session('status'),
            'privacy' => [
                'is_hidden' => $user->is_hidden,
                'show_online_status' => $user->show_online_status,
            ],
            'overview' => [
                'bio' => $user->bio,
                'intention' => $user->intention,
                'city' => $user->city,
                'joined_at_human' => $user->joined_at_human,
                'last_active_at_human' => $user->last_active_at_human,
                'onboarding_step' => $user->onboarding_step,
                'is_profile_completed' => $user->is_profile_completed,
                'preferences' => $preferences,
                'photos' => $user->media->map(fn ($m) => [
                    'id' => $m->id,
                    'url' => $m->secure_url,
                    'type' => $m->media_type,
                    'is_primary' => (bool) $m->is_primary,
                ]),
            ],
            'interests' => $user->interestTopics->map(fn ($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'category' => $i->category,
                'weight' => $i->pivot->weight ?? null,
            ]),
            'matches' => $matches,
            'contacts' => $contacts,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    public function updatePrivacy(ProfilePrivacyUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->forceFill([
            'is_hidden' => $request->validated()['is_hidden'],
            'show_online_status' => $request->validated()['show_online_status'],
        ]);
        $user->save();

        return Redirect::route('profile.edit')->with('status', __('Privacy preferences saved.'));
    }

    public function deactivate(ProfileDeactivateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->forceFill([
            'status' => User::STATUS_DEACTIVATED,
            'is_hidden' => true,
        ]);
        $user->save();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('login')->with('status', __('Your account has been deactivated.'));
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
