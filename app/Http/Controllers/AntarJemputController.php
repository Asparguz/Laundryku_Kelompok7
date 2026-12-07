<?php

namespace App\Http\Controllers;

use App\Models\AntarJemput;
use App\Models\Pesanan;
use App\Services\StatusPesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntarJemputController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $antarJemput = AntarJemput::with([
            'pelanggan.user',
            'pesanan',
            'petugas',
        ]);

        if (!$user->isAdmin()) {
            abort_unless($user->pelanggan, 403);

            $antarJemput->where(
                'pelanggan_id',
                $user->pelanggan->id
            );
        }

        if ($request->filled('jenis')) {
            $antarJemput->where(
                'jenis',
                $request->input('jenis')
            );
        }

        if ($request->filled('status')) {
            $antarJemput->where(
                'status',
                $request->input('status')
            );
        }

        $antarJemput = $antarJemput
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'antar-jemput.index',
            compact('antarJemput')
        );
    }

    public function show(
        Request $request,
        AntarJemput $antarJemput
    ) {
        $user = $request->user();

        if (!$user->isAdmin()) {
            abort_unless(
                $user->pelanggan &&
                $antarJemput->pelanggan_id ===
                    $user->pelanggan->id,
                403
            );
        }

        $antarJemput->load([
            'pelanggan.user',
            'pesanan.tagihan.pembayaran',
            'petugas',
        ]);

        return view(
            'antar-jemput.show',
            compact('antarJemput')
        );
    }

    public function updateStatus(
        Request $request,
        AntarJemput $antarJemput
    ) {
        $data = $request->validate([
            'aksi' => 'required|in:konfirmasi,mulai,selesai',
        ]);

        DB::transaction(function () use (
            $request,
            $antarJemput,
            $data
        ) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($antarJemput->pesanan_id);

            $antarJemput = AntarJemput::query()
                ->lockForUpdate()
                ->findOrFail($antarJemput->id);

            $userId = $request->user()->id;

            abort_if(
                $pesanan->status === 'dibatalkan',
                409,
                'Pesanan telah dibatalkan.'
            );

            if ($data['aksi'] === 'konfirmasi') {

                abort_unless(
                    $antarJemput->status ===
                        'menunggu_konfirmasi',
                    409
                );

                if ($antarJemput->jenis === 'jemput') {
                    abort_unless(
                        $pesanan->status ===
                            'menunggu_penjemputan',
                        409,
                        'Konfirmasi pesanan terlebih dahulu.'
                    );
                }

                if ($antarJemput->jenis === 'antar') {
                    abort_unless(
                        $pesanan->status === 'siap_diserahkan',
                        409,
                        'Laundry belum siap diantar.'
                    );
                }

                $antarJemput->update([
                    'status' => 'dikonfirmasi',
                    'diproses_oleh' => $userId,
                    'waktu_konfirmasi' => now(),
                ]);
            }

            if ($data['aksi'] === 'mulai') {

                abort_unless(
                    $antarJemput->status === 'dikonfirmasi',
                    409
                );

                if ($antarJemput->jenis === 'jemput') {
                    abort_unless(
                        $pesanan->status ===
                            'menunggu_penjemputan',
                        409
                    );
                }

                if ($antarJemput->jenis === 'antar') {
                    abort_unless(
                        $pesanan->status === 'siap_diserahkan',
                        409
                    );
                }

                $antarJemput->update([
                    'status' => 'dalam_perjalanan',
                    'diproses_oleh' => $userId,
                ]);
            }

            if ($data['aksi'] === 'selesai') {

                abort_unless(
                    $antarJemput->status === 'dalam_perjalanan',
                    409
                );

                if ($antarJemput->jenis === 'jemput') {

                    abort_unless(
                        $pesanan->status ===
                            'menunggu_penjemputan',
                        409
                    );

                    StatusPesananService::ubah(
                        $pesanan,
                        'sudah_dijemput',
                        $userId,
                        'Pakaian berhasil dijemput.'
                    );

                    StatusPesananService::ubah(
                        $pesanan,
                        'menunggu_penimbangan',
                        $userId,
                        'Pakaian telah tiba di outlet.'
                    );

                } else {

                    abort_unless(
                        $pesanan->status === 'siap_diserahkan',
                        409
                    );

                    abort_unless(
                        $pesanan->tagihan?->pembayaran?->status
                            === 'lunas',
                        409,
                        'Konfirmasi pelunasan terlebih dahulu.'
                    );

                    StatusPesananService::ubah(
                        $pesanan,
                        'selesai',
                        $userId,
                        'Pakaian diterima pelanggan.'
                    );

                    $pesanan->update([
                        'tanggal_selesai' => now(),
                    ]);
                }

                $antarJemput->update([
                    'status' => 'selesai',
                    'diproses_oleh' => $userId,
                    'waktu_selesai' => now(),
                ]);
            }
        });

        return back()->with(
            'success',
            'Status antar jemput berhasil diperbarui.'
        );
    }

    public function ubahJadwal(
        Request $request,
        AntarJemput $antarJemput
    ) {
        $data = $request->validate([
            'jadwal' => 'required|date|after_or_equal:now',
            'alamat' => 'required|string|max:1000',
            'no_hp' => 'required|string|max:20',
        ]);

        DB::transaction(function () use (
            $request,
            $antarJemput,
            $data
        ) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($antarJemput->pesanan_id);

            $antarJemput = AntarJemput::query()
                ->lockForUpdate()
                ->findOrFail($antarJemput->id);

            $user = $request->user();

            if (!$user->isAdmin()) {
                abort_unless(
                    $user->pelanggan &&
                    $antarJemput->pelanggan_id ===
                        $user->pelanggan->id,
                    403
                );
            }

            abort_unless(
                in_array($antarJemput->status, [
                    'menunggu_konfirmasi',
                    'dikonfirmasi',
                ]),
                409,
                'Jadwal tidak dapat diubah.'
            );

            abort_if(
                in_array($pesanan->status, [
                    'selesai',
                    'dibatalkan',
                ]),
                409
            );

            if ($antarJemput->jenis === 'antar') {
                $jemput = $pesanan->penjemputan;

                if ($jemput) {
                    abort_unless(
                        strtotime($data['jadwal']) >
                            $jemput->jadwal->timestamp,
                        422,
                        'Jadwal antar harus setelah jadwal jemput.'
                    );
                }
            } else {
                $antar = $pesanan->pengantaran;

                if ($antar) {
                    abort_unless(
                        strtotime($data['jadwal']) <
                            $antar->jadwal->timestamp,
                        422,
                        'Jadwal jemput harus sebelum jadwal antar.'
                    );
                }
            }

            $antarJemput->update([
                'jadwal' => $data['jadwal'],
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'status' => 'menunggu_konfirmasi',
                'waktu_konfirmasi' => null,
                'diproses_oleh' => null,
            ]);
        });

        return back()->with(
            'success',
            'Jadwal berhasil diperbarui.'
        );
    }
}
