<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Pelanggan;

class CreateSampleDataCommand extends Command
{
    protected $signature = 'create:sample-data';
    protected $description = 'Create sample data for testing';

    public function handle()
    {
        $this->info('Creating sample data...');

        // Pastikan ada barang
        $barang = Barang::first();
        if (!$barang) {
            Barang::create([
                // kode_barang akan auto-generate (KB001)
                'nama_barang' => 'Sample Barang',
                'supplier_id' => 1,
                'satuan' => 'PCS',
                'stok' => 0
            ]);
            $barang = Barang::first();
            $this->info('✓ Sample barang created');
        }

        // Buat barang masuk
        $barangMasuk = BarangMasuk::create([
            'barang_id' => $barang->id_barang,
            'batch' => 'BATCH001',
            'tanggal_masuk' => '2025-10-01',
            'jumlah_masuk' => 100,
            'sisa' => 80,
            'keterangan' => 'Penerimaan awal'
        ]);

        // Update stok barang
        $barang->stok = 80;
        $barang->save();

        $this->info('✓ Sample barang masuk created');

        // Pastikan ada pelanggan
        $pelanggan = Pelanggan::first();
        if (!$pelanggan) {
            $this->info('No pelanggan found, please create pelanggan first');
            return;
        }

        // Buat barang keluar
        $barangKeluar = BarangKeluar::create([
            'kode_keluar' => 'OUT001',
            'pelanggan_id' => $pelanggan->id_pelanggan,
            'tanggal_keluar' => '2025-10-08',
            'keterangan' => 'Penjualan testing'
        ]);

        // Buat detail barang keluar
        DetailBarangKeluar::create([
            'barang_keluar_id' => $barangKeluar->id_barang_keluar,
            'barang_id' => $barang->id_barang,
            'jumlah' => 20,
        ]);

        // Update sisa di barang masuk dan stok barang
        $barangMasuk->sisa = 80;
        $barangMasuk->save();

        $barang->stok = 80;
        $barang->save();

        $this->info('✓ Sample barang keluar created');
        $this->info('Sample data creation completed!');

        return Command::SUCCESS;
    }
}