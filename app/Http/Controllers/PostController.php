<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Ambil Model Post

class PostController extends Controller
{
    // index()
    public function index()
    {
        // get all posts from model
        $posts = Post::latest()->get();

        // kirim ke view dengan helper compact
        return view('posts', compact('posts'));
    }
}
