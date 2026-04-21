<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        // Hitung jumlah total buku
        $totalBuku = Katalog::count();

        // Hitung jumlah kategori
        $totalKategori = Katalog::distinct('category')->count('category');

        // Hitung total user
        $totalAnggota = User::count();

        // Hitung jumlah verifikasi yang pending
        $verificationCount = 3;

        // Data untuk statistik
        $statistics = [
            'buku_dipinjam' => 128,
            'menunggu_verifikasi' => $verificationCount,
            'total_anggota' => $totalAnggota,
            'total_buku' => $totalBuku,
            'total_kategori' => $totalKategori,
        ];

        // Data untuk aktivitas terbaru
        $recentBooks = Katalog::latest()->take(5)->get();

        return view('dashboard_admin', [
            'statistics' => $statistics,
            'recentBooks' => $recentBooks,
            'verificationCount' => $verificationCount,
        ]);
    }

    /**
     * Get statistics data for dashboard
     */
    public function getStatistics()
    {
        $totalBuku = Katalog::count();
        $totalKategori = Katalog::distinct('category')->count('category');
        $totalAnggota = User::count();

        return response()->json([
            'total_buku' => $totalBuku,
            'total_kategori' => $totalKategori,
            'total_anggota' => $totalAnggota,
        ]);
    }
}
