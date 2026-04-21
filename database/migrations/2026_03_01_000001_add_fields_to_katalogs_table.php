<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('katalogs', function (Blueprint $table) {
            $table->string('code')->nullable()->after('id');
            $table->string('author')->nullable()->after('title');
            $table->string('publisher')->nullable()->after('author');
            $table->integer('year')->nullable()->after('publisher');
            $table->integer('stock')->default(0)->after('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('katalogs', function (Blueprint $table) {
            $table->dropColumn(['code', 'author', 'publisher', 'year', 'stock']);
        });
    }
};
