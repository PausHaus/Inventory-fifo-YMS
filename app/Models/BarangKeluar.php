<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluars';
    protected $primaryKey = 'kode_barang_keluar';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'kode_barang_keluar',
        'pelanggan_id',
        'tanggal_keluar',
        'keterangan',
        'user_id'           // Tracking siapa yang mengeluarkan barang
    ];

    protected $casts = [
        'tanggal_keluar' => 'date'
    ];

    /**
     * Auto-generate kode_barang_keluar saat creating model baru
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barangKeluar) {
            if (empty($barangKeluar->kode_barang_keluar)) {
                $barangKeluar->kode_barang_keluar = self::generateNextKode();
            }
        });
    }

    /**
     * Generate kode barang keluar dengan format OUT{DDMMYYYY}-{sequence}
     */
    public static function generateNextKode()
    {
        $today = date('dmY'); // Format DDMMYYYY
        $prefix = "OUT{$today}-";
        
        // Cari kode terakhir untuk hari ini
        $lastRecord = self::where('kode_barang_keluar', 'LIKE', $prefix . '%')
                         ->orderBy('kode_barang_keluar', 'DESC')
                         ->first();

        if ($lastRecord) {
            // Extract nomor urut dari kode terakhir
            $lastNumber = (int) substr($lastRecord->kode_barang_keluar, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . $nextNumber;
    }

    // 🔗 Relasi ke Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'kode_pelanggan');
    }

    // 🔗 Relasi ke User (Siapa yang mengeluarkan barang)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Relasi ke Detail Barang Keluar
    public function detailBarangKeluars()
    {
        return $this->hasMany(DetailBarangKeluar::class, 'barang_keluar_id', 'kode_barang_keluar');
    }
}
