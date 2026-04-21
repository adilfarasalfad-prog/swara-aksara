<?php

// Script untuk insert sample data books
// Jalankan dari browser: http://localhost:8000/seed-data

use App\Models\Katalog;
use Illuminate\Support\Facades\Route;

Route::get('/seed-data', function() {
    $books = [
        ['title' => 'Fisika Dasar Kelas XI', 'category' => 'Pelajaran', 'description' => 'Buku pelajaran fisika untuk kelas XI'],
        ['title' => 'Kimia Organik', 'category' => 'Pelajaran', 'description' => 'Materi kimia organik lengkap'],
        ['title' => 'Biologi Sel', 'category' => 'Pelajaran', 'description' => 'Panduan mempelajari biologi sel'],
        ['title' => 'Laskar Pelangi', 'category' => 'Fiksi', 'description' => 'Novel terbaik karya Andrea Hirata'],
        ['title' => 'Pergi ke Bulan', 'category' => 'Fiksi', 'description' => 'Cerita fantasi penuh imajinasi'],
        ['title' => 'Bumi Manusia', 'category' => 'Fiksi', 'description' => 'Karya sastra klasik Indonesia'],
        ['title' => 'Biografi Steve Jobs', 'category' => 'Biografi', 'description' => 'Kehidupan visioner pendiri Apple'],
        ['title' => 'Kisah Sukses Elon Musk', 'category' => 'Biografi', 'description' => 'Perjalanan entrepreneur inovatif'],
        ['title' => 'Alat Laboratorium Dasar', 'category' => 'Inventaris', 'description' => 'Panduan penggunaan alat lab'],
        ['title' => 'Mikroskop Digital', 'category' => 'Inventaris', 'description' => 'Petunjuk teknis alat pembelajaran'],
    ];

    $count = 0;
    foreach ($books as $book) {
        $exists = Katalog::where('title', $book['title'])->exists();
        if (!$exists) {
            Katalog::create($book);
            $count++;
        }
    }

    return "✅ Inserted $count new books. Total books: " . Katalog::count();
});
