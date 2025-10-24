<?php

use Illuminate\Support\Facades\Route;
use App\Models\Barang;

// Test route untuk debugging laporan persediaan
Route::get('/test-laporan-debug', function () {
    echo "<h2>DEBUG LAPORAN PERSEDIAAN</h2>";
    
    // Ambil data seperti di controller
    $barangs = Barang::with(['supplier', 'barangMasuks', 'detailBarangKeluars.barangKeluar'])->get();
    
    echo "<p>Total barang: " . $barangs->count() . "</p>";
    
    foreach ($barangs as $barang) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
        echo "<h3>BARANG: {$barang->kode_barang} - {$barang->nama_barang}</h3>";
        
        // Data masuk
        echo "<h4>Data Masuk (" . $barang->barangMasuks->count() . " records):</h4>";
        if ($barang->barangMasuks->count() > 0) {
            echo "<ul>";
            foreach ($barang->barangMasuks as $masuk) {
                echo "<li>MASUK: {$masuk->kode_barang_masuk} | Tanggal: {$masuk->tanggal_masuk} | Qty: {$masuk->jumlah}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Tidak ada data masuk</p>";
        }
        
        // Data keluar
        echo "<h4>Data Keluar (" . $barang->detailBarangKeluars->count() . " records):</h4>";
        if ($barang->detailBarangKeluars->count() > 0) {
            echo "<ul>";
            foreach ($barang->detailBarangKeluars as $detailKeluar) {
                $barangKeluar = $detailKeluar->barangKeluar;
                echo "<li>KELUAR: {$barangKeluar->kode_barang_keluar} | Tanggal: {$barangKeluar->tanggal_keluar} | Qty: {$detailKeluar->jumlah}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Tidak ada data keluar</p>";
        }
        
        echo "</div>";
    }
    
    return "";
});