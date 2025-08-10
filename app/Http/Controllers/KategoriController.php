<?php

namespace App\Http\Controllers;

use App\Models\Kategori; // Pastikan ini ada
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    // Metode lain seperti create, store, show, edit, update, destroy akan dikosongkan untuk saat ini.
}