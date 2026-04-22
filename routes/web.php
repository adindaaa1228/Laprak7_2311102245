<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman utama
Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

// Endpoint AJAX - mengembalikan data JSON
Route::get('/mahasiswa', [MahasiswaController::class, 'getData'])->name('mahasiswa.data');