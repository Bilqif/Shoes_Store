@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">


            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Struk Penjualan</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <h4>Shoes Store</h4>
                            <p>Jl. Ciumbuleuit No. 123, Kota Bandung</p>
                            <hr>
                        </div>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nama Pelanggan:</strong></td>
                                <td>{{ $detailpenjualan->nama_pelanggan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nama Produk:</strong></td>
                                <td>{{ $detailpenjualan->nama_produk }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga:</strong></td>
                                <td>Rp {{ number_format($detailpenjualan->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah:</strong></td>
                                <td>{{ $detailpenjualan->jumlah }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diskon:</strong></td>
                                <td>{{ $detailpenjualan->diskon }}%</td>
                            </tr>
                            <tr>
                                <td><strong>Total:</strong></td>
                                <td>Rp {{ number_format($detailpenjualan->total, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                        <hr>
                        <div class="text-center">
                            <p>Terima Kasih Atas Kunjungan Anda</p>
                            <p>{{ now()->format('d-m-Y H:i:s') }}</p>
                        </div>
                        <div class="text-center mt-3">
                            <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
                            <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
