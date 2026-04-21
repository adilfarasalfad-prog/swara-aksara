<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;

class RiwayatController extends Controller
{
    /**
     * Display a listing of borrowing history with optional search.
     */
    public function index(Request $request)
    {
        $q = $request->input('q');

        $riwayats = Peminjaman::with('user', 'katalog')
            ->when($q, function ($query, $q) {
                $query->whereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', "%$q%")
                      ->orWhere('username', 'like', "%$q%");
                })
                ->orWhereHas('katalog', function ($k) use ($q) {
                    $k->where('title', 'like', "%$q%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('admin.riwayat', compact('riwayats', 'q'));
    }

    /**
     * Mark a loan as returned.
     */
    public function markReturned($id)
    {
        $item = Peminjaman::findOrFail($id);

        // Only increment stock if status is being changed from disetujui to dikembalikan
        if ($item->status === 'disetujui') {
            $katalog = $item->katalog;
            if ($katalog) {
                $katalog->increment('stock');
            }
        }

        $item->status = 'dikembalikan';
        $item->tanggal_kembali = now();
        $item->save();

        return redirect()->route('admin.riwayat.index')->with('success', 'Buku telah dikembalikan.');
    }
}
