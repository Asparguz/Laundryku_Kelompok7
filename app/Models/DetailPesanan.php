<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $fillable = [
        'pesanan_id',
        'layanan_id',
        'nama_layanan',
        'tarif',
        'satuan',
        'jumlah',
        'subtotal',
        'catatan',
    ];

    protected $casts = [
        'tarif' => 'decimal:2',
        'jumlah' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pesanan()
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanan_id'
        );
    }

    public function layanan()
    {
        return $this->belongsTo(
            Layanan::class,
            'layanan_id'
        );
    }
}
