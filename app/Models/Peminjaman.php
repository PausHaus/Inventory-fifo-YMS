<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'pegawai_id', 'tanggal', 'peminjam', 'status', 'acc_at', 'acc_by'
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function accBy()
    {
        return $this->belongsTo(User::class, 'acc_by');
    }

    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
