<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        $detailpenjualan = DetailPenjualan::all();
        return view('home.detailpenjualan.index', compact('detailpenjualan'));
    }

    public function create()
    {
        return view('home.detailpenjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $subtotal = $request->jumlah * $request->harga;
        $total = $subtotal - ($subtotal * ($request->diskon ?? 0) / 100);

        DetailPenjualan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'jumlah' => $request->jumlah,
            'diskon' => $request->diskon ?? 0,
            'total' => $total,
        ]);

        return redirect()->route('detailpenjualan.index')->with('success', 'Data detail penjualan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $detailpenjualan = DetailPenjualan::findOrFail($id);
        return view('home.detailpenjualan.show', compact('detailpenjualan'));
    }

    public function edit($id)
    {
        $detailpenjualan = DetailPenjualan::findOrFail($id);
        return view('home.detailpenjualan.edit', compact('detailpenjualan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $detailpenjualan = DetailPenjualan::findOrFail($id);

        $subtotal = $request->jumlah * $request->harga;
        $total = $subtotal - ($subtotal * ($request->diskon ?? 0) / 100);

        $detailpenjualan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'jumlah' => $request->jumlah,
            'diskon' => $request->diskon ?? 0,
            'total' => $total,
        ]);

        return redirect()->route('detailpenjualan.index')->with('success', 'Data detail penjualan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $detailpenjualan = DetailPenjualan::findOrFail($id);
        $detailpenjualan->delete();

        return redirect()->route('detailpenjualan.index')->with('success', 'Data detail penjualan berhasil dihapus!');
    }

    public function struk($id)
    {
        $detailpenjualan = DetailPenjualan::findOrFail($id);
        return view('home.detailpenjualan.struk', compact('detailpenjualan'));
    }
}
