<?php

namespace Database\Seeders;

use App\Models\Katalog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            // Novel
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang', 'year' => 2005, 'stock' => 5, 'category' => 'Novel', 'code' => 'NOV001'],
            ['title' => 'Saman', 'author' => 'Ayu Utami', 'publisher' => 'Kepustakaan Populer Gramedia', 'year' => 1998, 'stock' => 3, 'category' => 'Novel', 'code' => 'NOV002'],
            ['title' => 'Perahu Kertas', 'author' => 'Dewi Lestari', 'publisher' => 'Bentang', 'year' => 2011, 'stock' => 4, 'category' => 'Novel', 'code' => 'NOV003'],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1980, 'stock' => 2, 'category' => 'Novel', 'code' => 'NOV004'],

            // Komik
            ['title' => 'One Piece Volume 1', 'author' => 'Eiichiro Oda', 'publisher' => 'Shonen Jump', 'year' => 1997, 'stock' => 2, 'category' => 'Komik', 'code' => 'KOM001'],
            ['title' => 'Attack on Titan Volume 1', 'author' => 'Hajime Isayama', 'publisher' => 'Bessatsu Shonen Magazine', 'year' => 2009, 'stock' => 3, 'category' => 'Komik', 'code' => 'KOM002'],
            ['title' => 'Naruto Volume 1', 'author' => 'Masashi Kishimoto', 'publisher' => 'Weekly Shonen Jump', 'year' => 1999, 'stock' => 2, 'category' => 'Komik', 'code' => 'KOM003'],
            ['title' => 'Doraemon Volume 1', 'author' => 'Fujiko F. Fujio', 'publisher' => 'Shogakukan', 'year' => 1969, 'stock' => 4, 'category' => 'Komik', 'code' => 'KOM004'],

            // Sejarah
            ['title' => 'Sejarah Indonesia Modern', 'author' => 'M.C. Ricklefs', 'publisher' => 'Serambi', 'year' => 2008, 'stock' => 4, 'category' => 'Sejarah', 'code' => 'SEJ001'],
            ['title' => 'Revolusi Kemerdekaan Indonesia', 'author' => 'Sartono Kartodirdjo', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2002, 'stock' => 3, 'category' => 'Sejarah', 'code' => 'SEJ002'],
            ['title' => 'Perang Dunia II', 'author' => 'Tony Judt', 'publisher' => 'Bentang Pustaka', 'year' => 2005, 'stock' => 2, 'category' => 'Sejarah', 'code' => 'SEJ003'],

            // Bisnis
            ['title' => 'Think and Grow Rich', 'author' => 'Napoleon Hill', 'publisher' => 'Binarupa Aksara', 'year' => 1937, 'stock' => 6, 'category' => 'Bisnis', 'code' => 'BIS001'],
            ['title' => 'The Lean Startup', 'author' => 'Eric Ries', 'publisher' => 'Crown Publishing', 'year' => 2011, 'stock' => 5, 'category' => 'Bisnis', 'code' => 'BIS002'],
            ['title' => 'Good to Great', 'author' => 'Jim Collins', 'publisher' => 'HarperBusiness', 'year' => 2001, 'stock' => 4, 'category' => 'Bisnis', 'code' => 'BIS003'],

            // Biografi
            ['title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'publisher' => 'Simon & Schuster', 'year' => 2011, 'stock' => 4, 'category' => 'Biografi', 'code' => 'BIO001'],
            ['title' => 'Elon Musk: Tesla, SpaceX, and the Quest for a Fantastic Future', 'author' => 'Ashlee Vance', 'publisher' => 'Ecco', 'year' => 2015, 'stock' => 3, 'category' => 'Biografi', 'code' => 'BIO002'],
            ['title' => 'Mandela: The Authorized Biography', 'author' => 'Anthony Sampson', 'publisher' => 'Knopf', 'year' => 1999, 'stock' => 2, 'category' => 'Biografi', 'code' => 'BIO003'],

            // Teknologi
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'year' => 2008, 'stock' => 5, 'category' => 'Teknologi', 'code' => 'TEK001'],
            ['title' => 'The Pragmatic Programmer', 'author' => 'David Thomas & Andrew Hunt', 'publisher' => 'Addison-Wesley', 'year' => 1999, 'stock' => 3, 'category' => 'Teknologi', 'code' => 'TEK002'],
            ['title' => 'Design Patterns', 'author' => 'Gang of Four', 'publisher' => 'Addison-Wesley', 'year' => 1994, 'stock' => 2, 'category' => 'Teknologi', 'code' => 'TEK003'],
        ];

        foreach ($books as $book) {
            Katalog::create($book);
        }
    }
}
