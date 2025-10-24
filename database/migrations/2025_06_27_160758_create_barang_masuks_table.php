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
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->string('kode_barang_masuk', 50)->primary(); // Auto-generate format IN{DDMMYYYY}-{sequence}
            $table->string('barang_id', 20)->index(); // Reference ke kode_barang
            $table->foreign('barang_id')->references('kode_barang')->on('barangs')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers', 'id_supplier')->onDelete('set null');
            $table->date('tanggal_masuk');
            $table->integer('jumlah_masuk'); // jumlah barang masuk
            $table->integer('sisa')->default(0); // sisa stok untuk FIFO tracking
            $table->string('keterangan', 150)->nullable(); // keterangan barang masuk
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
