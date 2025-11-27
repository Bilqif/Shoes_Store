<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan',
        'nama_produk',
        'harga',
        'jumlah',
        'diskon',
        'total',
    ];
}
