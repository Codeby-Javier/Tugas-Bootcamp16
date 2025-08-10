<?php

namespace App\Http\Controllers;

use App\Models\Produk; // Pastikan ini ada
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    // Metode lain seperti create, store, show, edit, update, destroy akan dikosongkan untuk saat ini.
}