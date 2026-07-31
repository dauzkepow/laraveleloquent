<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    public function post()
    {
        // relasi kebalikan dari comment ke post
        // Model Comment ini dimiliki oleh Model Post
        return $this->belongsTo(Post::class);
    }
}
