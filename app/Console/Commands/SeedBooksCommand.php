<?php

namespace App\Console\Commands;

use App\Models\Katalog;
use Illuminate\Console\Command;

class SeedBooksCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:seed-books';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed sample books to database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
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

        foreach ($books as $book) {
            Katalog::firstOrCreate(
                ['title' => $book['title']],
                ['category' => $book['category'], 'description' => $book['description']]
            );
        }

        $this->info('Books seeded successfully!');
        $this->info(Katalog::count() . ' books in database');
    }
}
