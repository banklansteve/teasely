<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserMediaRequest;
use App\Models\UserMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserMediaController extends Controller
{
    public function store(StoreUserMediaRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('user-media/'.$user->id, 'public');
            $validated['secure_url'] = asset('storage/'.$path);
            $validated['provider_public_id'] = $path;
            $validated['provider'] = 'local';
            $validated['media_type'] = 'image';
            $validated['bytes'] = $request->file('file')->getSize();
        } else {
            $validated['provider'] = $validated['provider'] ?? 'cloudinary';
            $validated['provider_public_id'] = $validated['provider_public_id'] ?? Str::uuid()->toString();
        }

        $data = [
            'media_type' => $validated['media_type'],
            'provider' => $validated['provider'],
            'provider_public_id' => $validated['provider_public_id'],
            'secure_url' => $validated['secure_url'],
            'thumbnail_url' => $validated['thumbnail_url'] ?? null,
            'bytes' => $validated['bytes'] ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? null,
            'is_primary' => $request->boolean('is_primary'),
        ];

        $position = (int) ($user->media()->max('position') ?? 0) + 1;

        if ($data['is_primary']) {
            $user->media()->update(['is_primary' => false]);
            $user->forceFill(['profile_photo_url' => $data['secure_url']])->save();
        }

        $user->media()->create([
            ...$data,
            'position' => $position,
        ]);

        return back()->with('status', 'Media saved successfully.');
    }

    public function destroy(Request $request, UserMedia $media): RedirectResponse
    {
        abort_unless($media->user_id === $request->user()->id, 403);

        if ($media->provider === 'local' && $media->provider_public_id) {
            Storage::disk('public')->delete($media->provider_public_id);
        }

        $media->delete();

        return back()->with('status', 'Media removed.');
    }
}
