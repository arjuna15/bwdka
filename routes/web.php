<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', [UserController::class, 'index'])->name('index'); // Tambahkan ini
Route::get('/kontak', [UserController::class, 'kontak'])->name('kontak'); // Tambahkan ini
Route::get('/list', [UserController::class, 'list'])->name('list'); // Tambahkan ini
