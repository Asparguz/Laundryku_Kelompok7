<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id',
        'dibuat_oleh',
        'dikonfirmasi_oleh',
        'kode_pembayaran',
        'metode_pembayaran',
        'nominal',
        'bukti_pembayaran',
        'status',
        'tanggal_pengajuan',
        'tanggal_pembayaran',
        'tanggal_konfirmasi',
        'catatan',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_pembayaran' => 'datetime',
        'tanggal_konfirmasi' => 'datetime',
    ];

    public function tagihan()
    {
        return $this->belongsTo(
            Tagihan::class,
            'tagihan_id'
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
}
