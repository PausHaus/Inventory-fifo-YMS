<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('detail.barang')
            ->where('pegawai_id', Auth::user()->pegawai->id)
            ->orderByDesc('tanggal')
            ->get();

        $barang = Barang::all();

        return view('peminjaman.index', compact('peminjaman', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'peminjam' => 'required|string',
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barang,id',
            'jumlah.*' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::create([
                'pegawai_id' => Auth::user()->pegawai->id,
                'tanggal' => $request->tanggal,
                'peminjam' => $request->peminjam,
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
}
