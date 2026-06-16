<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

// === USER ===
Route::get('/user/create', [UserController::class, 'create']);
Route::post('/user/store', [UserController::class, 'store']);

// Akses profil tanpa ID → redirect ke user terbaru
Route::get('/user/profile', function () {
    $latest = \App\Models\User::latest()->first();
    return redirect('/user/' . $latest->id . '/profile');
});

// Route profil dengan ID HARUS DITARUH PALING BAWAH
Route::get('/user/{id}/profile', [UserController::class, 'profile']);


// === BOOKS ===
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/create', [BookController::class, 'create']);
Route::post('/books/store', [BookController::class, 'store']);
Route::get('/books/{id}', [BookController::class, 'show']);
