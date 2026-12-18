<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Akun dummy sementara sebelum endpoint autentikasi backend siap.
     *
     * @var array<string, array{password: string, role: string, name: string}>
     */
    private const DEMO_ACCOUNTS = [
        'admin' => [
            'password' => 'password123',
            'role' => 'admin',
            'name' => 'Kepala Sekolah (Admin)',
        ],
        'ustadz' => [
            'password' => 'password123',
            'role' => 'ustadz',
            'name' => 'Ustadz Ahmad',
        ],
        'wali' => [
            'password' => 'password123',
            'role' => 'wali_murid',
            'name' => 'Bapak Hendra (Wali)',
        ],
    ];

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'username' => ['required', 'string', 'min:3', 'max:50'],
                'password' => ['required', 'string', 'min:6'],
            ],
            [
                'username.required' => 'Username wajib diisi.',
                'username.min' => 'Username minimal terdiri dari 3 karakter.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            ]
        );

        $username = strtolower(trim($validated['username']));
        $account = self::DEMO_ACCOUNTS[$username] ?? null;

        if ($account === null || $validated['password'] !== $account['password']) {
            return back()
                ->withErrors([
                    'username' => 'Username atau kata sandi tidak sesuai.',
                ])
                ->onlyInput('username');
        }

        $request->session()->put('demo_user', [
            'username' => $username,
            'role' => $account['role'],
            'name' => $account['name'],
        ]);

        return redirect()
            ->route('dashboard', ['role' => $account['role']])
            ->with('success', 'Berhasil masuk sebagai ' . $account['name'] . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('demo_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}
