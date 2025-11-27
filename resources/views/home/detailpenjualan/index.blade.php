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
                        <h3>Data Detail Penjualan</h3>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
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
                                @foreach ($detailpenjualan as $detailpenjualan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detailpenjualan->nama_pelanggan }}</td>
                                    <td>{{ $detailpenjualan->nama_produk }}</td>
                                    <td>Rp {{ number_format($detailpenjualan->harga, 0, ',', '.') }}</td>
                                    <td>{{ $detailpenjualan->jumlah }}</td>
                                    <td>{{ $detailpenjualan->diskon }}%</td>
                                    <td>Rp {{ number_format($detailpenjualan->total, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('detailpenjualan.struk', $detailpenjualan->id) }}" class="btn btn-primary btn-sm">Struk</a>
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
