<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
Route::get('/posts', [\App\Http\Controllers\PostController::class, 'index']);  // method index dalam class PostController
