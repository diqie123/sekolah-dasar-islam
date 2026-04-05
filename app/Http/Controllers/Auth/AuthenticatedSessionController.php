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
    public function create(Request $request): View
    {
        if ($request->is('admin/login')) {
            return view('admin.auth.login');
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $isAdminLogin = $request->is('admin/login');

        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($isAdminLogin) {
            if (! $user || (! $user->is_admin && $user->role !== 'admin')) {
                Auth::guard('web')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()
                    ->route('admin.login')
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akses hanya untuk admin']);
            }

            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        if ($user && ($user->is_admin || $user->role === 'admin')) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
