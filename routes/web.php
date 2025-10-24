<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Registration routes (tidak perlu login)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware(['auth'])->group(function () {

    // Dashboard - dapat diakses oleh semua role (admin, manajer, sales)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data - hanya admin yang bisa CRUD
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('pelanggans', PelangganController::class);
        Route::resource('barangs', BarangController::class);
        Route::resource('users', UserController::class);
    });

    // Master Data Read-Only untuk Sales + Create Pelanggan
    Route::middleware(['role:sales'])->group(function () {
        // View data barang (read-only)
        Route::get('barangs-view', [BarangController::class, 'viewOnly'])->name('barangs.view');
        Route::get('barangs-view/{barang}', [BarangController::class, 'show'])->name('barangs.detail');
        
        // View dan Create pelanggan untuk sales
        Route::get('pelanggans-view', [PelangganController::class, 'viewOnly'])->name('pelanggans.view');
        Route::post('pelanggans-view', [PelangganController::class, 'salesStore'])->name('pelanggans.sales-store');
        Route::get('pelanggans-view/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggans.detail');
    });

    // Transaksi Barang Masuk - hanya admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('barang-masuk', BarangMasukController::class);
        Route::resource('barang-keluar', BarangKeluarController::class);
    });

    // Transaksi Barang Keluar - admin dan sales (sales hanya index dan store)
    Route::middleware(['role:sales'])->group(function () {
        Route::get('barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
        Route::post('barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
        // Sales tidak bisa delete barang keluar
    });

    // Laporan - admin dan manajer
    Route::middleware(['role:manager'])->group(function () {
        Route::prefix('laporan')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
            Route::get('/barang-masuk', [LaporanController::class, 'barangMasuk'])->name('laporan.barang-masuk');
            Route::get('/barang-keluar', [LaporanController::class, 'barangKeluar'])->name('laporan.barang-keluar');
            Route::get('/persediaan', [LaporanController::class, 'persediaan'])->name('laporan.persediaan');
            Route::get('/stok-akhir', [LaporanController::class, 'stokAkhir'])->name('laporan.stok-akhir');
        });
    });
});

// Test debug untuk batch input
Route::get('/test-batch-input', function () {
    $barangs = \App\Models\Barang::all();
    echo "<h1>🧪 Test Batch Input Debug</h1>";
    echo "<p>Total barang: " . $barangs->count() . "</p>";
    
    if ($barangs->count() > 0) {
        echo "<h3>📦 Data Barang:</h3>";
        echo "<ul>";
        foreach ($barangs as $barang) {
            echo "<li><strong>{$barang->kode_barang}</strong>: {$barang->nama_barang} (Stok: {$barang->stok})</li>";
        }
        echo "</ul>";
    }
    
    echo "<h3>🔧 JavaScript Debug:</h3>";
    echo "<p>Buka browser console (F12) untuk melihat log JavaScript</p>";
    echo "<p><a href='/barang-masuk' class='btn btn-primary'>Buka Barang Masuk</a></p>";
    
    return "";
});

// Testing FIFO
Route::get('/test-fifo', function () {
    $barang = \App\Models\Barang::where('nama', 'Barang FIFO Test')->first();
    if (!$barang) {
        return "Barang FIFO Test tidak ditemukan. Jalankan seeder dulu.";
    }
    
    echo "<h2>🧪 FIFO Test Data</h2>";
    echo "<p><strong>Barang:</strong> {$barang->nama} (ID: {$barang->id_barang})</p>";
    echo "<p><strong>Stok Total:</strong> {$barang->stok}</p>";
    echo "<p><strong>Stok FIFO:</strong> {$barang->stok_fifo}</p>";
    
    echo "<h3>📦 Batches (FIFO Order):</h3>";
    foreach ($barang->getBatchesFifo() as $batch) {
        echo "<p>🟢 Batch: {$batch->kode_barang_masuk} | Tanggal: {$batch->tanggal_masuk} | Masuk: {$batch->jumlah_masuk} | Sisa: {$batch->sisa}</p>";
    }
    
    echo "<hr>";
    echo "<h3>🧮 Test Scenario: Keluar 100 unit</h3>";
    echo "<p>Berdasarkan FIFO, jika keluar 100 unit:</p>";
    echo "<ul>";
    echo "<li>Batch 1 (80 unit) → habis → diambil 80</li>";
    echo "<li>Batch 2 (50 unit) → sisa 30 → diambil 20</li>";
    echo "<li>Batch 3 (30 unit) → tidak tersentuh → diambil 0</li>";
    echo "</ul>";
    
    echo "<p><a href='/barang-keluar' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚀 Test Transaksi Keluar</a></p>";
});

// Melihat detail transaksi keluar terakhir
Route::get('/test-fifo-result', function () {
    $lastKeluar = \App\Models\BarangKeluar::latest()->first();
    if (!$lastKeluar) {
        return "Belum ada transaksi keluar.";
    }
    
    echo "<h2>🧪 FIFO Test Result - Transaksi Terakhir</h2>";
    echo "<p><strong>Kode Keluar:</strong> {$lastKeluar->kode_keluar}</p>";
    echo "<p><strong>Tanggal:</strong> {$lastKeluar->tanggal_keluar}</p>";
    echo "<p><strong>Pelanggan:</strong> " . ($lastKeluar->pelanggan->nama ?? 'N/A') . "</p>";
    
    echo "<h3>📋 Detail FIFO Breakdown:</h3>";
    foreach ($lastKeluar->detailBarangKeluars as $detail) {
        echo "<p>🟢 Barang: {$detail->barang->nama} | Jumlah: {$detail->jumlah} | Keterangan: {$detail->keterangan}</p>";
    }
    
    echo "<hr>";
    
    // Cek kondisi batch setelah transaksi
    $barang = \App\Models\Barang::where('nama', 'Barang FIFO Test')->first();
    if ($barang) {
        echo "<h3>📦 Kondisi Batch Setelah Transaksi:</h3>";
        foreach ($barang->getBatchesFifo() as $batch) {
            echo "<p>🟢 Batch: {$batch->kode_barang_masuk} | Tanggal: {$batch->tanggal_masuk} | Masuk: {$batch->jumlah_masuk} | Sisa: {$batch->sisa}</p>";
        }
        echo "<p><strong>Total Stok FIFO Sekarang:</strong> {$barang->stok_fifo}</p>";
    }
    
    echo "<p><a href='/test-fifo' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔙 Kembali ke Test Data</a></p>";
});

// Test debug laporan persediaan
Route::get('/test-laporan-debug', function () {
    echo "<h2>DEBUG LAPORAN PERSEDIAAN</h2>";
    
    // Ambil data seperti di controller
    $barangs = \App\Models\Barang::with(['supplier', 'barangMasuks', 'detailBarangKeluars.barangKeluar'])->get();
    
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

// Debug query laporan persediaan
Route::get('/debug-query', function () {
    echo "<h2>DEBUG QUERY LAPORAN PERSEDIAAN</h2>";
    
    // Simulate controller logic
    $barangs = \App\Models\Barang::with(['supplier', 'barangMasuks', 'detailBarangKeluars.barangKeluar'])->get();
    
    echo "<p>1. Total barang di database: " . $barangs->count() . "</p>";
    echo "<p>2. Kode barang yang ada:</p><ul>";
    foreach ($barangs as $barang) {
        echo "<li>{$barang->kode_barang}: {$barang->nama_barang}</li>";
    }
    echo "</ul>";
    
    echo "<p>3. Total BarangKeluar: " . \App\Models\BarangKeluar::count() . "</p>";
    
    // Check data keluar detail
    $keluarData = \App\Models\BarangKeluar::with('detailBarangKeluars.barang')->get();
    echo "<p>4. Detail barang keluar:</p>";
    foreach ($keluarData as $keluar) {
        echo "<div style='border: 1px solid #ddd; margin: 5px; padding: 5px;'>";
        echo "<strong>Keluar: {$keluar->kode_barang_keluar} | Tanggal: {$keluar->tanggal_keluar}</strong><br>";
        foreach ($keluar->detailBarangKeluars as $detail) {
            $barangItem = $detail->barang;
            echo "&nbsp;&nbsp;- Barang: " . ($barangItem ? $barangItem->kode_barang . " (" . $barangItem->nama_barang . ")" : "NULL") . " | Qty: {$detail->jumlah}<br>";
        }
        echo "</div>";
    }
    
    // Check match dengan $barangs
    $barangCodes = $barangs->pluck('kode_barang')->toArray();
    echo "<p>5. Kode barang dari \$barangs: " . implode(', ', $barangCodes) . "</p>";
    
    echo "<p>6. Check matching:</p><ul>";
    foreach ($keluarData as $keluar) {
        foreach ($keluar->detailBarangKeluars as $detail) {
            $barangItem = $detail->barang;
            if ($barangItem) {
                $isMatch = in_array($barangItem->kode_barang, $barangCodes);
                echo "<li>{$barangItem->kode_barang} in barangs? " . ($isMatch ? "<span style='color: green;'>YES</span>" : "<span style='color: red;'>NO</span>") . "</li>";
            }
        }
    }
    echo "</ul>";
    
    return "";
});
