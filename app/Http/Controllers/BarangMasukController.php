<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with('barang')->latest()->get();
        $barangs = Barang::all();
        return view('barang_masuk.index', compact('barangMasuk', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date'
        ]);

        BarangMasuk::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk
        ]);

        Barang::where('id', $request->barang_id)
            ->increment('stok', $request->jumlah);

        return redirect()->back()->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $masuk = BarangMasuk::findOrFail($id);

        // Kurangi stok barang utama
        Barang::where('id', $masuk->barang_id)
            ->decrement('stok', $masuk->jumlah);

        $masuk->delete();

        return redirect()->back()->with('success', 'Data barang masuk berhasil dihapus.');
    }
}
