<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CartControllers extends Controller
{
    // 1. TAMPILKAN HALAMAN KERANJANG
    public function index(Request $request)
    {
        $cartItems = Cart::with('katalog')->where('user_id', Auth::id())->get();

        // Auto-detect if mobile device and render appropriate view
        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'keranjang-mobile' : 'keranjang';

        return view($viewName, compact('cartItems'));
    }

    // 2. TAMBAH KE KERANJANG
    public function addToCart($id)
    {
        $userId = Auth::id();
        $exists = Cart::where('user_id', $userId)->where('katalog_id', $id)->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Buku sudah ada di keranjang!');
        }

        Cart::create([
            'user_id' => $userId,
            'katalog_id' => $id
        ]);

        return redirect()->route('keranjang')->with('success', 'Berhasil ditambah ke keranjang!');
    }

    // 3. HAPUS DARI KERANJANG
    public function destroy($id)
    {
        $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->first();
        if ($cartItem) {
            $cartItem->delete();
            return redirect()->back()->with('success', 'Buku dihapus dari keranjang.');
        }
        return redirect()->back()->with('error', 'Gagal menghapus buku.');
    }

    // 4. GENERATE QR CODE UNTUK PREVIEW
    public function generateQrCode(Request $request)
    {
        $userId = Auth::id();
        $returnDate = $request->input('return_date');
        $cartItems = Cart::with('katalog')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong!'
            ], 400);
        }

        // Create transaction ID
        $transactionId = 'LOAN-' . $userId . '-' . time();

        // Compile loan data for QR code
        $bookCount = $cartItems->count();
        $bookTitles = $cartItems->pluck('katalog.title')->implode(', ');

        // Create ultra-simple scannable format
        $qrData = implode('|', [
            $transactionId,
            $userId,
            str_replace('|', '-', Auth::user()->name),
            $returnDate,
            $bookCount
        ]);

        // Generate SVG QR code (no imagick needed)
        $qrSvg = QrCode::format('svg')
            ->size(500)
            ->errorCorrection('H')
            ->generate($qrData);

        // store transaction and data
        session(['loan_transaction_id' => $transactionId]);
        session(['loan_data' => $qrData]);

        return response()->json([
            'success' => true,
            'qr_svg' => base64_encode($qrSvg),
            'transaction_id' => $transactionId,
            'book_count' => $bookCount,
            'book_titles' => $bookTitles,
            'scan_data' => $qrData
        ]);
    }

    // 5. PROSES PEMINJAMAN (CHECKOUT)
    public function checkout(Request $request)
    {
        $userId = Auth::id();
        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang kamu masih kosong!');
        }

        $returnDate = $request->input('return_date');

        foreach ($cartItems as $item) {
            Peminjaman::create([
                'user_id' => $userId,
                'katalog_id' => $item->katalog_id,
                'tanggal_pinjam' => Carbon::now(),
                'tanggal_kembali' => $returnDate,
                'status' => 'menunggu'
            ]);
        }

        // Clear cart
        Cart::where('user_id', $userId)->delete();

        // Clear loan session data
        session()->forget(['loan_transaction_id', 'loan_data']);

        return redirect()->route('riwayat')->with('success', 'Peminjaman berhasil diajukan!');
    }

    // 6. VERIFIKASI PEMINJAMAN (DARI ADMIN SCAN)
    public function verifyLoan(Request $request)
    {
        $transactionId = $request->input('transaction_id');
        $scanData = $request->input('scan_data');

        // Parse scan data: LOAN-id|userId|userName|returnDate|bookCount
        $parts = explode('|', $scanData);
        if (count($parts) < 5) {
            return response()->json([
                'success' => false,
                'message' => 'Data QR tidak valid'
            ], 400);
        }

        $userId = $parts[1];
        $returnDate = $parts[3];

        // Get cart items for this user
        $cartItems = Cart::with('katalog')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong untuk user ini'
            ], 400);
        }

        try {
            // Create peminjaman records
            foreach ($cartItems as $item) {
                Peminjaman::create([
                    'user_id' => $userId,
                    'katalog_id' => $item->katalog_id,
                    'tanggal_pinjam' => Carbon::now(),
                    'tanggal_kembali' => $returnDate,
                    'status' => 'disetujui'
                ]);

                // Deduct stock when loan is approved
                $katalog = \App\Models\Katalog::find($item->katalog_id);
                if ($katalog && $katalog->stock > 0) {
                    $katalog->decrement('stock');
                }
            }

            // Clear cart
            Cart::where('user_id', $userId)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil diverifikasi',
                'user_id' => $userId,
                'book_count' => $cartItems->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}


