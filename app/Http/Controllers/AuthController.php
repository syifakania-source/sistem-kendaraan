<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // =====================================================
    // LOGIN ATASAN & PGA (email/NIP + kata sandi)
    // =====================================================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Email atau NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $login = trim($request->input('login'));

        // Batasi percobaan login: 5x per menit per kombinasi login + IP
        $throttleKey = Str::lower($login).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Berformat email -> kolom email, selain itu -> kolom nip
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nip';

        $credentials = [
            $field     => $field === 'email' ? Str::lower($login) : $login,
            'password' => $request->input('password'),
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => 'Email/NIP atau kata sandi salah.',
            ]);
        }

        // Peminjam tidak memakai halaman ini
        if ($request->user()->role === User::ROLE_KARYAWAN) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'login' => 'Peminjam masuk melalui halaman Masuk Peminjam (cukup NIP).',
            ]);
        }

        if (! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'login' => 'Akun Anda belum aktif. Hubungi Admin PGA.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = $request->user();

        return redirect()->route($user->dashboardRoute());
    }

    // =====================================================
    // LOGIN PEMINJAM (NIP saja)
    // =====================================================
    public function showMasuk()
    {
        return view('auth.masuk');
    }

    public function masuk(Request $request): RedirectResponse
    {
        $request->validate([
            'nip' => ['required', 'string', 'max:30'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
        ]);

        $nip = trim($request->input('nip'));

        // Batasi percobaan: 5x per menit per IP (mencegah tebak-tebak NIP)
        $throttleKey = 'masuk|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'nip' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Hanya akun berperan karyawan yang boleh masuk tanpa kata sandi
        $user = User::where('nip', $nip)
            ->where('role', User::ROLE_KARYAWAN)
            ->first();

        if (! $user) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'nip' => 'NIP tidak terdaftar sebagai peminjam.',
            ]);
        }

        if (! $user->is_active) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'nip' => 'Akun Anda belum aktif. Hubungi Admin PGA.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('karyawan.dashboard');
    }

    // =====================================================
    // LOGOUT
    // =====================================================
    public function logout(Request $request): RedirectResponse
    {
        $role = $request->user()?->role;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($role === User::ROLE_KARYAWAN ? 'masuk' : 'login');
    }
}