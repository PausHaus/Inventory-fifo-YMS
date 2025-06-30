<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
     protected $table = 'pengembalians';
    protected $fillable = ['peminjaman_id', 'tanggal', 'keterangan'];

    public function detail()
    {
        return $this->hasMany(PengembalianDetail::class);
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
