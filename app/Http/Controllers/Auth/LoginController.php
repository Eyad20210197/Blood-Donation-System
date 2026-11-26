<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handles authentication login and logout for Admin, Donor, and BBC users (FR-02).
 */
class LoginController extends Controller
{
    /**
     * Display the shared login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate credentials and redirect to the role-appropriate dashboard.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $dashboardRoute = RouteServiceProvider::dashboardRouteFor($request->user());

        return redirect()
            ->route($dashboardRoute)
            ->with('success', 'Welcome back, ' . $request->user()->name . '.');
    }

    /**
     * Log the user out and invalidate their session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('public.home')
            ->with('status', 'You have been logged out.');
    }
}
