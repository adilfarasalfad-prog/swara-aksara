<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Katalog;

class Peminjaman extends Model
{
    protected $table = 'peminjamens';

    protected $fillable = [
        'user_id',
        'katalog_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    /**
     * Relationship to the katalog (book) being borrowed.
     */
    public function katalog()
    {
        return $this->belongsTo(Katalog::class, 'katalog_id');
    }

    /**
     * Relationship to the user who borrowed the book.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
