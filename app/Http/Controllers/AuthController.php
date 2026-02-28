<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegistrasiForm()
    {
        return view('auth.registrasi');
    }

    /**
     * Login User (Email/Username)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari user berdasarkan email atau username
        $user = User::where('email', $request->email)
                    ->orWhere('username', $request->email)
                    ->first();

        // Jika user ditemukan, check password
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user, remember: false);
            $request->session()->regenerate();
            $request->session()->put('authenticated', true);

            // 🔥 REDIRECT SESUAI ROLE
            if ($user->role == 'admin') {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Login berhasil!');
            } elseif ($user->role == 'petugas') {
                return redirect()
                    ->route('petugas.dashboard')
                    ->with('success', 'Login berhasil!');
            } else {
                return redirect()
                    ->route('home')
                    ->with('success', 'Login berhasil!');
            }
        }

        return back()->with('error', 'Email atau password salah!');
    }

    /**
     * Register User (User only, tidak admin/petugas)
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'alamat' => '', // default empty
            'password' => $request->password,
            'role' => 'peminjam' // default
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silahkan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
