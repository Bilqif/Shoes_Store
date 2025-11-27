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
            <h3>Edit Data Pelanggan</h3>
          </div>

          <div class="card-body">
            <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
              @csrf
              {{-- jika menggunakan route resource dan PUT --}}
              @method('PUT')

              <div class="mb-3">
                <label for="name" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan"
                       aria-describedby="helpId" placeholder="" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" />
                @error('nama_pelanggan')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" name="alamat" id="alamat"
                       aria-describedby="helpId" placeholder="" value="{{ old('alamat', $pelanggan->alamat) }}" />
                @error('alamat')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <button class="btn btn-primary" type="submit">Simpan</button>
              <a class="btn btn-warning" href="{{ route('pelanggan.index') }}">Kembali ke Halaman Pelanggan</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
