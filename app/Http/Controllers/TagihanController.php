<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pesanan;
use App\Models\Tagihan;
use App\Services\AntreanService;
use App\Services\StatusPesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TagihanController extends Controller
{
    // ==========================================
    // DAFTAR PENIMBANGAN DAN TAGIHAN
    // ==========================================

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Pesanan::with([
            'pelanggan.user',
            'tagihan.pembayaran',
            'antrean',
        ])->where(function ($q) {
            $q->where('status', 'menunggu_penimbangan')
                ->orWhereHas('tagihan');
        });

        if (!$user->isAdmin()) {

            abort_unless($user->pelanggan, 403);

            $query->where(
                'pelanggan_id',
                $user->pelanggan->id
            )->whereHas('tagihan');
        }

        // Pencarian
        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'kode_pesanan',
                    'ilike',
                    "%{$search}%"
                )->orWhereHas(
                    'tagihan',
                    function ($tagihan) use ($search) {
                        $tagihan->where(
                            'kode_tagihan',
                            'ilike',
                            "%{$search}%"
                        );
                    }
                );
            });
        }

        // Filter status
        if ($request->filled('status')) {

            $status = $request->input('status');

            if ($status === 'belum_ditimbang') {

                $query->whereDoesntHave('tagihan');

            } else {

                $query->whereHas(
                    'tagihan',
                    function ($q) use ($status) {
                        $q->where('status', $status);
                    }
                );
            }
        }

        $pesanan = $query
            ->latest('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view(
            'tagihan.index',
            compact('pesanan')
        );
    }

    // ==========================================
    // FORM PENIMBANGAN ADMIN
    // ==========================================

    public function timbang(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isAdmin(),
            403
        );

        abort_unless(
            $pesanan->status === 'menunggu_penimbangan',
            409,
            'Pesanan belum siap ditimbang.'
        );

        $pesanan->load([
            'pelanggan.user',
            'detailPesanan',
            'antarJemput',
            'tagihan',
        ]);

        return view(
            'tagihan.timbang',
            compact('pesanan')
        );
    }

    // ==========================================
    // SIMPAN PENIMBANGAN DAN TAGIHAN
    // ==========================================

    public function store(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isAdmin(),
            403
        );

        $data = $request->validate([

            'jumlah' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'jumlah.*' => [
                'required',
                'numeric',
                'min:0.01',
                'max:1000',
                'regex:/^\d+(\.\d{1,2})?$/',
            ],

            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $user,
            $pesanan,
            $data
        ) {

            // Mengunci data pesanan
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            abort_unless(
                $pesanan->status === 'menunggu_penimbangan',
                409,
                'Pesanan tidak dapat ditimbang.'
            );

            // Memeriksa tagihan sebelumnya
            $tagihanLama = $pesanan->tagihan()
                ->lockForUpdate()
                ->first();

            abort_if(
                $tagihanLama &&
                $tagihanLama->status !== 'ditolak',
                409,
                'Tagihan tidak dapat diperbarui.'
            );

            // Mengambil detail layanan
            $detail = $pesanan->detailPesanan()
                ->lockForUpdate()
                ->get();

            abort_if(
                $detail->isEmpty(),
                422,
                'Detail layanan tidak tersedia.'
            );

            if (
                count($data['jumlah']) !==
                $detail->count()
            ) {
                throw ValidationException::withMessages([
                    'jumlah' =>
                        'Isi seluruh jumlah layanan.',
                ]);
            }

            $subtotalLayanan = 0;

            // Menghitung setiap detail layanan
            foreach ($detail as $item) {

                if (!array_key_exists(
                    $item->id,
                    $data['jumlah']
                )) {
                    throw ValidationException::withMessages([
                        'jumlah' =>
                            'Data detail pesanan tidak sesuai.',
                    ]);
                }

                $jumlah = $this->keSatuanKecil(
                    $data['jumlah'][$item->id]
                );

                // Validasi jumlah barang satuan
                if (
                    $item->satuan === 'pcs' &&
                    $jumlah % 100 !== 0
                ) {
                    throw ValidationException::withMessages([
                        'jumlah.' . $item->id =>
                            'Jumlah satuan harus berupa bilangan bulat.',
                    ]);
                }

                // Mengambil tarif dari detail pesanan
                $tarif = $this->keSatuanKecil(
                    $item->tarif
                );

                // Menghitung subtotal
                $subtotal = intdiv(
                    ($tarif * $jumlah) + 50,
                    100
                );

                // Memeriksa batas nominal subtotal
                if ($subtotal > 99999999999999) {

                    throw ValidationException::withMessages([
                        'jumlah.' . $item->id =>
                            'Subtotal melebihi batas nominal transaksi.',
                    ]);
                }

                $subtotalLayanan += $subtotal;

                // Memeriksa batas subtotal seluruh layanan
                if ($subtotalLayanan > 99999999999999) {

                    throw ValidationException::withMessages([
                        'jumlah' =>
                            'Subtotal layanan melebihi batas nominal.',
                    ]);
                }

                // Menyimpan hasil penimbangan
                $item->update([

                    'jumlah' =>
                        $this->keDesimal($jumlah),

                    'subtotal' =>
                        $this->keDesimal($subtotal),
                ]);
            }

            // Menghitung biaya penjemputan
            $biayaJemput = $this->keSatuanKecil(
                $pesanan->antarJemput()
                    ->where('jenis', 'jemput')
                    ->where('status', '!=', 'dibatalkan')
                    ->sum('biaya')
            );

            // Menghitung biaya pengantaran
            $biayaAntar = $this->keSatuanKecil(
                $pesanan->antarJemput()
                    ->where('jenis', 'antar')
                    ->where('status', '!=', 'dibatalkan')
                    ->sum('biaya')
            );

            // Menghitung total tagihan
            $totalTagihan = $subtotalLayanan
                + $biayaJemput
                + $biayaAntar;

            // Memeriksa batas total tagihan
            if ($totalTagihan > 99999999999999) {

                throw ValidationException::withMessages([
                    'jumlah' =>
                        'Total tagihan melebihi batas nominal.',
                ]);
            }

            // Membuat atau memperbarui tagihan
            Tagihan::updateOrCreate(
                [
                    'pesanan_id' => $pesanan->id,
                ],
                [
                    'kode_tagihan' =>
                        $tagihanLama?->kode_tagihan
                        ?? 'INV-' . strtoupper(
                            (string) Str::ulid()
                        ),

                    'dibuat_oleh' =>
                        $user->id,

                    'dikonfirmasi_oleh' =>
                        null,

                    'subtotal_layanan' =>
                        $this->keDesimal($subtotalLayanan),

                    'biaya_jemput' =>
                        $this->keDesimal($biayaJemput),

                    'biaya_antar' =>
                        $this->keDesimal($biayaAntar),

                    'total_tagihan' =>
                        $this->keDesimal($totalTagihan),

                    'status' =>
                        'menunggu_persetujuan',

                    'tanggal_tagihan' =>
                        now(),

                    'tanggal_konfirmasi' =>
                        null,

                    'catatan' =>
                        $data['catatan'] ?? null,
                ]
            );

            // Memperbarui status pesanan
            StatusPesananService::ubah(
                $pesanan,
                'menunggu_persetujuan',
                $user->id,
                'Penimbangan selesai. Tagihan diterbitkan.'
            );
        });

        return redirect()
            ->route(
                'admin.tagihan.show',
                $pesanan->id
            )
            ->with(
                'success',
                'Tagihan berhasil diterbitkan.'
            );
    }

    // ==========================================
    // MENAMPILKAN DETAIL TAGIHAN
    // ==========================================

    public function show(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        // Pelanggan hanya dapat melihat tagihannya sendiri
        if (!$user->isAdmin()) {

            abort_unless(
                $user->pelanggan &&
                (int) $pesanan->pelanggan_id ===
                (int) $user->pelanggan->id,
                403
            );
        }

        $pesanan->load([
            'pelanggan.user',
            'detailPesanan',
            'tagihan.pembayaran',
            'antrean',
        ]);

        abort_unless(
            $pesanan->tagihan,
            404,
            'Tagihan tidak ditemukan.'
        );

        return view(
            'tagihan.show',
            compact('pesanan')
        );
    }

    // ==========================================
    // PERSETUJUAN ATAU PENOLAKAN TAGIHAN
    // ==========================================

    public function konfirmasi(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isPelanggan(),
            403
        );

        $data = $request->validate([

            'aksi' =>
                'required|in:setuju,tolak',

            'alasan' =>
                'required_if:aksi,tolak|nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $user,
            $pesanan,
            $data
        ) {

            // Mengunci data pesanan
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            // Memeriksa kepemilikan pesanan
            abort_unless(
                $user->pelanggan &&
                (int) $pesanan->pelanggan_id ===
                (int) $user->pelanggan->id,
                403
            );

            // Memeriksa status pesanan
            abort_unless(
                $pesanan->status ===
                    'menunggu_persetujuan',
                409,
                'Pesanan tidak menunggu persetujuan.'
            );

            // Mengambil dan mengunci tagihan
            $tagihan = $pesanan->tagihan()
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $tagihan->status ===
                    'menunggu_persetujuan',
                409,
                'Tagihan sudah dikonfirmasi.'
            );

            // ==================================
            // JIKA TAGIHAN DITOLAK
            // ==================================

            if ($data['aksi'] === 'tolak') {

                $tagihan->update([

                    'status' =>
                        'ditolak',

                    'dikonfirmasi_oleh' =>
                        $user->id,

                    'tanggal_konfirmasi' =>
                        now(),

                    'catatan' =>
                        $data['alasan'],
                ]);

                StatusPesananService::ubah(
                    $pesanan,
                    'menunggu_penimbangan',
                    $user->id,
                    'Tagihan ditolak: '
                        . $data['alasan']
                );

                return;
            }

            // ==================================
            // JIKA TAGIHAN DISETUJUI
            // ==================================

            $tagihan->update([

                'status' =>
                    'disetujui',

                'dikonfirmasi_oleh' =>
                    $user->id,

                'tanggal_konfirmasi' =>
                    now(),
            ]);

            // Membuat nomor antrean otomatis
            $antrean = AntreanService::buat(
                $pesanan,
                $user->id
            );

            // Menghitung estimasi selesai
            $estimasiJam = (int) DB::table(
                'detail_pesanan'
            )
                ->join(
                    'layanan',
                    'detail_pesanan.layanan_id',
                    '=',
                    'layanan.id'
                )
                ->where(
                    'detail_pesanan.pesanan_id',
                    $pesanan->id
                )
                ->max('layanan.estimasi_jam');

            // Menyimpan estimasi selesai
            $pesanan->update([

                'estimasi_selesai' =>
                    now()->addHours(
                        max(1, $estimasiJam)
                    ),
            ]);

            // Memperbarui status pesanan
            StatusPesananService::ubah(
                $pesanan,
                'dalam_antrean',
                $user->id,
                'Tagihan disetujui. Nomor antrean: '
                    . $antrean->nomor_antrean
            );
        });

        // Pesan hasil konfirmasi
        if ($data['aksi'] === 'tolak') {

            return back()->with(
                'success',
                'Tagihan ditolak. Admin akan memeriksa kembali penimbangan.'
            );
        }

        return back()->with(
            'success',
            'Tagihan disetujui. Nomor antrean berhasil diterbitkan.'
        );
    }

    // ==========================================
    // KONVERSI DESIMAL KE BILANGAN BULAT
    // ==========================================

    private function keSatuanKecil(
        string|int|float $nilai
    ): int {
        $bagian = explode(
            '.',
            (string) $nilai,
            2
        );

        $bulat = (int) $bagian[0];

        $desimal = (int) str_pad(
            substr($bagian[1] ?? '', 0, 2),
            2,
            '0'
        );

        return ($bulat * 100) + $desimal;
    }

    // ==========================================
    // KONVERSI BILANGAN BULAT KE DESIMAL
    // ==========================================

    private function keDesimal(int $nilai): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($nilai, 100),
            $nilai % 100
        );
    }
}
