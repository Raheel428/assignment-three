<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string'],
        ]);

        // Keep passwords within the bcrypt limits used during registration.
        $invalidPassword = strlen($credentials['password']) > 72 || str_contains($credentials['password'], "\0");

        if ($invalidPassword || ! Auth::attempt($credentials)) {
            // Use the same message for incorrect usernames and passwords.
            throw ValidationException::withMessages([
                'username' => 'The username or password is incorrect.',
            ]);
        }

        return redirect()
            ->intended(route('projects.index'))
            ->with('status', 'You are now signed in.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Clear the session and replace its CSRF token after logout.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('projects.index')
            ->with('status', 'You have been signed out.');
    }
}
