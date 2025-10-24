<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuks';
    protected $primaryKey = 'kode_barang_masuk';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'kode_barang_masuk',
        'barang_id',
        'supplier_id',
        'tanggal_masuk',
        'jumlah_masuk',
        'sisa',
        'keterangan'
    ];

    /**
     * Boot method untuk auto-generate kode barang masuk
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barangMasuk) {
            if (empty($barangMasuk->kode_barang_masuk)) {
                $barangMasuk->kode_barang_masuk = self::generateNextKode();
            }
        });
    }

    /**
     * Generate kode barang masuk dengan format IN{DDMMYYYY}-{sequence}
     */
    public static function generateNextKode()
    {
        $today = date('dmY'); // Format DDMMYYYY
        $prefix = "IN{$today}-";
        
        // Cari kode terakhir untuk hari ini
        $lastRecord = self::where('kode_barang_masuk', 'LIKE', $prefix . '%')
                         ->orderBy('kode_barang_masuk', 'DESC')
                         ->first();

        if ($lastRecord) {
            // Extract nomor urut dari kode terakhir
            $lastNumber = (int) substr($lastRecord->kode_barang_masuk, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . $nextNumber;
    }

    // 🔗 Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'kode_barang');
    }

    // 🔗 Relasi ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id_supplier');
    }

    // 🔄 FIFO Methods
    
    /**
     * Update sisa stok setelah pengeluaran barang
     */
    public function updateSisa($jumlahKeluar)
    {
        if ($this->sisa >= $jumlahKeluar) {
            $this->sisa -= $jumlahKeluar;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Cek apakah batch masih memiliki stok
     */
    public function hasStock()
    {
        return $this->sisa > 0;
    }

    /**
     * Get batch number (menggunakan kode_barang_masuk sebagai batch identifier)
     */
    public function getBatchNumberAttribute()
    {
        return $this->kode_barang_masuk;
    }

    /**
     * Get batch yang available untuk FIFO (berdasarkan tanggal masuk)
     */
    public static function getAvailableBatchesFifo($barangId)
    {
        return self::where('barang_id', $barangId)
                   ->where('sisa', '>', 0)
                   ->orderBy('tanggal_masuk', 'ASC')
                   ->orderBy('kode_barang_masuk', 'ASC')
                   ->get();
    }
}
