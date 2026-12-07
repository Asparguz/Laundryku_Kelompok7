<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Antrean;
use App\Models\Pesanan;
use App\Services\StatusPesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntreanController extends Controller
{
    // Menampilkan daftar antrean
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Antrean::with([
            'pesanan.pelanggan.user',
            'pesanan.tagihan',
            'petugas',
        ]);

        if (!$user->isAdmin()) {

            abort_unless($user->pelanggan, 403);

            $query->whereHas(
                'pesanan',
                function ($q) use ($user) {
                    $q->where(
                        'pelanggan_id',
                        $user->pelanggan->id
                    );
                }
            );
        }

        // Pencarian nomor antrean
        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'nomor_antrean',
                    'ilike',
                    "%{$search}%"
                )->orWhereHas(
                    'pesanan',
                    function ($pesanan) use ($search) {
                        $pesanan->where(
                            'kode_pesanan',
                            'ilike',
                            "%{$search}%"
                        );
                    }
                );
            });
        }

        // Filter status antrean
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        // Filter tanggal antrean
        if ($request->filled('tanggal')) {

            $request->validate([
                'tanggal' => 'date_format:Y-m-d',
            ]);

            $query->where(
                'tanggal_antrean',
                $request->input('tanggal')
            );
        }

        $antrean = $query
            ->orderByRaw(
                "CASE
                    WHEN status = 'diproses' THEN 1
                    WHEN status = 'menunggu' THEN 2
                    WHEN status = 'selesai' THEN 3
                    ELSE 4
                END"
            )
            ->orderBy('tanggal_antrean')
            ->orderBy('urutan')
            ->paginate(10)
            ->withQueryString();

        return view(
            'antrean.index',
            compact('antrean')
        );
    }

    // Menampilkan detail antrean
    public function show(
        Request $request,
        Antrean $antrean
    ) {
        /** @var User $user */
        $user = $request->user();

        $antrean->load([
            'pesanan.pelanggan.user',
            'pesanan.detailPesanan',
            'pesanan.tagihan.pembayaran',
            'pesanan.riwayatStatus',
            'petugas',
        ]);

        if (!$user->isAdmin()) {

            abort_unless(
                $user->pelanggan &&
                (int) $antrean->pesanan->pelanggan_id ===
                (int) $user->pelanggan->id,
                403
            );
        }

        return view(
            'antrean.show',
            compact('antrean')
        );
    }

    // Memulai atau menyelesaikan pengerjaan
    public function updateStatus(
        Request $request,
        Antrean $antrean
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user->isAdmin(), 403);

        $data = $request->validate([
            'aksi' => 'required|in:mulai,selesai',
        ]);

        DB::transaction(function () use (
            $user,
            $antrean,
            $data
        ) {

            // Mengunci pesanan terlebih dahulu
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($antrean->pesanan_id);

            $antrean = Antrean::query()
                ->lockForUpdate()
                ->findOrFail($antrean->id);

            abort_unless(
                $pesanan->tagihan?->status === 'disetujui',
                409,
                'Tagihan belum disetujui.'
            );

            // MULAI PENGERJAAN
            if ($data['aksi'] === 'mulai') {

                abort_unless(
                    $antrean->status === 'menunggu' &&
                    $pesanan->status === 'dalam_antrean',
                    409,
                    'Antrean tidak dapat diproses.'
                );

                $antrean->update([
                    'status' => 'diproses',
                    'diproses_oleh' => $user->id,
                    'waktu_mulai' => now(),
                ]);

                StatusPesananService::ubah(
                    $pesanan,
                    'diproses',
                    $user->id,
                    'Pengerjaan laundry telah dimulai.'
                );

                return;
            }

            // SELESAIKAN PENGERJAAN
            abort_unless(
                $antrean->status === 'diproses' &&
                $pesanan->status === 'diproses',
                409,
                'Laundry belum dalam proses pengerjaan.'
            );

            $antrean->update([
                'status' => 'selesai',
                'diproses_oleh' => $user->id,
                'waktu_selesai' => now(),
            ]);

            StatusPesananService::ubah(
                $pesanan,
                'siap_diserahkan',
                $user->id,
                'Laundry selesai dikerjakan dan siap diserahkan.'
            );
        });

        return back()->with(
            'success',
            $data['aksi'] === 'mulai'
                ? 'Pengerjaan laundry berhasil dimulai.'
                : 'Laundry selesai dan siap diserahkan.'
        );
    }
}
