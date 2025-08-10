<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;
    
    // Tambahkan baris ini untuk menentukan nama tabel yang benar
    protected $table = 'kategori'; 
}