<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:120'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $email = Str::lower(trim($data['email']));
        $throttleKey = $email.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik."]);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey);
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        if ($user->isPending()) {
            RateLimiter::clear($throttleKey);
            throw ValidationException::withMessages([
                'email' => 'Pengajuan akun Asisten Anda masih berstatus PENDING dan menunggu persetujuan Laboran.',
            ]);
        }

        if ($user->isRejected()) {
            RateLimiter::clear($throttleKey);
            $alasan = $user->rejection_reason ? " Alasan: {$user->rejection_reason}" : '';
            throw ValidationException::withMessages([
                'email' => "Pengajuan akun Asisten Anda DITOLAK oleh Laboran.{$alasan}",
            ]);
        }

        if (! $user->isAktif()) {
            RateLimiter::clear($throttleKey);
            throw ValidationException::withMessages([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi admin laboratorium.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route($user->homeRoute());
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'account_type' => ['required', Rule::in(['mahasiswa', 'asisten'])],
            'name' => ['required', 'string', 'max:120'],
            'identifier' => ['required', 'string', 'max:30', 'unique:users,identifier'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'account_type.required' => 'Jenis pendaftaran wajib dipilih.',
            'account_type.in' => 'Jenis pendaftaran hanya tersedia untuk Mahasiswa atau Pengajuan Asisten.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'identifier.required' => 'NIM wajib diisi.',
            'identifier.unique' => 'NIM ini sudah terdaftar.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $isAsisten = $data['account_type'] === 'asisten';

        User::create([
            'name' => trim($data['name']),
            'identifier' => trim($data['identifier']),
            'email' => Str::lower(trim($data['email'])),
            'password' => Hash::make($data['password']),
            'role' => $isAsisten ? 'asisten' : 'mahasiswa',
            'status' => $isAsisten ? 'pending' : 'active',
            'rejection_reason' => null,
        ]);

        if ($isAsisten) {
            return redirect()->route('login')
                ->with('status', 'Pengajuan akun Asisten berhasil dikirim dengan status PENDING. Akun dapat digunakan setelah disetujui oleh Laboran.');
        }

        return redirect()->route('login')
            ->with('success', 'Registrasi Mahasiswa berhasil! Akun Anda langsung aktif, silakan masuk menggunakan Email dan Password.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function lupaPassword()
    {
        return view('auth.lupa-password');
    }
}
