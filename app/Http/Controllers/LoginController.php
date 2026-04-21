<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Menambahkan library untuk sistem login

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function index()
    {
        return view('login');
    }

    /**
     * Memproses data login.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form login
        $credentials = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        /**
         * 2. Proses Autentikasi
         * Kita mencoba mencocokkan input dengan data di database.
         * 'username' di bawah ini adalah nama kolom di tabel users kamu.
         * Jika di database kamu menggunakan email, ganti 'username' menjadi 'email'.
         */
        if (Auth::attempt(['username' => $credentials['login'], 'password' => $credentials['password']])) {

            // Jika login berhasil, buat session baru agar aman
            $request->session()->regenerate();

            // 3. Ambil data user yang sedang login
            $user = Auth::user();

            // 4. Logika Pengalihan Berdasarkan Peran (Role)
            // Pastikan di database kamu ada kolom bernama 'role'
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard')
                    ->with('success', 'Selamat datang Admin!');
            }

            // Jika bukan admin (berarti siswa), arahkan ke katalog
            return redirect()->intended('/katalog')
                ->with('success', 'Login berhasil!');
        }

        // 5. Jika login gagal (username atau password salah)
        return back()->withErrors([
            'login' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('login');
    }

    /**
     * Proses Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
