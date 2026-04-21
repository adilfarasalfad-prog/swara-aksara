<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'katalog_id'];

    public function katalog()
    {
        return $this->belongsTo(katalog::class, 'katalog_id');
    }
}
