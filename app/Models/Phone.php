<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    use HasFactory;

    // buat relasi BelongsTo dari Model Phone ke Model User atau table users
    // memberitahu bahwa Model Phone ini dimiliki oleh Model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
