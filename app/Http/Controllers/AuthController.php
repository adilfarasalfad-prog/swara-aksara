<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        // Redirect ke dashboard jika sudah login
        if (Auth::check()) {
            if (Auth::user()->is_admin) {
                return redirect('/admin/dashboard');
            }
            return redirect('/katalog');
        }

        return view('login');
    }

    /**
     * Tampilkan halaman register
     */
    public function showRegister()
    {
        // Redirect ke dashboard jika sudah login
        if (Auth::check()) {
            if (Auth::user()->is_admin) {
                return redirect('/admin/dashboard');
            }
            return redirect('/katalog');
        }

        return view('register');
    }

    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6'
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        // Cek apakah user ada berdasarkan username atau email
        $user = User::where('username', $credentials['username'])
                    ->orWhere('email', $credentials['username'])
                    ->first();

        // Jika user ditemukan dan password cocok
        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            // Redirect berdasarkan is_admin flag
            if ($user->is_admin) {
                return redirect()->intended('/admin/dashboard')
                    ->with('success', 'Selamat datang, Admin!');
            }

            return redirect()->intended('/katalog')
                ->with('success', 'Login berhasil! Selamat datang, ' . $user->name);
        }

        // Jika gagal login
        return back()
            ->withErrors(['username' => 'Username atau password salah'])
            ->withInput($request->only('username'));
    }

    /**
     * Proses Register / Daftar Akun Baru
     */
    public function register(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'occupation' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255|alpha_dash',
            'password' => 'required|string|min:6'
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'city.required' => 'Kota domisili wajib diisi',
            'gender.required' => 'Jenis kelamin wajib dipilih',
            'gender.in' => 'Jenis kelamin tidak valid',
            'occupation.required' => 'Pekerjaan/Status wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, dash dan underscore',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        try {
            // Buat user baru
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['username'] . '@eduiead.local', // Generate email dari username
                'password' => Hash::make($data['password']),
                'jenis_kelamin' => $data['gender'],
                'pekerjaan' => $data['occupation'],
                'domisili' => $data['city'],
                'role' => 'user', // Default role
            ]);

            return redirect()->route('login')
                ->with('success', 'Akun berhasil dibuat! Silakan login.');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.'])
                ->withInput($request->except('password'));
        }
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah logout. Sampai jumpa!');
    }
}
