<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat Gmail wajib diisi.',
            'email.email' => 'Format alamat Gmail tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $email = strtolower(trim($validated['email']));

        if (Auth::attempt(['email' => $email, 'password' => $validated['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Alamat Gmail atau password tidak sesuai.']);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', 'unique:users,email', 'unique:users,username'],
            'unit_kerja' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.regex' => 'Harap gunakan alamat Gmail yang valid (@gmail.com).',
            'email.unique' => 'Alamat Gmail ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $gmail = strtolower(trim($validated['email']));

        User::create([
            'name' => $validated['name'],
            'username' => $gmail,
            'email' => $gmail,
            'unit_kerja' => $validated['unit_kerja'] ?: 'Laboratorium TKITI',
            'role' => 'user',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi akun User berhasil! Silakan login dengan alamat Gmail Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('info', 'Anda telah berhasil logout dari sistem.');
    }
}
