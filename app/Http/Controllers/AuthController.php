<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi Admin Pabrik Tahu ADR.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $intended = session()->pull('url.intended');
            $intendedPath = $intended ? (parse_url($intended, PHP_URL_PATH) ?? '') : '';

            if (in_array($user->role, ['pelanggan', 'user'], true)) {
                if ($intended && (str_starts_with($intendedPath, '/pelanggan') || in_array($intendedPath, ['/profil', '/ubah-sandi'], true))) {
                    return redirect()->to($intended);
                }
                return redirect()->route('pelanggan.dashboard');
            }

            if ($intended && !str_starts_with($intendedPath, '/pelanggan')) {
                return redirect()->to($intended);
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:150|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->update($validated);

            if ($user->customer) {
                $user->customer->update([
                    'name'    => $validated['name'],
                    'email'   => $validated['email'],
                    'phone'   => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function showChangePassword()
    {
        return view('auth.change_password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }
}
