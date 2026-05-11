<?php

namespace App\Http\Middleware;

use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        $adminLinks = [];
        if ($user?->isAdmin()) {
            $adminLinks[] = [
                'type' => 'dashboard',
                'label' => 'Overview',
                'href' => route('admin.dashboard'),
            ];

            foreach (AdminRegistry::resources() as $slug => $definition) {
                $adminLinks[] = [
                    'type' => 'resource',
                    'slug' => $slug,
                    'label' => $definition['title'] ?? $slug,
                    'href' => route('admin.resources.index', $slug),
                ];
            }
        }

        return [
            ...parent::share($request),
            'notifications' => [
                'unread_count' => $user ? $user->unreadNotifications()->count() : 0,
            ],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'uid' => $user->uid,
                    'slug' => $user->slug,
                    'role' => $user->role_id === 1 ? 'admin' : 'user',
                    'role_id' => $user->role_id,
                    'status' => $user->status,
                    'name' => $user->name,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'full_name' => $user->full_name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                    'initials' => $user->initials,
                    'avatar_url' => $user->avatar_url,
                    'is_hidden' => $user->is_hidden,
                    'show_online_status' => $user->show_online_status,
                    'onboarded_at' => $user->onboarded_at,
                ] : null,
            ],
            'admin_links' => $adminLinks,
        ];
    }
}
