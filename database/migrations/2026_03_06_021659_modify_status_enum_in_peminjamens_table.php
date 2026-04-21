<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify ENUM to add 'dikembalikan' status
        DB::statement("ALTER TABLE peminjamens MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'dikembalikan') DEFAULT 'menunggu'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original ENUM
        DB::statement("ALTER TABLE peminjamens MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'kembali') DEFAULT 'menunggu'");
    }
};
