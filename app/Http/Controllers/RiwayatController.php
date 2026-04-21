<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        // ambil riwayat pinjaman dari table peminjamens
        $riwayats = \App\Models\Peminjaman::where('user_id', $user->id)
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        // Auto-detect if mobile device and render appropriate view
        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'riwayat-mobile' : 'riwayat';

        return view($viewName, [
            'user' => $user,
            'riwayats' => $riwayats,
        ]);
    }

    public function detail($id)
    {
        $user = Auth::user();

        // Hitung total pinjaman user (jika punya relasi ke tabel borrowings)
        $totalBorrowings = 0; // Default 0, sesuaikan jika ada tabel borrowings

        // TODO: Ambil data detail riwayat dari database berdasarkan ID
        // Untuk sekarang, pass dummy data ke view
        $borrowing = [
            'id' => $id,
            'transaction_id' => '#TRX-' . str_pad($id, 6, '0', STR_PAD_LEFT),
            'title' => 'Laskar Pelangi',
            'category' => 'Novel',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'borrow_date' => '08 Mei 2024',
            'return_date' => '15 Mei 2024',
            'status' => 'Tepat Waktu',
            'status_color' => 'green',
            'late_fee' => 0,
        ];

        // Add total borrowings ke user object
        $user->total_borrowings = $totalBorrowings;

        return view('detil_riwayat', [
            'user' => $user,
            'borrowing' => $borrowing
        ]);
    }
}
