<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $totalSupplier = Supplier::count();
        
        // Data bulan ini
        $bulanIni = Carbon::now()->startOfMonth();
        $barangMasukBulanIni = BarangMasuk::where('tanggal_masuk', '>=', $bulanIni)->sum('jumlah_masuk');
        
        // Total barang keluar bulan ini
        $barangKeluarBulanIni = DetailBarangKeluar::whereHas('barangKeluar', function($query) use ($bulanIni) {
            $query->where('tanggal_keluar', '>=', $bulanIni);
        })->sum('jumlah');
        
        // Barang dengan stok rendah (kurang dari 10)
        $barangStokRendah = Barang::where('stok', '<', 10)->count();
        
        // Transaksi terbaru (5 terakhir)
        $barangMasukTerbaru = BarangMasuk::with(['barang', 'barang.supplier'])
            ->orderBy('tanggal_masuk', 'desc')
            ->limit(5)
            ->get();
        
        // Barang keluar terbaru (5 terakhir)
        $barangKeluarTerbaru = DetailBarangKeluar::with(['barangKeluar.pelanggan', 'barang'])
            ->whereHas('barangKeluar')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($detail) {
                return (object)[
                    'tanggal_keluar' => $detail->barangKeluar->tanggal_keluar,
                    'nama_barang' => $detail->barang->nama_barang,
                    'nama_pelanggan' => $detail->barangKeluar->pelanggan->nama_pelanggan ?? 'N/A',
                    'jumlah_keluar' => $detail->jumlah
                ];
            });
        
        // Top 5 barang berdasarkan stok
        $topBarangByStok = Barang::with('supplier')
            ->orderBy('stok', 'desc')
            ->limit(5)
            ->get();
        
        // Data untuk chart - Barang masuk vs keluar per hari (7 hari terakhir)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);
            $tanggalStr = $tanggal->format('Y-m-d');
            
            $masuk = BarangMasuk::whereDate('tanggal_masuk', $tanggalStr)->sum('jumlah_masuk');
            $keluar = DetailBarangKeluar::whereHas('barangKeluar', function($query) use ($tanggalStr) {
                $query->whereDate('tanggal_keluar', $tanggalStr);
            })->sum('jumlah');
            
            $chartData[] = [
                'tanggal' => $tanggal->format('d M'),
                'masuk' => $masuk ?: 0,
                'keluar' => $keluar ?: 0
            ];
        }
        
        return view('dashboard', compact(
            'totalBarang',
            'totalStok',
            'totalSupplier',
            'barangMasukBulanIni',
            'barangKeluarBulanIni',
            'barangStokRendah',
            'barangMasukTerbaru',
            'barangKeluarTerbaru',
            'topBarangByStok',
            'chartData'
        ));
    }
}
