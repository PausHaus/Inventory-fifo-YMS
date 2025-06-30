<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengembalianDetail extends Model
{
    protected $table = 'pengembalian_detail';
    protected $fillable = ['pengembalian_id', 'barang_id', 'jumlah'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class);
    }
}
