<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'reason' => 'required|string|max:120',
            'details' => 'nullable|string|max:2000',
            'conversation_id' => 'nullable|integer|exists:conversations,id',
            'message_id' => 'nullable|integer|exists:messages,id',
        ]);

        UserReport::create([
            'reporter_id' => $request->user()->id,
            'reported_user_id' => $user->id,
            'conversation_id' => $data['conversation_id'] ?? null,
            'message_id' => $data['message_id'] ?? null,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => UserReport::STATUS_PENDING,
        ]);

        return back()->with('status', 'Report submitted. Our team will review it.');
    }
}
