<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'nama_pelanggan',
        'nama_produk',
        'harga',
        'jumlah',
        'diskon',
        'total',
    ];
}
