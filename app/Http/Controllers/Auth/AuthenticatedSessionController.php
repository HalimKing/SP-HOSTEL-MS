<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // dd(Auth::guard());

        // Redirect based on the authenticated user's role
        if (Auth::guard('tenant')->check()) {
            // dd(Auth::guard('tenant')->user());
            return redirect()->intended(route('tenant.dashboard', absolute: false));
        }
        if (Auth::guard('web')->check()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return redirect()->intended(route('tenant.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // $guards = ['web', 'tenant'];
        // dd('Hello', Auth::guard()->name);
        Auth::guard(Auth::guard()->name)->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
