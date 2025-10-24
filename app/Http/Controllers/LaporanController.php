<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Barang;
use App\Models\Supplier;
 // dari laravel-dompdf

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    // 🔹 Laporan Barang Masuk
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with('barang.supplier');

        if ($request->filled(['tanggal_mulai', 'tanggal_selesai'])) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        $barangMasuk = $query->get();

        if ($request->has('cetak')) {
            $pdf = PDF::loadView('laporan.masuk', ['data' => $barangMasuk])
                      ->setPaper('a4', 'portrait');
            return $pdf->download('laporan-barang-masuk.pdf');
        }

        return view('laporan.barang_masuk', compact('barangMasuk'));
    }

    // 🔹 Laporan Barang Keluar
    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with('detailBarangKeluars.barang', 'pelanggan');

        if ($request->filled(['tanggal_mulai', 'tanggal_selesai'])) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        $barangKeluar = $query->get();

        if ($request->has('cetak')) {
            $pdf = PDF::loadView('laporan.keluar', ['data' => $barangKeluar])
                      ->setPaper('a4', 'portrait');
            return $pdf->download('laporan-barang-keluar.pdf');
        }

        return view('laporan.barang_keluar', compact('barangKeluar'));
    }

    // 🔹 Laporan Persediaan (FIFO)
    public function persediaan(Request $request)
    {
        // Ambil semua barang yang memiliki transaksi masuk atau keluar
        $barangIdsFromMasuk = \App\Models\BarangMasuk::distinct()->pluck('barang_id');
        $barangIdsFromKeluar = \App\Models\DetailBarangKeluar::distinct()->pluck('barang_id');
        
        // Gabungkan kedua collection
        $allBarangIds = $barangIdsFromMasuk->merge($barangIdsFromKeluar)->unique();
        
        $query = Barang::whereIn('kode_barang', $allBarangIds)
                      ->with(['supplier', 'barangMasuks', 'detailBarangKeluars.barangKeluar']);

        // Filter berdasarkan supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $barangs = $query->get();

        // Filter berdasarkan tanggal untuk transaksi
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        // Ambil data suppliers untuk dropdown filter
        $suppliers = \App\Models\Supplier::all();

        if ($request->has('cetak')) {
            $pdf = PDF::loadView('laporan.persediaan', compact('barangs', 'tanggalMulai', 'tanggalSelesai'))
                      ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-persediaan.pdf');
        }

        return view('laporan.persediaan_view', compact('barangs', 'suppliers', 'tanggalMulai', 'tanggalSelesai'));
    }

    // 🔹 Laporan Stok Akhir (FIFO)
    public function stokAkhir()
    {
        $stokAkhir = Barang::with('supplier')->get();

        $pdf = PDF::loadView('laporan.persediaan', ['barangs' => $stokAkhir])
                  ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-stok-akhir.pdf');
    }
}
