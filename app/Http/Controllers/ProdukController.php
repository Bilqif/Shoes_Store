<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    // -------------------- INDEX --------------------
    public function index()
    {
        $produks = Produk::all();
        return view('home.produk.index', compact('produks'));
    }

    // -------------------- CREATE --------------------
    public function create()
    {
        return view('home.produk.create');
    }

    // -------------------- STORE --------------------
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/produk'), $namaGambar);
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'gambar'      => $namaGambar,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // -------------------- EDIT --------------------
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));
    }

    // -------------------- UPDATE --------------------
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $namaGambar = $produk->gambar;

        if ($request->hasFile('gambar')) {
            if ($namaGambar && file_exists(public_path('uploads/produk/'.$namaGambar))) {
                unlink(public_path('uploads/produk/'.$namaGambar));
            }

            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/produk'), $namaGambar);
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'gambar'      => $namaGambar,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // -------------------- DELETE --------------------
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && file_exists(public_path('uploads/produk/'.$produk->gambar))) {
            unlink(public_path('uploads/produk/'.$produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
