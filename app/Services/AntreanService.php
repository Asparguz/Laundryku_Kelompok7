<?php

namespace App\Services;

use App\Models\Antrean;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class AntreanService
{
    public static function buat(
        Pesanan $pesanan,
        int $userId
    ): Antrean {
        return DB::transaction(function () use (
            $pesanan,
            $userId
        ) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            abort_unless(
                $pesanan->tagihan?->status === 'disetujui',
                409,
                'Tagihan belum disetujui.'
            );

            $antreanLama = Antrean::where(
                'pesanan_id',
                $pesanan->id
            )->first();

            if ($antreanLama) {
                return $antreanLama;
            }

            abort_unless(
                $pesanan->status === 'menunggu_persetujuan',
                409,
                'Status pesanan tidak sesuai.'
            );

            $waktu = now();

            $tanggal = $waktu->toDateString();

            // Penguncian antrean harian PostgreSQL
            DB::select(
                'SELECT pg_advisory_xact_lock(CAST(? AS bigint))',
                [(int) $waktu->format('Ymd')]
            );

            $urutan = (int) Antrean::where(
                'tanggal_antrean',
                $tanggal
            )->max('urutan') + 1;

            $nomorAntrean = sprintf(
                'A-%s-%03d',
                $waktu->format('Ymd'),
                $urutan
            );

            return Antrean::create([
                'pesanan_id' => $pesanan->id,
                'dibuat_oleh' => $userId,
                'nomor_antrean' => $nomorAntrean,
                'urutan' => $urutan,
                'tanggal_antrean' => $tanggal,
                'status' => 'menunggu',
                'waktu_masuk' => $waktu,
            ]);
        });
    }
}
