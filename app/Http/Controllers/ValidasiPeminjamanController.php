<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ValidasiPeminjamanController extends Controller
{
    public function index()
    {
        $pengajuan = Peminjaman::with('detail.barang', 'pegawai')
            // ->where('status', 'pending')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('peminjaman.validasi', compact('pengajuan'));
    }

    public function acc($id)
    {
        $peminjaman = Peminjaman::with('detail')->findOrFail($id);

        DB::beginTransaction();

        try {
            foreach ($peminjaman->detail as $detail) {
                $sisa = $detail->jumlah;

                $batch = BarangMasuk::where('barang_id', $detail->barang_id)
                    ->where('jumlah', '>', 0)
                    ->orderByDesc('tanggal_masuk')
                    ->get();

                foreach ($batch as $b) {
                    if ($sisa <= 0) break;

                    $ambil = min($sisa, $b->jumlah);
                    $b->jumlah -= $ambil;
                    $b->save();

                    $sisa -= $ambil;
                }

                // Update stok barang utama
                Barang::where('id', $detail->barang_id)
                    ->decrement('stok', $detail->jumlah);
            }

            $peminjaman->update([
                'status' => 'acc',
                'acc_at' => Carbon::now(),
                'acc_by' => Auth::id()
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Peminjaman disetujui dan stok dikurangi (LIFO).');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal meng-ACC peminjaman.');
        }
    }

    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'ditolak',
            'acc_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Peminjaman ditolak.');
    }
}
