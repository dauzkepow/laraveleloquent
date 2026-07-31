<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Relasi Many to Many ke Model User dan set pivot table user_role
    public function users()
    {
        // user_role = table pivote
        return $this->belongsToMany(User::class, 'user_role');
    }
}
