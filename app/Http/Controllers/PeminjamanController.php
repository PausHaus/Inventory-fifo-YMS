<?php

namespace App\Http\Controllers;

use App\Exports\PeminjamanExport;
use App\Models\Barang;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('detail.barang')->where('pegawai_id', Auth::user()->pegawai->id)->latest()->get();
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.index', compact('peminjaman', 'barangs'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::create([
                'pegawai_id' => Auth::user()->pegawai->id,
                'tanggal' => $request->tanggal,
                'peminjam' => auth::user()->pegawai->nama,
                'status' => 'pending'
            ]);

            foreach ($request->barang_id as $key => $barang_id) {
                $jumlah = $request->jumlah[$key];

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'barang_id' => $barang_id,
                    'jumlah' => $jumlah
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dikirim!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal mengajukan peminjaman.');
        }
    }

    // Tambahkan method show jika ingin melihat detail peminjaman
    public function show($id)
    {
        $peminjaman = Peminjaman::with('detail.barang')->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function exportExcel()
    {
        return Excel::download(new PeminjamanExport, 'data_peminjaman.xlsx');
    }

    public function exportPdf()
    {
        $data = Peminjaman::with('pegawai', 'detail.barang')->get();
        $pdf = FacadePdf::loadView('peminjaman.pdf', compact('data'));
        return $pdf->download('data_peminjaman.pdf');
    }
}
