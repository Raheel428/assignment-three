<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'alpha_dash:ascii',
                'max:30',
                'unique:users,username',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:254',
                'unique:users,email',
            ],
            'password' => [
                'bail',
                'required',
                'string',
                'min:12',
                'confirmed',

                // Check bcrypt's byte limit and unsupported null bytes.
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('Please choose a shorter password.');

                    }

                    if (str_contains($value, "\0")) {
                        $fail('The password contains an unsupported character.');
                    }
                },
            ],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Signing in also regenerates the session ID.
        Auth::login($user);

        return redirect()
            ->route('projects.index')
            ->with('status', 'Your account has been created.');
    }
}
