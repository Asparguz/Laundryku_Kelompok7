<?php

namespace App\Models;

use App\Models\Role;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\AntarJemput;
use App\Models\Tagihan;
use App\Models\Antrean;
use App\Models\RiwayatStatus;
use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'aktif',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function pelanggan(): HasOne
    {
        return $this->hasOne(Pelanggan::class, 'user_id');
    }

    public function pesananDibuat(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'dibuat_oleh');
    }

    public function antarJemputDibuat(): HasMany
    {
        return $this->hasMany(AntarJemput::class, 'dibuat_oleh');
    }

    public function antarJemputDiproses(): HasMany
    {
        return $this->hasMany(AntarJemput::class, 'diproses_oleh');
    }

    public function tagihanDibuat(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'dibuat_oleh');
    }

    public function tagihanDikonfirmasi(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'dikonfirmasi_oleh');
    }

    public function antreanDibuat(): HasMany
    {
        return $this->hasMany(Antrean::class, 'dibuat_oleh');
    }

    public function antreanDiproses(): HasMany
    {
        return $this->hasMany(Antrean::class, 'diproses_oleh');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'user_id');
    }

    public function pembayaranDibuat(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'dibuat_oleh');
    }

    public function pembayaranDikonfirmasi(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'dikonfirmasi_oleh');
    }

    public function isAdmin(): bool
    {
        return $this->role?->nama_role === 'admin';
    }

    public function isPelanggan(): bool
    {
        return $this->role?->nama_role === 'pelanggan';
    }
}
