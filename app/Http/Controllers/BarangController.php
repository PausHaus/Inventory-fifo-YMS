<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::with('supplier')->get();
        $suppliers = Supplier::all(); // Tambah suppliers untuk dropdown di modal
        return view('barangs.index', compact('barangs', 'suppliers'));
    }

    /**
     * Display a listing of the resource for view-only (sales).
     */
    public function viewOnly()
    {
        $barangs = Barang::with('supplier')->get();
        return view('barangs.view', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id_supplier', // Wajib pilih supplier
            'nama_barang' => 'required|string|max:100|min:3', // Wajib, min 3 karakter
            'satuan' => 'required|string|max:20|min:1', // Wajib diisi
            'stok' => 'required|integer|min:0', // Wajib, minimal 0
        ], [
            // Custom error messages
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier yang dipilih tidak valid.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.min' => 'Nama barang minimal 3 karakter.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.min' => 'Satuan tidak boleh kosong.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        Barang::create([
            // kode_barang akan auto-generate oleh model
            'supplier_id' => $request->supplier_id,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $suppliers = Supplier::all();
        return view('barangs.edit', compact('barang', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            // kode_barang tidak bisa diubah - dihapus dari validasi
            'supplier_id' => 'required|exists:suppliers,id_supplier', // Wajib pilih supplier
            'nama_barang' => 'required|string|max:100|min:3', // Wajib, min 3 karakter
            'satuan' => 'required|string|max:20|min:1', // Wajib diisi
            'stok' => 'required|integer|min:0', // Wajib, minimal 0
        ], [
            // Custom error messages
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier yang dipilih tidak valid.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.min' => 'Nama barang minimal 3 karakter.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.min' => 'Satuan tidak boleh kosong.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        // Update tanpa kode_barang (dikunci)
        $barang->update([
            'supplier_id' => $request->supplier_id,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            // ✅ KONDISI 1: Cek apakah stok barang = 0
            if ($barang->stok > 0) {
                return back()->with('error', 
                    'Barang tidak dapat dihapus karena stok masih tersedia: ' . $barang->stok . ' unit. ' .
                    'Pastikan stok sudah 0 sebelum menghapus barang.'
                );
            }
            
            // ✅ KONDISI 2: Cek apakah barang masih memiliki riwayat transaksi
            $hasTransactions = $this->checkBarangTransactions($barang);
            
            if ($hasTransactions['has_transactions']) {
                return back()->with('error', 
                    'Barang tidak dapat dihapus karena masih memiliki riwayat transaksi: ' . 
                    $hasTransactions['details'] . '. Data transaksi harus dipertahankan untuk audit.'
                );
            }
            
            // ✅ HARD DELETE: Barang benar-benar dihapus permanen
            $barang->delete();
            
            return back()->with('success', 
                'Barang berhasil dihapus permanen. Stok sudah 0 dan tidak ada riwayat transaksi.'
            );
            
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Check apakah barang masih memiliki transaksi
     */
    private function checkBarangTransactions($barang)
    {
        $transactions = [];
        
        // Cek BarangMasuk
        $barangMasukCount = $barang->barangMasuks()->count();
        if ($barangMasukCount > 0) {
            $transactions[] = "{$barangMasukCount} transaksi barang masuk";
        }
        
        // Cek DetailBarangKeluar
        $barangKeluarCount = $barang->detailBarangKeluars()->count();
        if ($barangKeluarCount > 0) {
            $transactions[] = "{$barangKeluarCount} transaksi barang keluar";
        }
        
        return [
            'has_transactions' => !empty($transactions),
            'details' => implode(', ', $transactions)
        ];
    }
}
