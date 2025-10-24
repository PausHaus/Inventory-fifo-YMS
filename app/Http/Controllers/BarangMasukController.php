<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuks = BarangMasuk::with('barang')->latest()->get();
        $barangs = Barang::all();
        return view('barang_masuks.index', compact('barangMasuks', 'barangs'));
    }

    public function store(Request $request)
    {
        // Cek apakah ini batch input atau single input
        if ($request->has('batch_items') && is_array($request->batch_items)) {
            return $this->storeBatch($request);
        }

        // Single input validation
        $request->validate([
            'barang_id' => 'required|exists:barangs,kode_barang',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
            'jumlah_masuk' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'barang_id.required' => 'Barang wajib dipilih',
            'barang_id.exists' => 'Barang yang dipilih tidak valid',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi',
            'tanggal_masuk.date' => 'Format tanggal tidak valid',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini',
            'jumlah_masuk.required' => 'Jumlah masuk wajib diisi',
            'jumlah_masuk.integer' => 'Jumlah masuk harus berupa angka',
            'jumlah_masuk.min' => 'Jumlah masuk minimal 1',
            'keterangan.max' => 'Keterangan maksimal 255 karakter',
        ]);

        // Simpan data barang masuk
        $masuk = BarangMasuk::create([
            'barang_id' => $request->barang_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'jumlah_masuk' => $request->jumlah_masuk,
            'sisa' => $request->jumlah_masuk, // sisa = jumlah masuk saja
            'keterangan' => $request->keterangan,
        ]);

        // Update stok barang - tambahkan ke stok yang sudah ada
        $barang = Barang::where('kode_barang', $request->barang_id)->firstOrFail();
        $barang->stok = ($barang->stok ?? 0) + $request->jumlah_masuk;
        $barang->save();

        return redirect()->route('barang-masuk.index')
                        ->with('success', "Barang masuk berhasil disimpan dengan kode: {$masuk->kode_barang_masuk}");
    }

    private function storeBatch(Request $request)
    {
        // Validasi batch items
        $request->validate([
            'batch_items' => 'required|array|min:1',
            'batch_items.*.barang_id' => 'required|exists:barangs,kode_barang',
            'batch_items.*.tanggal_masuk' => 'required|date|before_or_equal:today',
            'batch_items.*.jumlah_masuk' => 'required|integer|min:1',
            'batch_items.*.keterangan' => 'nullable|string|max:255',
        ], [
            'batch_items.required' => 'Data barang masuk wajib diisi',
            'batch_items.array' => 'Format data tidak valid',
            'batch_items.min' => 'Minimal harus ada 1 barang',
            'batch_items.*.barang_id.required' => 'Kode barang wajib dipilih',
            'batch_items.*.barang_id.exists' => 'Kode barang tidak valid',
            'batch_items.*.tanggal_masuk.required' => 'Tanggal masuk wajib diisi',
            'batch_items.*.tanggal_masuk.date' => 'Format tanggal tidak valid',
            'batch_items.*.tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini',
            'batch_items.*.jumlah_masuk.required' => 'Jumlah masuk wajib diisi',
            'batch_items.*.jumlah_masuk.integer' => 'Jumlah masuk harus berupa angka',
            'batch_items.*.jumlah_masuk.min' => 'Jumlah masuk minimal 1',
            'batch_items.*.keterangan.max' => 'Keterangan maksimal 255 karakter',
        ]);

        $successCount = 0;
        $createdItems = [];
        $stokUpdates = [];

        try {
            // Gunakan database transaction untuk memastikan konsistensi data
            DB::transaction(function () use ($request, &$successCount, &$createdItems, &$stokUpdates) {
                
                foreach ($request->batch_items as $item) {
                    // Simpan data barang masuk
                    $masuk = BarangMasuk::create([
                        'barang_id' => $item['barang_id'],
                        'tanggal_masuk' => $item['tanggal_masuk'],
                        'jumlah_masuk' => $item['jumlah_masuk'],
                        'sisa' => $item['jumlah_masuk'], // sisa = jumlah masuk
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);

                    $createdItems[] = $masuk->kode_barang_masuk;

                    // Kumpulkan update stok untuk diproses sekaligus
                    $barangId = $item['barang_id'];
                    if (!isset($stokUpdates[$barangId])) {
                        $stokUpdates[$barangId] = 0;
                    }
                    $stokUpdates[$barangId] += $item['jumlah_masuk'];

                    $successCount++;
                }

                // Update stok barang secara batch
                foreach ($stokUpdates as $barangId => $totalMasuk) {
                    $barang = Barang::where('kode_barang', $barangId)->firstOrFail();
                    $barang->stok = ($barang->stok ?? 0) + $totalMasuk;
                    $barang->save();
                }
            });

            $message = "Berhasil menyimpan {$successCount} data barang masuk";
            if (count($createdItems) <= 3) {
                $message .= " dengan kode: " . implode(', ', $createdItems);
            }

            return redirect()->route('barang-masuk.index')
                            ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('barang-masuk.index')
                            ->with('error', 'Gagal menyimpan data barang masuk: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $barangMasuk = BarangMasuk::findOrFail($id);
            
            // Update stok barang (kurangi stok)
            $barang = $barangMasuk->barang;
            if ($barang) {
                $barang->stok = max(0, ($barang->stok ?? 0) - $barangMasuk->jumlah_masuk);
                $barang->save();
            }
            
            // Hapus data barang masuk
            $barangMasuk->delete();
            
            return redirect()->route('barang-masuk.index')->with('success', 'Data barang masuk berhasil dihapus dan stok disesuaikan.');
        } catch (\Exception $e) {
            return redirect()->route('barang-masuk.index')->with('error', 'Gagal menghapus data barang masuk: ' . $e->getMessage());
        }
    }
}
