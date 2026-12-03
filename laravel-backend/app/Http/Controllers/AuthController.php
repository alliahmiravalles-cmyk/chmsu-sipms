<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid institutional email or password.',
                ], 422);
            }

            return back()
                ->withErrors(['email' => 'Invalid institutional email or password.'])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->status !== 'Active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your account is inactive.'], 403);
            }

            return back()->withErrors([
                'email' => 'Your account is currently suspended or inactive.',
            ]);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_active_at' => now()])->saveQuietly();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Authenticated successfully.',
                'user' => $user->toFrontendArray(),
                'redirect' => route('dashboard'),
            ]);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse|JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Signed out successfully.', 'redirect' => route('login')]);
        }

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()?->toFrontendArray(),
        ]);
    }
}
