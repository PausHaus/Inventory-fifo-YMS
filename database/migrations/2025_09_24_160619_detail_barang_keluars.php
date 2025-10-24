<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_barang_keluars', function (Blueprint $table) {
            $table->bigIncrements('id_detail');
            $table->string('barang_keluar_id', 50)->index(); // Reference ke kode_barang_keluar
            $table->foreign('barang_keluar_id')->references('kode_barang_keluar')->on('barang_keluars')->onDelete('cascade');
            $table->string('barang_id', 20)->index(); // Reference ke kode_barang
            $table->foreign('barang_id')->references('kode_barang')->on('barangs')->onDelete('restrict'); // RESTRICT: Tidak boleh hapus barang jika masih ada transaksi
            $table->integer('jumlah'); // jumlah barang keluar
            $table->string('keterangan', 150)->nullable(); // keterangan detail barang keluar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_barang_keluars');
    }
};
