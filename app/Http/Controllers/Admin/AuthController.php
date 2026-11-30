<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the admin login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle the admin login request.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $inputEmail = strtolower(trim($validated['email']));
        $password = $validated['password'];
        $remember = $request->boolean('remember');

        // 1. Coba autentikasi dengan email yang diinput (case-insensitive)
        if (Auth::guard('admin')->attempt(['email' => $inputEmail, 'password' => $password], $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali di Panel Redaksi.');
        }

        // 2. Coba domain alias alternatif (@rumahcraft.id <-> @edukasirumahan.id)
        $aliasEmail = null;
        if (str_ends_with($inputEmail, '@rumahcraft.id')) {
            $aliasEmail = str_replace('@rumahcraft.id', '@edukasirumahan.id', $inputEmail);
        } elseif (str_ends_with($inputEmail, '@edukasirumahan.id')) {
            $aliasEmail = str_replace('@edukasirumahan.id', '@rumahcraft.id', $inputEmail);
        }

        if ($aliasEmail && Auth::guard('admin')->attempt(['email' => $aliasEmail, 'password' => $password], $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali di Panel Redaksi.');
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi yang Anda masukkan tidak cocok.',
        ])->onlyInput('email');
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('info', 'Anda telah berhasil keluar dari sesi admin.');
    }
}
