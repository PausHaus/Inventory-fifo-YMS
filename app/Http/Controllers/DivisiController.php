<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index()
    {
        $divisi = Divisi::all();
        return view('divisi.index', compact('divisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255'
        ]);

        Divisi::create(['nama_divisi' => $request->nama_divisi]);

        return redirect()->back()->with('success', 'Divisi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255'
        ]);

        $divisi = Divisi::findOrFail($id);
        $divisi->update(['nama_divisi' => $request->nama_divisi]);

        return redirect()->back()->with('success', 'Divisi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $divisi = Divisi::findOrFail($id);
        $divisi->delete();

        return redirect()->back()->with('success', 'Divisi berhasil dihapus!');
    }
}
