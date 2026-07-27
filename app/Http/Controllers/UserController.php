<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Ambil Model User
use App\Models\User;

class UserController extends Controller
{

    public function index()
    {
        // get users from model
        $users = User::latest()->get();

        // kirim ke view dengan helper compact
        return view('users', compact('users'));
    }
}
