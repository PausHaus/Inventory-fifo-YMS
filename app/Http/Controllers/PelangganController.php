<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::with('user')->get();
        
        // Untuk admin: ambil semua user dengan role sales untuk dropdown
        $salesUsers = [];
        if (Auth::user()->role === 'admin') {
            $salesUsers = User::where('role', 'sales')->get();
        }
        
        return view('pelanggans.index', compact('pelanggans', 'salesUsers'));
    }

    public function viewOnly()
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggans.view', compact('pelanggans'));
    }

    public function salesStore(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'nama_perusahaan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'telepon' => 'nullable|string|max:15',
        ]);

        $user = Auth::user();
        $kode = Pelanggan::generateNextKode();

        Pelanggan::create([
            'kode_pelanggan' => $kode,
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'user_id' => $user->id,          // Auto set user_id untuk sales
            'nama_sales' => $user->name      // Auto set nama sales
        ]);

        return redirect()->route('pelanggans.view')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function create()
    {
        return view('pelanggans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'nama_perusahaan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20|regex:/^[\+]?[0-9\-\(\)\s]+$/',
            'email' => 'nullable|email|max:100',
            'user_id' => 'nullable|exists:users,id', // Untuk admin pilih sales
        ]);

        $user = Auth::user();
        $user_id = null;
        $nama_sales = null;

        // Jika admin, bisa pilih sales atau kosong
        if ($user->role === 'admin') {
            if ($request->user_id) {
                $selectedUser = User::find($request->user_id);
                $user_id = $selectedUser->id;
                $nama_sales = $selectedUser->name;
            }
        } 
        // Jika sales, auto set ke dirinya sendiri
        elseif ($user->role === 'sales') {
            $user_id = $user->id;
            $nama_sales = $user->name;
        }

        Pelanggan::create([
            // kode_pelanggan akan auto-generate oleh model
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'user_id' => $user_id,
            'nama_sales' => $nama_sales,
        ]);
        
        return redirect()->route('pelanggans.index')->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        return view('pelanggans.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggans.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'nama_perusahaan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20|regex:/^[\+]?[0-9\-\(\)\s]+$/',
            'email' => 'nullable|email|max:100',
        ]);

        // Update tanpa kode_pelanggan (dikunci)
        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
        ]);
        return redirect()->route('pelanggans.index')->with('success', 'Data pelanggan berhasil diupdate.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
            return redirect()->route('pelanggans.index')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pelanggans.index')->with('error', 'Data pelanggan tidak dapat dihapus karena masih digunakan.');
        }
    }
}
