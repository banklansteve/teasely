<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->status === User::STATUS_DEACTIVATED) {
            Auth::logout();

            return redirect()
                ->route('login')
                ->withErrors(['username' => __('This account has been deactivated.')]);
        }

        return $next($request);
    }
}
