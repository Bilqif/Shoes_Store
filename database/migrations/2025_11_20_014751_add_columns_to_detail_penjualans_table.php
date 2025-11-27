<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_penjualans', 'nama_pelanggan')) {
                $table->string('nama_pelanggan');
            }
            if (!Schema::hasColumn('detail_penjualans', 'nama_produk')) {
                $table->string('nama_produk');
            }
            if (!Schema::hasColumn('detail_penjualans', 'jumlah')) {
                $table->integer('jumlah');
            }
            if (!Schema::hasColumn('detail_penjualans', 'harga')) {
                $table->decimal('harga', 10, 2);
            }
            if (!Schema::hasColumn('detail_penjualans', 'diskon')) {
                $table->decimal('diskon', 8, 2)->default(0);
            }
            if (!Schema::hasColumn('detail_penjualans', 'total')) {
                $table->decimal('total', 10, 2);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'nama_produk', 'jumlah', 'harga', 'diskon', 'total']);
        });
    }
};
