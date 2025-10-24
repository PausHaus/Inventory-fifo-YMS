<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';
    protected $primaryKey = 'kode_barang'; // Ubah dari id_barang ke kode_barang
    public $incrementing = false; // Tidak auto increment
    protected $keyType = 'string'; // Tipe primary key string
    protected $fillable = [
        // kode_barang dihapus dari fillable - tidak bisa diisi manual
        'supplier_id',
        'nama_barang',
        'satuan',
        'stok'
    ];

    /**
     * Auto-generate kode_barang saat creating model baru
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode_barang)) {
                $model->kode_barang = static::generateNextId();
            }
        });
    }

    /**
     * Generate kode_barang berikutnya dengan format KB001, KB002, dst
     */
    public static function generateNextId()
    {
        $lastBarang = static::orderBy('kode_barang', 'desc')->first();
        
        if (!$lastBarang) {
            return 'KB001';
        }
        
        // Extract nomor dari kode_barang terakhir (KB001 -> 001)
        $lastNumber = (int) substr($lastBarang->kode_barang, 2);
        $nextNumber = $lastNumber + 1;
        
        // Format dengan leading zeros (KB001, KB002, dst)
        return 'KB' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Validasi format kode_barang (KB001, KB002, dst)
     */
    public static function validateIdFormat($id)
    {
        return preg_match('/^KB[0-9]{3}$/', $id);
    }

    /**
     * Get next available kode_barang number
     */
    public static function getNextIdNumber()
    {
        $lastBarang = static::orderBy('kode_barang', 'desc')->first();
        
        if (!$lastBarang) {
            return 1;
        }
        
        return (int) substr($lastBarang->kode_barang, 2) + 1;
    }

    // 🔗 Relasi ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id_supplier');
    }

    // 🔗 Barang bisa muncul di banyak BarangMasuk
    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class, 'barang_id', 'kode_barang');
    }

    // 🔗 Barang bisa muncul di banyak DetailBarangKeluar
    public function detailBarangKeluars()
    {
        return $this->hasMany(DetailBarangKeluar::class, 'barang_id', 'kode_barang');
    }

    /**
     * Menghitung stok total berdasarkan FIFO (dari semua batch yang tersisa)
     */
    public function getStokFifoAttribute()
    {
        return $this->barangMasuks()->where('sisa', '>', 0)->sum('sisa');
    }

    /**
     * Mendapatkan batch-batch yang tersedia untuk FIFO (diurutkan berdasarkan tanggal masuk)
     */
    public function getBatchesFifo()
    {
        return $this->barangMasuks()
                    ->where('sisa', '>', 0)
                    ->orderBy('tanggal_masuk', 'asc')
                    ->orderBy('kode_barang_masuk', 'asc')
                    ->get();
    }

    /**
     * Mengecek apakah stok mencukupi untuk transaksi keluar (berdasarkan FIFO)
     */
    public function canFulfillOrder($jumlah_diminta)
    {
        return $this->getStokFifoAttribute() >= $jumlah_diminta;
    }

    /**
     * Update stok utama setelah transaksi (untuk sinkronisasi)
     */
    public function updateStokFromFifo()
    {
        $this->stok = $this->getStokFifoAttribute();
        $this->save();
    }
}
