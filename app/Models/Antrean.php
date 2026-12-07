<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrean extends Model
{
    protected $table = 'antrean';

    protected $fillable = [
        'pesanan_id',
        'dibuat_oleh',
        'diproses_oleh',
        'nomor_antrean',
        'urutan',
        'tanggal_antrean',
        'status',
        'waktu_masuk',
        'waktu_mulai',
        'waktu_selesai',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'tanggal_antrean' => 'date',
        'waktu_masuk' => 'datetime',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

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
