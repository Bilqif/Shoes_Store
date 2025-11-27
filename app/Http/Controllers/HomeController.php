<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;

class HomeController extends Controller
{
    public function index()
    {
        $pelangganCount = Pelanggan::count();
        $produkCount = Produk::count();
        $penjualanCount = Penjualan::count();
        $detailPenjualanCount = DetailPenjualan::count();

        return view('home.dashboard', compact('pelangganCount', 'produkCount', 'penjualanCount', 'detailPenjualanCount'));
    }
}
