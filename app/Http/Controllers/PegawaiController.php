<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('divisi')->get();
        $divisi = Divisi::all();
        return view('pegawai.index', compact('pegawai', 'divisi'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required',
            'jabatan' => 'nullable',
            'divisi_id' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6'
        ]);

        // Simpan ke tabel users
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'role' => 'pegawai',
            'username' => $request->username,
            'password' => bcrypt($request->password),
        ]);

        // Simpan ke tabel pegawai
        Pegawai::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'divisi_id' => $request->divisi_id,
            'user_id' => $user->id
        ]);

        return redirect()->back()->with('success', 'Pegawai & user berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $user = $pegawai->user;

        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:pegawai,nip,' . $pegawai->id,
            'jabatan' => 'nullable',
            'divisi_id' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'password' => 'nullable|min:6'
        ]);

        // Update user
        $user->name = $request->nama;
        $user->username = $request->username;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        // Update pegawai
        $pegawai->update([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'divisi_id' => $request->divisi_id
        ]);

        return redirect()->back()->with('success', 'Pegawai dan User berhasil diperbarui!');
    }

    public function destroy($id)
    {
       $pegawai = Pegawai::findOrFail($id);

        // Hapus user yang terhubung
        $pegawai->user->delete();

        // Hapus pegawai
        $pegawai->delete();

        return redirect()->back()->with('success', 'Pegawai dan akun user berhasil dihapus!');
    }
}
