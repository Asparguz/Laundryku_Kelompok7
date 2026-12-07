<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntarJemput extends Model
{
    protected $table = 'antar_jemput';

    protected $fillable = [
        'pelanggan_id',
        'pesanan_id',
        'dibuat_oleh',
        'diproses_oleh',
        'jenis',
        'alamat',
        'no_hp',
        'jadwal',
        'biaya',
        'status',
        'catatan',
        'waktu_konfirmasi',
        'waktu_selesai',
    ];

    protected $casts = [
        'jadwal' => 'datetime',
        'biaya' => 'decimal:2',
        'waktu_konfirmasi' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id'
        );
    }

    public function pesanan()
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanan_id'
        );
    }

    public function pembuat()
    {
        return $this->belongsTo(
            User::class,
            'dibuat_oleh'
        );
    }

    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'diproses_oleh'
        );
    }
}
