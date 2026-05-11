<?php

namespace App\Http\Controllers;

use App\Services\DashboardSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardSnapshotService $snapshots): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! $user->onboarded_at) {
            return redirect()->route('onboarding.index');
        }

        return Inertia::render('Dashboard', $snapshots->build($user));
    }
}
