<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Produk::create([
            'nama_produk' => 'Sepatu Nike',
            'stok' => 50,
            'harga' => 500000,
        ]);

        \App\Models\Produk::create([
            'nama_produk' => 'Sepatu Adidas',
            'stok' => 30,
            'harga' => 450000,
        ]);

        \App\Models\Produk::create([
            'nama_produk' => 'Sepatu Puma',
            'stok' => 20,
            'harga' => 400000,
        ]);
    }
}
