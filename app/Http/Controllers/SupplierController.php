<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Tampilkan daftar supplier
     */
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Simpan data supplier baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:200',
            'telepon' => 'nullable|string|max:20',
        ]);

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    /**
     * Update data supplier
     */
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:200',
            'telepon' => 'nullable|string|max:20',
        ]);

        $supplier->update([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return back()->with('success', 'Supplier berhasil diperbarui.');
    }

    /**
     * Hapus supplier
     */
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->delete();
            return back()->with('success', 'Supplier berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Supplier tidak dapat dihapus karena sedang digunakan.');
        }
    }
}
