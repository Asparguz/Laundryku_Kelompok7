<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\RiwayatStatus;
use Illuminate\Support\Facades\DB;

class StatusPesananService
{
    public static function ubah(
        Pesanan $pesanan,
        string $statusBaru,
        int $userId,
        ?string $catatan = null
    ): void {

        DB::transaction(function () use (
            $pesanan,
            $statusBaru,
            $userId,
            $catatan
        ) {

            // Mengambil data pesanan
            $dataPesanan = Pesanan::where(
                'id',
                $pesanan->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Menyimpan status sebelumnya
            $statusSebelumnya = $dataPesanan->status;

            // Jika status sama, tidak perlu diperbarui
            if ($statusSebelumnya === $statusBaru) {
                return;
            }

            // Memperbarui status pesanan
            $dataPesanan->status = $statusBaru;
            $dataPesanan->save();

            // Mencatat riwayat perubahan status
            RiwayatStatus::create([
                'pesanan_id' => $dataPesanan->id,
                'user_id' => $userId,
                'status_sebelumnya' => $statusSebelumnya,
                'status_baru' => $statusBaru,
                'catatan' => $catatan,
                'waktu_perubahan' => now(),
            ]);

        });

        // Memperbarui data pesanan
        $pesanan->refresh();
    }
}
