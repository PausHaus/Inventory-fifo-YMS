<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->string('kode_barang', 20)->primary(); // Ubah dari id_barang ke kode_barang
            // 🔗 relasi ke supplier
            $table->foreignId('supplier_id')
                  ->nullable()
                  ->constrained('suppliers', 'id_supplier')
                  ->onDelete('set null');
            $table->string('nama_barang', 100); // nama barang
            $table->string('satuan', 20)->nullable(); // pcs, box, dll
            $table->integer('stok')->default(0); // hasil akhir FIFO
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
