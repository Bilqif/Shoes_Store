@extends('layouts.master')
@section('content')
<div class="content-wrapper">

    <!-- Content Header -->


    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header">
                        <h3>Data Produk</h3>
                    </div>

                    <div class="card-body">
                        <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($produks as $produk)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <!-- Tampilkan gambar -->
                                    <td>
                                        @if ($produk->gambar)
                                            <img src="{{ asset('uploads/produk/' . $produk->gambar) }}"
                                                 width="70" height="70"
                                                 style="object-fit:cover; border-radius:6px;">
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td>{{ $produk->nama_produk }}</td>
                                    <td>{{ $produk->stok }}</td>
                                    <td>{{ number_format($produk->harga,0,',','.') }}</td>
                                    <td>
                                        <a class="btn btn-warning" href="{{ route('produk.edit', $produk->id) }}">Edit</a>
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
        </div>
    </section>

</div>

@endsection
