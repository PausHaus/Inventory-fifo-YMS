<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Barang;
use App\Models\Pelanggan;

class BarangKeluarSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama jika ada (gunakan delete karena ada foreign key constraint)
        DetailBarangKeluar::query()->delete();
        BarangKeluar::query()->delete();

        // Ambil data barang dan pelanggan
        $barang = Barang::first();
        $pelanggan = Pelanggan::first();

        if (!$barang || !$pelanggan) {
            $this->command->error('Please create barang and pelanggan first.');
            return;
        }

        // Buat beberapa sample barang keluar
        for ($i = 1; $i <= 3; $i++) {
            $barangKeluar = BarangKeluar::create([
                'kode_keluar' => 'BK' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'pelanggan_id' => $pelanggan->id_pelanggan,
                'tanggal_keluar' => now()->subDays($i),
                'keterangan' => 'Sample barang keluar ' . $i
            ]);

            // Buat detail untuk setiap barang keluar
            DetailBarangKeluar::create([
                'barang_keluar_id' => $barangKeluar->id_barang_keluar,
                'barang_id' => $barang->id_barang,
                'jumlah' => 10 * $i,
                'keterangan' => 'Sample detail ' . $i
            ]);
        }

        $this->command->info('Sample barang keluar created successfully.');
    }
}
