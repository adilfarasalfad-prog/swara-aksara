<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Katalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function index(Request $request)
    {
        $books = Katalog::orderBy('id', 'desc')->paginate(12);
        return view('admin.data_buku', compact('books'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
        return view('admin.form_buku');
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit($id)
    {
        $book = Katalog::findOrFail($id);
        return view('admin.form_buku', compact('book'));
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'stock' => 'nullable|integer',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('books', 'public');
            $data['image'] = $path;
        }

        Katalog::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $book = Katalog::findOrFail($id);

        $data = $request->validate([
            'code' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'stock' => 'nullable|integer',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old file if exists
            if ($book->image && \Storage::disk('public')->exists($book->image)) {
                \Storage::disk('public')->delete($book->image);
            }
            $path = $request->file('image')->store('books', 'public');
            $data['image'] = $path;
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Perubahan disimpan.');
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy($id): RedirectResponse
    {
        $book = Katalog::findOrFail($id);
        // delete image file if exists
        if ($book->image && Storage::disk('public')->exists($book->image)) {
            Storage::disk('public')->delete($book->image);
        }
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku dihapus.');
    }
}
