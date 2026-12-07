<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'kategori_layanan_id',
        'nama',
        'deskripsi',
        'tarif',
        'satuan',
        'estimasi_jam',
        'aktif',
    ];

    protected $casts = [
        'tarif' => 'decimal:2',
        'estimasi_jam' => 'integer',
        'aktif' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(
            KategoriLayanan::class,
            'kategori_layanan_id'
        );
    }

    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'layanan_id'
        );
    }
}
