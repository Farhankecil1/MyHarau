<?php

namespace App\Http\Controllers\PenyediaJasa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('penyedia-jasa.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Debug: Cek apakah user ada
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan.',
            ])->onlyInput('email');
        }

        // Debug: Cek status user
        if ($user->status !== 'penyedia_jasa') {
            return back()->withErrors([
                'email' => 'Akun ini bukan akun penyedia jasa. Status: ' . $user->status,
            ])->onlyInput('email');
        }

        // Debug: Cek password
        if (!Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'Password salah.',
            ])->onlyInput('email');
        }

        // Jika semua benar, login
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('penyedia-jasa.akomodasi.create')
            ->with('success', 'Login berhasil! Selamat datang di MyHarau.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('penyedia-jasa.login')
            ->with('success', 'Logout berhasil!');
    }

    public function showRegistrationForm()
    {
        return view('penyedia-jasa.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'status' => 'penyedia_jasa',
            'role_id' => 1, // Default role
        ]);

        return redirect()->route('penyedia-jasa.login')
            ->with('success', 'Registrasi berhasil! Silakan login untuk melanjutkan.');
    }
}
