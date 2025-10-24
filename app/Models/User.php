<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek apakah user adalah manajer
    public function isManajer()
    {
        return $this->role === 'manajer';
    }

    // Cek apakah user adalah sales
    public function isSales()
    {
        return $this->role === 'sales';
    }

    // Cek apakah user memiliki akses admin (hanya admin)
    public function hasAdminAccess()
    {
        return $this->isAdmin();
    }

    // Cek apakah user memiliki akses manager (admin atau manajer)
    public function hasManagerAccess()
    {
        return $this->isAdmin() || $this->isManajer();
    }

    // Cek apakah user memiliki akses sales (admin, manajer, atau sales)
    public function hasSalesAccess()
    {
        return $this->isAdmin() || $this->isManajer() || $this->isSales();
    }

    // 🔗 Relasi ke Pelanggan (User sebagai sales)
    public function pelanggans()
    {
        return $this->hasMany(Pelanggan::class);
    }

    // 🔗 Relasi ke BarangKeluar (User yang mengeluarkan barang)
    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    // Helper method untuk mendapatkan format nama dengan role
    public function getNameWithRole()
    {
        return $this->name . ' (' . ucfirst($this->role) . ')';
    }
}
