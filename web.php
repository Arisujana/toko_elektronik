<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\BarangController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata');
Route::resource('barang', BarangController::class);  // Ini akan membuat beberapa route untuk CRUD