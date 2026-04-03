<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login', ['title' => 'Login']);
    }

    /**
     * Handle login request.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Log login activity
            ActivityLog::log(
                action: 'login',
                description: 'User ' . Auth::user()->name . ' berhasil login',
                userId: Auth::id()
            );

            // Redirect to role-specific dashboard
            return $this->redirectToDashboard();
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        $userName = Auth::user()->name;

        // Log logout activity before logging out
        ActivityLog::log(
            action: 'logout',
            description: 'User ' . $userName . ' logout',
            userId: $userId
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Redirect user to role-specific dashboard.
     */
    protected function redirectToDashboard(): RedirectResponse
    {
        $role = Auth::user()->role;

        return match ($role) {
            'super_admin' => redirect()->route('super-admin.dashboard'),
            'admin_sekolah' => redirect()->route('admin-sekolah.dashboard'),
            'atasan' => redirect()->route('atasan.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }
}
