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
    /** Tampilkan halaman pilih role / login */
    public function showLogin(Request $request): View
    {
        $role = $request->query('role', 'user'); // 'admin' atau 'user'
        return view('auth.login', compact('role'));
    }

    /** Proses login */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
            'role'     => 'required|in:admin,user',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Pastikan role cocok
            if ($user->role !== $request->role) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini tidak terdaftar sebagai ' . ($request->role === 'admin' ? 'Admin' : 'Pengguna') . '.',
                ])->withInput($request->only('email', 'role'));
            }

            $request->session()->regenerate();

            return redirect()->intended(
                $user->isAdmin() ? route('admin.dashboard') : route('user.dashboard')
            );
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email', 'role'));
    }

    /** Tampilkan halaman register */
    public function showRegister(Request $request): View
    {
        // Hanya role 'user' yang bisa mendaftar sendiri
        // Role 'admin' hanya dibuat oleh super admin / seeder
        $role = 'user';
        return view('auth.register', compact('role'));
    }

    /** Proses register */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Role selalu 'user' — admin hanya dibuat via seeder / panel khusus
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $user->name . '!');
    }

    /** Logout */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }
}
