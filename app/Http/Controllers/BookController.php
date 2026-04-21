<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $books = Katalog::all();

        // Auto-detect if mobile device and render appropriate view
        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'katalog-mobile' : 'katalog';

        return view($viewName, ['books' => $books, 'user' => $user]);
    }

    public function show(Request $request, $id)
    {
        $user = Auth::user();
        $book = Katalog::find($id);

        if (!$book) {
            return redirect()->route('katalog')->with('error', 'Buku tidak ditemukan');
        }

        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'buku-detail-mobile' : 'buku-detail';

        return view($viewName, ['book' => $book, 'user' => $user]);
    }

    public function store(Request $request)
    {
        // 1. Validasi data agar tidak kosong atau salah format
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'image' => 'nullable|string',
        ]);

        // 2. Proses Mass Assignment
        // Ini jauh lebih ringkas daripada mengisi satu-satu
        Katalog::create($validated);

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke katalog!');
    }
}
