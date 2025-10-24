<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Barang;
use App\Models\Pelanggan;

class CreateSampleBarangKeluar extends Command
{
    protected $signature = 'create:sample-barang-keluar';
    protected $description = 'Create sample data for barang keluar';

    public function handle()
    {
        // Cek apakah sudah ada data
        if (BarangKeluar::count() > 0) {
            $this->info('Sample data already exists.');
            return;
        }

        // Ambil data barang dan pelanggan
        $barang = Barang::first();
        $pelanggan = Pelanggan::first();

        if (!$barang) {
            $this->error('No barang found. Please create barang first.');
            return;
        }

        if (!$pelanggan) {
            $this->error('No pelanggan found. Please create pelanggan first.');
            return;
        }

        // Buat sample barang keluar
        $barangKeluar = BarangKeluar::create([
            'kode_keluar' => 'BK001',
            'pelanggan_id' => $pelanggan->id_pelanggan,
            'tanggal_keluar' => now(),
            'keterangan' => 'Sample barang keluar'
        ]);

        // Buat detail barang keluar
        DetailBarangKeluar::create([
            'barang_keluar_id' => $barangKeluar->id_barang_keluar,
            'barang_id' => $barang->id_barang,
            'jumlah' => 10,
            'keterangan' => 'Sample detail'
        ]);

        $this->info('Sample barang keluar created successfully.');
    }
}
