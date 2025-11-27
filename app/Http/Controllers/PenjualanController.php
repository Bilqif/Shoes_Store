<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::all();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $produks = \App\Models\Produk::all();
        $pelanggan = \App\Models\Pelanggan::all();
        return view('home.penjualan.create', compact('produks', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'         => 'required|date',
            'nama_pelanggan'  => 'required|string|max:255',
            'nama_produk'     => 'required|string|max:255',
            'jumlah'          => 'required|integer|min:1',
            'diskon'          => 'nullable|numeric|min:0',
        ]);

        // Ambil harga dari tabel produk berdasarkan nama_produk
        $produk = \App\Models\Produk::where('nama_produk', $request->nama_produk)->first();
        if (!$produk) {
            return back()->withErrors(['nama_produk' => 'Produk tidak ditemukan.']);
        }

        // Cek duplikasi data penjualan
        $existingPenjualan = Penjualan::where('tanggal', $request->tanggal)
            ->where('nama_pelanggan', $request->nama_pelanggan)
            ->where('nama_produk', $request->nama_produk)
            ->where('jumlah', $request->jumlah)
            ->first();
        if ($existingPenjualan) {
            return back()->withErrors(['duplicate' => 'Data penjualan dengan tanggal, pelanggan, produk, dan jumlah yang sama sudah ada.']);
        }

        $harga = $produk->harga;

        // Hitung total
        $subtotal = $request->jumlah * $harga;
        $total = $subtotal - ($subtotal * ($request->diskon ?? 0) / 100);

        Penjualan::create([
            'tanggal'         => $request->tanggal,
            'nama_pelanggan'  => $request->nama_pelanggan,
            'nama_produk'     => $request->nama_produk,
            'jumlah'          => $request->jumlah,
            'harga'           => $harga,
            'diskon'          => $request->diskon ?? 0,
            'total'           => $total,
        ]);

        // Kurangi stok produk
        $produk->stok -= $request->jumlah;
        $produk->save();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $produks = \App\Models\Produk::all();
        $pelanggan = \App\Models\Pelanggan::all();
        return view('home.penjualan.edit', compact('penjualan', 'produks', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'         => 'required|date',
            'nama_pelanggan'  => 'required|string|max:255',
            'nama_produk'     => 'required|string|max:255',
            'jumlah'          => 'required|integer|min:1',
            'harga'           => 'required|numeric|min:0',
            'diskon'          => 'nullable|numeric|min:0',
        ]);

        $penjualan = Penjualan::findOrFail($id);

        // Hitung total
        $subtotal = $request->jumlah * $request->harga;
        $total = $subtotal - ($subtotal * ($request->diskon ?? 0) / 100);

        $penjualan->update([
            'tanggal'         => $request->tanggal,
            'nama_pelanggan'  => $request->nama_pelanggan,
            'nama_produk'     => $request->nama_produk,
            'jumlah'          => $request->jumlah,
            'harga'           => $request->harga,
            'diskon'          => $request->diskon ?? 0,
            'total'           => $total,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diperbarui!');;

    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil dihapus!');

    }

    public function selesai($id)
    {
        $penjualan = Penjualan::findOrFail($id);

        // Copy data to detail_penjualan
        \App\Models\DetailPenjualan::create([
            'nama_pelanggan' => $penjualan->nama_pelanggan,
            'nama_produk'    => $penjualan->nama_produk,
            'harga'          => $penjualan->harga,
            'jumlah'         => $penjualan->jumlah,
            'diskon'         => $penjualan->diskon,
            'total'          => $penjualan->total,
        ]);

        return redirect()->route('detailpenjualan.index')->with('success', 'Penjualan berhasil diselesaikan dan dipindahkan ke detail penjualan!');
    }
}
