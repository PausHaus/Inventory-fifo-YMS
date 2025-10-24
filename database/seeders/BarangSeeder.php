<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop ASUS ROG',
                'satuan' => 'Unit',
                'stok' => 0,
                'supplier_id' => null
            ],
            [
                'kode_barang' => 'BRG002', 
                'nama_barang' => 'Mouse Wireless Logitech',
                'satuan' => 'Pcs',
                'stok' => 0,
                'supplier_id' => null
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Keyboard Mechanical',
                'satuan' => 'Pcs',
                'stok' => 0,
                'supplier_id' => null
            ],
            [
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Monitor LED 24 inch',
                'satuan' => 'Unit',
                'stok' => 0,
                'supplier_id' => null
            ],
            [
                'kode_barang' => 'BRG005',
                'nama_barang' => 'Speaker Bluetooth JBL',
                'satuan' => 'Unit',
                'stok' => 0,
                'supplier_id' => null
            ]
        ];

        foreach ($barangs as $barang) {
            \App\Models\Barang::create($barang);
        }

        $this->command->info('✅ Sample data barang berhasil dibuat!');
        $this->command->info('📦 ' . count($barangs) . ' barang telah ditambahkan ke database');
    }
}
