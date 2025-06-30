<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PeminjamanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Peminjaman::with('pegawai')->get()->map(function ($p) {
            return [
                'tanggal' => $p->tanggal,
                'peminjam' => $p->pegawai->nama ?? '-',
                'status' => $p->status,
                'jumlah_barang' => $p->detail->count()
            ];
        });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Peminjam', 'Status', 'Jumlah Barang'];
    }
}
