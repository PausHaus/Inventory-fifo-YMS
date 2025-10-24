<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;

class FifoTestSeeder extends Seeder
{
    /**
     * Run the database seeder untuk testing FIFO
     */
    public function run(): void
    {
        // Pastikan ada supplier
        $supplier = Supplier::firstOrCreate(
            ['nama_supplier' => 'Supplier FIFO Test'],
            [
                'alamat' => 'Alamat Test',
                'telepon' => '08123456789'
            ]
        );

        // Pastikan ada barang untuk testing
        $barang = Barang::create([
            // kode_barang akan auto-generate (KB001)
            'nama_barang' => 'Barang FIFO Test',
            'satuan' => 'PCS',
            'stok' => 0,
            'supplier_id' => $supplier->id_supplier
        ]);

        // Hapus data barang masuk lama untuk barang ini (reset)
        BarangMasuk::where('barang_id', $barang->id_barang)->delete();

        // Buat beberapa batch masuk dengan tanggal berbeda (untuk testing FIFO)
        
        // Batch 1: Masuk kemarin, stok 80
        BarangMasuk::create([
            'barang_id' => $barang->id_barang,
            'supplier_id' => $supplier->id_supplier,
            'batch' => 'BATCH-001',
            'kode_masuk' => 'MSK-001',
            'tanggal_masuk' => now()->subDays(2)->format('Y-m-d'), // 2 hari lalu
            'jumlah_masuk' => 80,
            'sisa' => 80,
            'harga_satuan' => 10000,
            'total_harga' => 800000,
            'keterangan' => 'Batch pertama (FIFO Test)'
        ]);

        // Batch 2: Masuk hari ini, stok 50
        BarangMasuk::create([
            'barang_id' => $barang->id_barang,
            'supplier_id' => $supplier->id_supplier,
            'batch' => 'BATCH-002',
            'kode_masuk' => 'MSK-002',
            'tanggal_masuk' => now()->subDays(1)->format('Y-m-d'), // 1 hari lalu
            'jumlah_masuk' => 50,
            'sisa' => 50,
            'harga_satuan' => 12000,
            'total_harga' => 600000,
            'keterangan' => 'Batch kedua (FIFO Test)'
        ]);

        // Batch 3: Masuk hari ini, stok 30
        BarangMasuk::create([
            'barang_id' => $barang->id_barang,
            'supplier_id' => $supplier->id_supplier,
            'batch' => 'BATCH-003',
            'kode_masuk' => 'MSK-003',
            'tanggal_masuk' => now()->format('Y-m-d'), // hari ini
            'jumlah_masuk' => 30,
            'sisa' => 30,
            'harga_satuan' => 15000,
            'total_harga' => 450000,
            'keterangan' => 'Batch ketiga (FIFO Test)'
        ]);

        // Update stok total barang
        $barang->stok = $barang->stok_fifo;
        $barang->save();

        echo "✅ FIFO Test Data Created:\n";
        echo "   - Barang: {$barang->nama}\n";
        echo "   - Supplier: {$supplier->nama_supplier}\n";
        echo "   - Batch 1: 80 unit (tanggal: " . now()->subDays(2)->format('Y-m-d') . ")\n";
        echo "   - Batch 2: 50 unit (tanggal: " . now()->subDays(1)->format('Y-m-d') . ")\n";
        echo "   - Batch 3: 30 unit (tanggal: " . now()->format('Y-m-d') . ")\n";
        echo "   - Total Stok FIFO: {$barang->stok_fifo} unit\n";
        echo "\n📋 Scenario Test:\n";
        echo "   Jika keluar 100 unit, maka FIFO akan mengambil:\n";
        echo "   - 80 unit dari Batch 1 (habis)\n";
        echo "   - 20 unit dari Batch 2 (sisa 30)\n";
        echo "   - 0 unit dari Batch 3 (tetap 30)\n";
    }
}
