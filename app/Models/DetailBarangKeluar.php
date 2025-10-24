<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_barang_keluars';
    protected $primaryKey = 'id_detail';
    protected $fillable = [
        'barang_keluar_id',
        'barang_id',
        'jumlah',
        'keterangan'
    ];

    // 🔗 Relasi ke BarangKeluar
    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'barang_keluar_id', 'kode_barang_keluar');
    }

    // 🔗 Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'kode_barang');
    }

    /**
     * Get batch information from keterangan field
     * Keterangan format: "FIFO dari batch IN14102025-1 (tanggal: 2025-10-14)"
     */
    public function getBatchInfoAttribute()
    {
        if (preg_match('/FIFO dari batch ([A-Z0-9\-]+)/', $this->keterangan, $matches)) {
            return [
                'batch_code' => $matches[1],
                'is_fifo' => true
            ];
        }
        
        return [
            'batch_code' => null,
            'is_fifo' => false
        ];
    }

    /**
     * Scope untuk filter berdasarkan barang tertentu
     */
    public function scopeForBarang($query, $kode_barang)
    {
        return $query->where('barang_id', $kode_barang);
    }

    /**
     * Scope untuk filter berdasarkan transaksi keluar tertentu
     */
    public function scopeForTransaksi($query, $kode_barang_keluar)
    {
        return $query->where('barang_keluar_id', $kode_barang_keluar);
    }

    /**
     * Get total jumlah keluar untuk barang tertentu
     */
    public static function getTotalKeluarForBarang($kode_barang)
    {
        return static::where('barang_id', $kode_barang)->sum('jumlah');
    }

    /**
     * Get breakdown FIFO allocation untuk debugging
     */
    public function getFifoBreakdownAttribute()
    {
        return [
            'detail_id' => $this->id_detail,
            'transaksi' => $this->barang_keluar_id,
            'barang' => $this->barang_id,
            'jumlah' => $this->jumlah,
            'batch_info' => $this->batch_info,
            'keterangan' => $this->keterangan
        ];
    }
}
