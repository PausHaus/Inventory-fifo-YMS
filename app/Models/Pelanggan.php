<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';
    protected $primaryKey = 'kode_pelanggan'; // Ubah dari id_pelanggan ke kode_pelanggan
    public $incrementing = false; // Tidak auto increment
    protected $keyType = 'string'; // Tipe primary key string
    
    protected $fillable = [
        // kode_pelanggan dihapus dari fillable - tidak bisa diisi manual
        'nama_pelanggan',
        'nama_perusahaan',
        'alamat',
        'telepon',
        'email',
        'user_id',      // Relasi ke user (sales)
        'nama_sales'    // Nama sales dari user
    ];

    /**
     * Auto-generate kode_pelanggan saat creating model baru
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode_pelanggan)) {
                $model->kode_pelanggan = static::generateNextKode();
            }
        });
    }

    /**
     * Generate kode_pelanggan berikutnya dengan format CUST001, CUST002, dst
     */
    public static function generateNextKode()
    {
        $lastPelanggan = static::orderBy('kode_pelanggan', 'desc')->first();
        
        if (!$lastPelanggan) {
            return 'CUST001';
        }
        
        // Extract nomor dari kode_pelanggan terakhir (CUST001 -> 001)
        $lastNumber = (int) substr($lastPelanggan->kode_pelanggan, 4);
        $nextNumber = $lastNumber + 1;
        
        // Format dengan leading zeros (CUST001, CUST002, dst)
        return 'CUST' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Validasi format kode_pelanggan (CUST001, CUST002, dst)
     */
    public static function validateKodeFormat($kode)
    {
        return preg_match('/^CUST[0-9]{3}$/', $kode);
    }

    // 🔗 Relasi ke BarangKeluar
    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class, 'pelanggan_id', 'kode_pelanggan');
    }

    // 🔗 Relasi ke User (Sales)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
