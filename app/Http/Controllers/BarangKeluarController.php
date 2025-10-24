<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DetailBarangKeluar;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluars = BarangKeluar::with(['pelanggan', 'detailBarangKeluars.barang', 'user'])->latest()->get();
        
        // Data untuk modal tambah - hanya barang yang memiliki stok
        $barangs = Barang::with('supplier')
                    ->whereRaw('(SELECT COALESCE(SUM(sisa), 0) FROM barang_masuks WHERE barang_id = barangs.kode_barang AND sisa > 0) > 0')
                    ->get()
                    ->map(function($barang) {
                        $barang->stok_fifo = $barang->barangMasuks()->where('sisa', '>', 0)->sum('sisa');
                        return $barang;
                    });
        
        $pelanggans = Pelanggan::all();
        
        return view('barang_keluars.index', compact('barangKeluars', 'barangs', 'pelanggans'));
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
            'jumlah_keluar' => 'required|numeric|min:1|integer',
            'tanggal_keluar' => 'required|date|date_equals:today',
            'pelanggan_id' => 'required|exists:pelanggans,kode_pelanggan',
            'keterangan' => 'nullable|string|max:255'
        ], [
            'barang_id.required' => 'Barang wajib dipilih',
            'barang_id.exists' => 'Barang yang dipilih tidak valid',
            'jumlah_keluar.required' => 'Jumlah keluar wajib diisi',
            'jumlah_keluar.numeric' => 'Jumlah keluar harus berupa angka',
            'jumlah_keluar.min' => 'Jumlah keluar minimal 1 unit',
            'jumlah_keluar.integer' => 'Jumlah keluar harus berupa bilangan bulat',
            'tanggal_keluar.required' => 'Tanggal keluar wajib diisi',
            'tanggal_keluar.date' => 'Format tanggal tidak valid',
            'tanggal_keluar.date_equals' => 'Tanggal keluar harus sama dengan hari ini',
            'pelanggan_id.required' => 'Pelanggan wajib dipilih',
            'pelanggan_id.exists' => 'Pelanggan yang dipilih tidak valid'
        ]);

        // Additional validation for positive numbers
        if ($request->jumlah_keluar <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jumlah keluar harus lebih dari 0 (nol)');
        }

        // Additional validation to ensure date is today
        $today = date('Y-m-d');
        if ($request->tanggal_keluar !== $today) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tanggal keluar harus sama dengan hari ini (' . date('d/m/Y') . ')');
        }

        // Validate stock availability using FIFO logic
        $barang = Barang::findOrFail($request->barang_id);
        $stokTersedia = $barang->barangMasuks()->where('sisa', '>', 0)->sum('sisa');
        
        if ($request->jumlah_keluar > $stokTersedia) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Stok tidak mencukupi. Stok tersedia: " . number_format($stokTersedia) . ", diminta: " . number_format($request->jumlah_keluar));
        }

        try {
            DB::beginTransaction();

            // Create barang keluar record - kode akan auto-generate  
            $barangKeluar = BarangKeluar::create([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan' => $request->keterangan,
                'user_id' => Auth::id()  // Auto set user yang mengeluarkan barang
            ]);

            // Process FIFO allocation with detail records
            $this->processItemWithFIFO($barangKeluar, $request->barang_id, $request->jumlah_keluar, $request->keterangan);

            // Update stok barang langsung
            $barang = Barang::findOrFail($request->barang_id);
            $barang->decrement('stok', $request->jumlah_keluar);

            DB::commit();

            return redirect()->route('barang-keluar.index')
                ->with('success', "Transaksi barang keluar {$barangKeluar->kode_barang_keluar} berhasil disimpan.");

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $barangKeluar = BarangKeluar::with('detailBarangKeluars')->findOrFail($id);
            
            // Restore stock by reversing FIFO logic
            foreach ($barangKeluar->detailBarangKeluars as $detail) {
                // Restore the sisa in original barang_masuk record
                $barangMasukRecord = BarangMasuk::where('barang_id', $detail->barang_id)
                    ->where('tanggal_masuk', '<=', $barangKeluar->tanggal_keluar)
                    ->orderBy('tanggal_masuk', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->first();
                
                if ($barangMasukRecord) {
                    $barangMasukRecord->increment('sisa', $detail->jumlah);
                }
                
                // Update stok barang langsung
                $barang = Barang::findOrFail($detail->barang_id);
                $barang->increment('stok', $detail->jumlah);
                
                // Delete detail record
                $detail->delete();
            }
            
            // Delete main record
            $barangKeluar->delete();
            
            DB::commit();
            
            return redirect()->route('barang-keluar.index')
                ->with('success', 'Data barang keluar berhasil dihapus dan stok dikembalikan.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->route('barang-keluar.index')
                ->with('error', 'Gagal menghapus data barang keluar: ' . $e->getMessage());
        }
    }

    /**
     * Process FIFO allocation - reduce sisa in barang_masuk and create detail records
     */
    private function processItemWithFIFO($barangKeluar, $barangId, $jumlahKeluar, $keterangan = null)
    {
        $barangMasuks = BarangMasuk::where('barang_id', $barangId)
                                  ->where('sisa', '>', 0)
                                  ->orderBy('tanggal_masuk', 'asc')
                                  ->orderBy('created_at', 'asc')
                                  ->get();

        $sisaKebutuhan = $jumlahKeluar;

        foreach ($barangMasuks as $barangMasuk) {
            if ($sisaKebutuhan <= 0) break;

            $jumlahDiambil = min($sisaKebutuhan, $barangMasuk->sisa);

            // Create detail record
            DetailBarangKeluar::create([
                'barang_keluar_id' => $barangKeluar->kode_barang_keluar,
                'barang_id' => $barangId,
                'jumlah' => $jumlahDiambil,
                'keterangan' => $keterangan ?? "FIFO dari batch {$barangMasuk->kode_barang_masuk} (tanggal: {$barangMasuk->tanggal_masuk})"
            ]);

            // Update sisa in barang_masuk
            $barangMasuk->decrement('sisa', $jumlahDiambil);

            $sisaKebutuhan -= $jumlahDiambil;
        }

        if ($sisaKebutuhan > 0) {
            throw new \Exception("Stok tidak mencukupi untuk barang {$barangId}. Kurang {$sisaKebutuhan} unit.");
        }
    }

    /**
     * Store batch items for barang keluar
     */
    private function storeBatch(Request $request)
    {
        // Validasi batch items
        $request->validate([
            'batch_items' => 'required|array|min:1',
            'batch_items.*.barang_id' => 'required|exists:barangs,kode_barang',
            'batch_items.*.jumlah_keluar' => 'required|integer|min:1',
            'batch_items.*.keterangan_item' => 'nullable|string|max:255',
            'pelanggan_id' => 'required|exists:pelanggans,kode_pelanggan',
            'tanggal_keluar' => 'required|date|before_or_equal:today',
            'keterangan_transaksi' => 'nullable|string|max:500'
        ], [
            'batch_items.required' => 'Minimal 1 item barang harus ditambahkan',
            'batch_items.*.barang_id.required' => 'Barang pada item ke-:position harus dipilih',
            'batch_items.*.barang_id.exists' => 'Barang pada item ke-:position tidak valid',
            'batch_items.*.jumlah_keluar.required' => 'Jumlah keluar pada item ke-:position harus diisi',
            'batch_items.*.jumlah_keluar.integer' => 'Jumlah keluar pada item ke-:position harus berupa angka',
            'batch_items.*.jumlah_keluar.min' => 'Jumlah keluar pada item ke-:position minimal 1',
            'pelanggan_id.required' => 'Pelanggan wajib dipilih',
            'pelanggan_id.exists' => 'Pelanggan yang dipilih tidak valid',
            'tanggal_keluar.required' => 'Tanggal keluar wajib diisi',
            'tanggal_keluar.date' => 'Format tanggal tidak valid',
            'tanggal_keluar.before_or_equal' => 'Tanggal keluar tidak boleh melebihi hari ini'
        ]);

        // Validasi stok untuk setiap item
        foreach ($request->batch_items as $index => $item) {
            $barang = Barang::findOrFail($item['barang_id']);
            $stokTersedia = $barang->barangMasuks()->where('sisa', '>', 0)->sum('sisa');
            
            if ($item['jumlah_keluar'] > $stokTersedia) {
                return response()->json([
                    'success' => false,
                    'message' => "Item #" . ($index + 1) . " ({$barang->nama_barang}): Stok tidak mencukupi. Tersedia: " . number_format($stokTersedia) . ", diminta: " . number_format($item['jumlah_keluar'])
                ], 422);
            }
        }

        try {
            DB::beginTransaction();

            // Create barang keluar record - kode akan auto-generate  
            $barangKeluar = BarangKeluar::create([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan' => $request->keterangan_transaksi,
                'user_id' => Auth::id()
            ]);

            // Process setiap item dengan FIFO allocation
            foreach ($request->batch_items as $item) {
                $this->processItemWithFIFO(
                    $barangKeluar, 
                    $item['barang_id'], 
                    $item['jumlah_keluar'], 
                    $item['keterangan_item']
                );

                // Update stok barang langsung
                $barang = Barang::findOrFail($item['barang_id']);
                $barang->decrement('stok', $item['jumlah_keluar']);
            }

            DB::commit();

            // Return JSON response untuk AJAX
            return response()->json([
                'success' => true,
                'message' => "Transaksi batch barang keluar {$barangKeluar->kode_barang_keluar} berhasil disimpan dengan " . count($request->batch_items) . " item.",
                'kode_transaksi' => $barangKeluar->kode_barang_keluar,
                'jumlah_items' => count($request->batch_items)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi batch: ' . $e->getMessage()
            ], 500);
        }
    }
}
