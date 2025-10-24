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
        Schema::create('pelanggans', function (Blueprint $table) {
             $table->string('kode_pelanggan', 20)->primary(); // Ubah dari id_pelanggan ke kode_pelanggan
             
             // Relasi ke tabel users (sales yang menangani pelanggan)
             $table->unsignedBigInteger('user_id')->nullable();
             $table->string('nama_sales', 100)->nullable(); // Menyimpan nama sales
             
             $table->string('nama_pelanggan', 100);
             $table->string('nama_perusahaan', 100)->nullable();
             
             $table->text('alamat')->nullable();
             $table->string('telepon', 20)->nullable();
             $table->string('email', 100)->nullable();
             $table->timestamps();
             
             // Foreign key constraint dengan set null jika user dihapus
             $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        
        Schema::dropIfExists('pelanggans');
    }
};
