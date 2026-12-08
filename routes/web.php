<?php

use App\Http\Controllers\MitetakiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MitetakiController::class, 'index'])->name('home');

// Contoh route login (sesuaikan kalau sudah punya controller/view login sendiri)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Contoh route khusus admin & owner
Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    // Route dashboard / kelola data Mitetaki di sini
});