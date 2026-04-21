<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user test siswa 1
        User::updateOrCreate(
            ['username' => 'violeta'],
            [
                'name' => 'Violeta',
                'email' => 'violeta@localhost',
                'password' => Hash::make('123456'),
                'kelas' => 'XI RPL',
                'nomor_induk' => '12345',
            ]
        );

        // Buat user test siswa 2 - Abian
        User::updateOrCreate(
            ['username' => 'abian'],
            [
                'name' => 'Abian',
                'email' => 'abian@localhost',
                'password' => Hash::make('123456'),
                'kelas' => 'XI RPL',
                'nomor_induk' => '12346',
            ]
        );

        // Seed katalog buku
        $this->call(KatalogSeeder::class);

        // Seed admin user (dino_admin)
        $this->call(AdminUserSeeder::class);
    }
}
