<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produk')->insert([
            [
                'nama' => 'Laptop',
                'deskripsi' => 'Laptop gaming dengan performa tinggi.',
                'stok' => 50,
                'harga' => 15000000,
                'gambar' => 'https://images.unsplash.com/photo-1629131653860-2646d5c6448a',
                'kategori_id' => 1, // Sesuaikan dengan id kategori "Elektronik"
            ],
            [
                'nama' => 'Kaos Distro',
                'deskripsi' => 'Kaos pria dengan desain unik.',
                'stok' => 100,
                'harga' => 150000,
                'gambar' => 'https://images.unsplash.com/photo-1596752077977-947f6d2e6900',
                'kategori_id' => 2, // Sesuaikan dengan id kategori "Pakaian"
            ],
            [
                'nama' => 'Kopi Arabika',
                'deskripsi' => 'Biji kopi pilihan dari pegunungan.',
                'stok' => 200,
                'harga' => 85000,
                'gambar' => 'https://images.unsplash.com/photo-1590481881180-8b65590b3433',
                'kategori_id' => 3, // Sesuaikan dengan id kategori "Makanan & Minuman"
            ],
        ]);
    }
}