<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController; // Tambahkan baris ini
use App\Http\Controllers\ProdukController;   // Tambahkan baris ini

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Anda bisa biarkan rute ini, atau ganti dengan tampilan lain jika diperlukan
Route::get('/', function () {
    return view('welcome');
});

// Resource routes untuk Kategori
Route::resource('kategori', KategoriController::class);

// Resource routes untuk Produk
Route::resource('produk', ProdukController::class);