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
                        <h3>Data Penjualan</h3>
                    </div>

                    <div class="card-body">
                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">Tambah Penjualan</a>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Nama Produk</th>
                                    <th>Harga (Rp)</th>
                                    <th>Jumlah</th>
                                    <th>Diskon (%)</th>
                                    <th>Total (Rp)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($penjualan as $penjualan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $penjualan->tanggal }}</td>
                                    <td>{{ $penjualan->nama_pelanggan }}</td>
                                    <td>{{ $penjualan->nama_produk }}</td>
                                    <td>Rp {{ number_format($penjualan->harga, 0, ',', '.') }}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>{{ $penjualan->diskon }}%</td>
                                    <td>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                    <td>
                                        <a class="btn btn-warning" href="{{ route('penjualan.edit', $penjualan->id) }}">edit</a>
                                        <form action="{{ route('penjualan.selesai', $penjualan->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin menyimpan penjualan ini?')">simpan</button>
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
