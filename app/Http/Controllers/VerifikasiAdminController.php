<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class VerifikasiAdminController extends Controller
{
    /**
     * Display verification list for borrowings
     */
    public function index()
    {
        // Fetch real data from database - show all verifications with their current status
        $allVerifications = Peminjaman::with(['user', 'katalog'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'user_name' => $item->user->name ?? 'Unknown',
                    'user_class' => $item->user->kelas ?? '-',
                    'book_title' => $item->katalog->title ?? $item->katalog->judul ?? 'Unknown',
                    'book_author' => $item->katalog->author ?? '-',
                    'book_category' => $item->katalog->category ?? '-',
                    'borrow_date' => $item->tanggal_pinjam,
                    'expected_return_date' => $item->tanggal_kembali,
                    'status' => $item->status,
                    'note' => 'Menunggu verifikasi petugas'
                ];
            });

        $isMobile = request()->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'verifikasi_admin-mobile' : 'verifikasi_admin';

        return view($viewName, [
            'pendingVerifications' => $allVerifications
        ]);
    }

    /**
     * Approve borrowing verification
     */
    public function approve($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            $peminjaman->update(['status' => 'disetujui']);

            return redirect()->route('admin.verifikasi')
                ->with('success', 'Peminjaman telah diverifikasi dan disetujui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.verifikasi')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Reject borrowing verification
     */
    public function reject($id, Request $request)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            $peminjaman->update(['status' => 'ditolak']);

            return redirect()->route('admin.verifikasi')
                ->with('error', 'Peminjaman telah ditolak.');
        } catch (\Exception $e) {
            return redirect()->route('admin.verifikasi')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Get verification count for dashboard
     */
    public static function getVerificationCount()
    {
        // TODO: Hitung dari database
        // Untuk sekarang return dummy data
        return 3;
    }
}
