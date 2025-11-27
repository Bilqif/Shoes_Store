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
            <h3>Edit Data Penjualan</h3>
          </div>

          <div class="card-body">
            <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" id="tanggal"
                       aria-describedby="helpId" placeholder="" value="{{ old('tanggal', $penjualan->tanggal) }}" />
                @error('tanggal')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <select class="form-control" name="nama_pelanggan" id="nama_pelanggan">
                  <option value="">Pilih Pelanggan</option>
                  @foreach($pelanggan as $pelanggan)
                    <option value="{{ $pelanggan->nama_pelanggan }}" {{ old('nama_pelanggan', $penjualan->nama_pelanggan) == $pelanggan->nama_pelanggan ? 'selected' : '' }}>
                      {{ $pelanggan->nama_pelanggan }}
                    </option>
                  @endforeach
                </select>
                @error('nama_pelanggan')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <select class="form-control" name="nama_produk" id="nama_produk" onchange="updateHarga()">
                  <option value="">Pilih Produk</option>
                  @foreach($produks as $produk)
                    <option value="{{ $produk->nama_produk }}" data-harga="{{ $produk->harga }}" {{ old('nama_produk', $penjualan->nama_produk) == $produk->nama_produk ? 'selected' : '' }}>
                      {{ $produk->nama_produk }}
                    </option>
                  @endforeach
                </select>
                @error('nama_produk')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" name="harga" id="harga" step="0.01"
                       aria-describedby="helpId" placeholder="" value="{{ old('harga', $penjualan->harga) }}" readonly />
                @error('harga')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="jumlah" id="jumlah"
                       aria-describedby="helpId" placeholder="" value="{{ old('jumlah', $penjualan->jumlah) }}" oninput="calculateTotal()" />
                @error('jumlah')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="diskon" class="form-label">Diskon (%)</label>
                <input type="number" class="form-control" name="diskon" id="diskon" step="0.01"
                       aria-describedby="helpId" placeholder="" value="{{ old('diskon', $penjualan->diskon) }}" oninput="calculateTotal()" />
                @error('diskon')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="total" class="form-label">Total</label>
                <input type="number" class="form-control" name="total" id="total" step="0.01"
                       aria-describedby="helpId" placeholder="" value="{{ old('total', $penjualan->total) }}" readonly />
                @error('total')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <script>
                function updateHarga() {
                  const select = document.getElementById('nama_produk');
                  const hargaInput = document.getElementById('harga');
                  const selectedOption = select.options[select.selectedIndex];
                  const harga = selectedOption.getAttribute('data-harga');
                  hargaInput.value = harga || '';
                  calculateTotal();
                }

                function calculateTotal() {
                  const harga = parseFloat(document.getElementById('harga').value) || 0;
                  const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
                  const diskon = parseFloat(document.getElementById('diskon').value) || 0;

                  const subtotal = harga * jumlah;
                  const total = subtotal - (subtotal * diskon / 100);

                  document.getElementById('total').value = total.toFixed(2);
                }

                // Set harga on page load if produk is selected
                document.addEventListener('DOMContentLoaded', function() {
                  updateHarga();
                });
              </script>

              <button class="btn btn-primary" type="submit">Simpan</button>
              <a class="btn btn-warning" href="{{ route('penjualan.index') }}">Kembali ke Halaman Penjualan</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
