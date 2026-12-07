<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $fillable = [
        'pesanan_id',
        'dibuat_oleh',
        'dikonfirmasi_oleh',
        'kode_tagihan',
        'subtotal_layanan',
        'biaya_jemput',
        'biaya_antar',
        'total_tagihan',
        'status',
        'tanggal_tagihan',
        'tanggal_konfirmasi',
        'catatan',
    ];

    protected $casts = [
        'subtotal_layanan' => 'decimal:2',
        'biaya_jemput' => 'decimal:2',
        'biaya_antar' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
        'tanggal_tagihan' => 'datetime',
        'tanggal_konfirmasi' => 'datetime',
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

    public function pengonfirmasi()
    {
        return $this->belongsTo(
            User::class,
            'dikonfirmasi_oleh'
        );
    }

    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'tagihan_id'
        );
    }
}
