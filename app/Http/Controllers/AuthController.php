<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the registration form for peserta accounts.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request strictly for the peserta role.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Force role to peserta regardless of any client-supplied input.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_PESERTA,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('peserta.dashboard')
            ->with('status', 'Registrasi berhasil! Selamat datang sebagai Peserta.');
    }

    /**
     * Display the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming manual authentication attempt using the Auth facade.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $defaultRedirect = Auth::user()->isAdmin()
                ? route('admin.dashboard')
                : route('peserta.dashboard');

            return redirect()->intended($defaultRedirect)
                ->with('status', 'Berhasil masuk ke sistem.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }

    /**
     * Log the user out of the application and invalidate their session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda telah keluar dari sistem.');
    }
}
