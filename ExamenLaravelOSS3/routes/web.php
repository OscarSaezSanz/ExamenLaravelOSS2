<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('home');

// Rutas del blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/post/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/user/{userId}', [BlogController::class, 'userPosts'])->name('blog.user');
