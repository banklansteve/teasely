<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'username' => 'required|string|max:50|alpha_dash|unique:'.User::class,
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'date_of_birth' => 'required|date|before:today',
            'postcode' => 'required|string|max:20',
            'gender' => 'required|string|max:30',
            'intention' => 'nullable|string|max:80',
            'hobbies' => 'nullable|array',
            'interests' => 'nullable|array',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'first_name' => $request->string('first_name')->toString(),
            'last_name' => $request->string('last_name')->toString(),
            'username' => $request->string('username')->toString(),
            'email' => $request->email,
            'date_of_birth' => $request->date('date_of_birth'),
            'postcode' => $request->string('postcode')->toString(),
            'gender' => $request->string('gender')->toString(),
            'intention' => $request->string('intention')->toString() ?: null,
            'hobbies' => $request->input('hobbies', []),
            'interests' => $request->input('interests', []),
            'status' => User::STATUS_PENDING_VERIFICATION,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        $user->sendEmailVerificationNotification();

        Auth::login($user);

        return redirect(route('verification.notice'));
    }
}
