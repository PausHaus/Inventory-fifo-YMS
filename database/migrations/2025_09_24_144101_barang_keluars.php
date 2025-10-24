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
        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->string('kode_barang_keluar', 50)->primary(); // Auto-generate format OUT{DDMMYYYY}-{sequence}

            // relasi ke tabel pelanggan
            $table->string('pelanggan_id', 20)->nullable()->index(); // Reference ke kode_pelanggan
            $table->foreign('pelanggan_id')->references('kode_pelanggan')->on('pelanggans')->onDelete('set null');
  
            $table->date('tanggal_keluar');              // tanggal transaksi keluar
            $table->string('keterangan', 150)->nullable(); // catatan tambahan
            
            // Relasi ke tabel users (tracking siapa yang mengeluarkan barang)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_keluars', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_id']);
            $table->dropForeign(['user_id']);
        });
        
        Schema::dropIfExists('barang_keluars');
    }
};
