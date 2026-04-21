<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display books for a given category slug.
     * Supported slugs: novel, komik, sejarah, bisnis, biografi, teknologi
     */
    public function show(Request $request, $slug)
    {
        $user = Auth::user();

        // map slug to proper category name (capitalized)
        $slug = strtolower($slug);
        $mapping = [
            'novel' => 'Novel',
            'komik' => 'Komik',
            'sejarah' => 'Sejarah',
            'bisnis' => 'Bisnis',
            'biografi' => 'Biografi',
            'teknologi' => 'Teknologi',
        ];

        if (!isset($mapping[$slug])) {
            // invalid category, redirect back with error
            return redirect()->route('katalog')->with('error', 'Kategori tidak ditemukan');
        }

        $categoryName = $mapping[$slug];
        $books = Katalog::whereRaw('LOWER(category) = ?', [strtolower($categoryName)])->get();

        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'kategori-mobile' : 'kategori';

        return view($viewName, [
            'books' => $books,
            'user' => $user,
            'categoryName' => $categoryName,
        ]);
    }
}
