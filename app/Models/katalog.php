<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
    protected $table = 'katalogs';

    // Tentukan kolom mana saja yang boleh diisi secara massal
    protected $fillable = [
        'code',
        'title',
        'author',
        'publisher',
        'year',
        'stock',
        'category',
        'image',
    ];
}
