<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'pelanggan_id',
        'dibuat_oleh',
        'tanggal_pesanan',
        'metode_penerimaan',
        'metode_pengembalian',
        'status',
        'estimasi_selesai',
        'tanggal_selesai',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pesanan' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id'
        );
    }

    public function pembuat()
    {
        return $this->belongsTo(
            User::class,
            'dibuat_oleh'
        );
    }

    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'pesanan_id'
        );
    }

    public function antarJemput()
    {
        return $this->hasMany(
            AntarJemput::class,
            'pesanan_id'
        );
    }

    public function penjemputan()
    {
        return $this->hasOne(
            AntarJemput::class,
            'pesanan_id'
        )->where('jenis', 'jemput');
    }

    public function pengantaran()
    {
        return $this->hasOne(
            AntarJemput::class,
            'pesanan_id'
        )->where('jenis', 'antar');
    }

    public function tagihan()
    {
        return $this->hasOne(
            Tagihan::class,
            'pesanan_id'
        );
    }

    public function antrean()
    {
        return $this->hasOne(
            Antrean::class,
            'pesanan_id'
        );
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'pesanan_id'
        )->orderBy('waktu_perubahan')
         ->orderBy('id');
    }
}
