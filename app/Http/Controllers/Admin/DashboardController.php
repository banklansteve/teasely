<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\UserReport;
use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $userStatus = User::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $labels = [];
        $messageSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $labels[] = $day;
            $messageSeries[] = Message::query()->whereDate('created_at', $day)->count();
        }

        $tiles = [
            ['label' => 'Users', 'value' => User::count(), 'hint' => 'All registered accounts'],
            ['label' => 'Conversations', 'value' => Conversation::count(), 'hint' => 'Active threads'],
            ['label' => 'Messages', 'value' => Message::count(), 'hint' => 'Total sent messages'],
            ['label' => 'Open reports', 'value' => UserReport::where('status', 'pending')->count(), 'hint' => 'Needs review'],
        ];

        return Inertia::render('Admin/Dashboard', [
            'tiles' => $tiles,
            'userStatusDistribution' => $userStatus,
            'messageChart' => [
                'labels' => $labels,
                'data' => $messageSeries,
            ],
            'resourceKeys' => array_keys(AdminRegistry::resources()),
        ]);
    }
}
