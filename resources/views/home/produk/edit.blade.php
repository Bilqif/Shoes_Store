@extends('layouts.master')
@section('content')
<div class="content-wrapper">
  <!-- Content Header (Page header) -->

  <!-- /.content-header -->

  <section class="content">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h3>Edit Data Produk</h3>
          </div>

          <div class="card-body">
            <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" class="form-control" name="gambar" id="gambar"
                       aria-describedby="helpId" placeholder="" />
                @if($produk->gambar)
                  <img src="{{ asset('uploads/produk/' . $produk->gambar) }}" alt="Gambar Produk" width="100" class="mt-2">
                @endif
                @error('gambar')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" name="nama_produk" id="nama_produk"
                       aria-describedby="helpId" placeholder="" value="{{ old('nama_produk', $produk->nama_produk) }}" />
                @error('nama_produk')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="text" class="form-control" name="stok" id="stok"
                       aria-describedby="helpId" placeholder="" value="{{ old('stok', $produk->stok) }}" />
                @error('stok')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="text" class="form-control" name="harga" id="harga"
                       aria-describedby="helpId" placeholder="" value="{{ old('harga', $produk->harga) }}" />
                @error('harga')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <button class="btn btn-primary" type="submit">Simpan</button>
              <a class="btn btn-warning" href="{{ route('produk.index') }}">Kembali ke Halaman Produk</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
