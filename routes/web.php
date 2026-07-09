<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

// Tampilan Landing Page Utama (Umum)
Route::get('/', function () {
    return view('welcome');
});

// Proses Auth complete
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Halaman setelah login
Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        $posts = App\Models\Post::orderBy('created_at', 'desc')->get();
        
        return view('home', compact('posts'));
    })->name('home');
    
    Route::get('/post', [PostController::class, 'index']);
});