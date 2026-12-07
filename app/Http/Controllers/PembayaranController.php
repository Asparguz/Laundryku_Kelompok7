<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pesanan;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Services\StatusPesananService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PembayaranController extends Controller
{
    // ==========================================
    // DAFTAR PEMBAYARAN
    // ==========================================

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Tagihan::with([
            'pesanan.pelanggan.user',
            'pembayaran',
        ])->where('status', 'disetujui');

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

        // Pencarian transaksi
        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'kode_tagihan',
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
                )->orWhereHas(
                    'pembayaran',
                    function ($pembayaran) use ($search) {
                        $pembayaran->where(
                            'kode_pembayaran',
                            'ilike',
                            "%{$search}%"
                        );
                    }
                );
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {

            $status = $request->input('status');

            if ($status === 'belum_bayar') {

                $query->whereDoesntHave('pembayaran');

            } else {

                $query->whereHas(
                    'pembayaran',
                    function ($q) use ($status) {
                        $q->where('status', $status);
                    }
                );
            }
        }

        $tagihan = $query
            ->latest('tanggal_tagihan')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pembayaran.index',
            compact('tagihan')
        );
    }

    // ==========================================
    // DETAIL PEMBAYARAN
    // ==========================================

    public function show(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        $this->cekAkses($user, $pesanan);

        $pesanan->load([
            'pelanggan.user',
            'detailPesanan',
            'tagihan.pembayaran',
        ]);

        abort_unless(
            $pesanan->tagihan?->status === 'disetujui',
            409,
            'Tagihan belum disetujui.'
        );

        return view(
            'pembayaran.show',
            compact('pesanan')
        );
    }

    // ==========================================
    // PENGAJUAN PEMBAYARAN TRANSFER / QRIS
    // ==========================================

    public function store(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isPelanggan(),
            403
        );

        $this->cekAkses($user, $pesanan);

        $data = $request->validate([

            'metode_pembayaran' =>
                'required|in:transfer,qris',

            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'catatan' =>
                'nullable|string|max:1000',
        ]);

        // Mengambil file bukti pembayaran
        $file = $request->file('bukti_pembayaran');

        abort_unless(
            $file instanceof UploadedFile,
            422,
            'File bukti pembayaran tidak valid.'
        );

        // Menyimpan bukti pembayaran secara privat
        $path = $file->store(
            'bukti-pembayaran',
            'local'
        );

        abort_unless(
            is_string($path),
            500,
            'Bukti pembayaran gagal disimpan.'
        );

        try {

            $buktiLama = DB::transaction(function () use (
                $user,
                $pesanan,
                $data,
                $path
            ) {

                // Mengunci data pesanan
                $pesanan = Pesanan::query()
                    ->lockForUpdate()
                    ->findOrFail($pesanan->id);

                $this->cekAkses(
                    $user,
                    $pesanan
                );

                $this->cekStatusPesanan(
                    $pesanan
                );

                $tagihan = $this->ambilTagihan(
                    $pesanan
                );

                // Memeriksa pembayaran sebelumnya
                $pembayaranLama = Pembayaran::where(
                    'tagihan_id',
                    $tagihan->id
                )
                    ->lockForUpdate()
                    ->first();

                $this->cekPengajuan(
                    $pembayaranLama
                );

                // Menyimpan pembayaran
                Pembayaran::updateOrCreate(
                    [
                        'tagihan_id' =>
                            $tagihan->id,
                    ],
                    [
                        'kode_pembayaran' =>
                            $pembayaranLama?->kode_pembayaran
                            ?? $this->kodePembayaran(),

                        'dibuat_oleh' =>
                            $user->id,

                        'dikonfirmasi_oleh' =>
                            null,

                        'metode_pembayaran' =>
                            $data['metode_pembayaran'],

                        'nominal' =>
                            $tagihan->total_tagihan,

                        'bukti_pembayaran' =>
                            $path,

                        'status' =>
                            'menunggu_verifikasi',

                        'tanggal_pengajuan' =>
                            now(),

                        'tanggal_pembayaran' =>
                            null,

                        'tanggal_konfirmasi' =>
                            null,

                        'catatan' =>
                            $data['catatan'] ?? null,
                    ]
                );

                return $pembayaranLama?->bukti_pembayaran;
            });

        } catch (Throwable $e) {

            // Menghapus file baru jika transaksi gagal
            Storage::disk('local')->delete(
                $path
            );

            throw $e;
        }

        // Menghapus bukti pembayaran lama
        if ($buktiLama && $buktiLama !== $path) {

            Storage::disk('local')->delete(
                $buktiLama
            );
        }

        return redirect()
            ->route(
                'pelanggan.pembayaran.show',
                $pesanan->id
            )
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin.'
            );
    }

    // ==========================================
    // PEMBAYARAN TUNAI OLEH ADMIN
    // ==========================================

    public function tunai(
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

            'uang_diterima' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999999.99',
                'regex:/^\d+(\.\d{1,2})?$/',
            ],

            'catatan' =>
                'nullable|string|max:1000',
        ]);

        $hasil = DB::transaction(function () use (
            $user,
            $pesanan,
            $data
        ) {

            // Mengunci data pesanan
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            $this->cekStatusPesanan(
                $pesanan
            );

            $tagihan = $this->ambilTagihan(
                $pesanan
            );

            $pembayaranLama = Pembayaran::where(
                'tagihan_id',
                $tagihan->id
            )
                ->lockForUpdate()
                ->first();

            $this->cekPengajuan(
                $pembayaranLama
            );

            // Menghitung uang diterima
            $uangDiterima = $this->keSatuanKecil(
                $data['uang_diterima']
            );

            // Mengambil nominal tagihan
            $totalTagihan = $this->keSatuanKecil(
                $tagihan->total_tagihan
            );

            // Validasi kecukupan pembayaran
            abort_unless(
                $uangDiterima >= $totalTagihan,
                422,
                'Uang yang diterima kurang dari total tagihan.'
            );

            // Menghitung kembalian
            $kembalian =
                $uangDiterima - $totalTagihan;

            $catatan = 'Uang diterima: Rp'
                . number_format(
                    $uangDiterima / 100,
                    2,
                    ',',
                    '.'
                )
                . '. Kembalian: Rp'
                . number_format(
                    $kembalian / 100,
                    2,
                    ',',
                    '.'
                );

            if (!empty($data['catatan'])) {

                $catatan .= '. ' . $data['catatan'];
            }

            // Menyimpan pembayaran tunai
            Pembayaran::updateOrCreate(
                [
                    'tagihan_id' =>
                        $tagihan->id,
                ],
                [
                    'kode_pembayaran' =>
                        $pembayaranLama?->kode_pembayaran
                        ?? $this->kodePembayaran(),

                    'dibuat_oleh' =>
                        $user->id,

                    'dikonfirmasi_oleh' =>
                        $user->id,

                    'metode_pembayaran' =>
                        'tunai',

                    'nominal' =>
                        $tagihan->total_tagihan,

                    'bukti_pembayaran' =>
                        null,

                    'status' =>
                        'lunas',

                    'tanggal_pengajuan' =>
                        now(),

                    'tanggal_pembayaran' =>
                        now(),

                    'tanggal_konfirmasi' =>
                        now(),

                    'catatan' =>
                        $catatan,
                ]
            );

            return [
                'kembalian' =>
                    $kembalian,

                'bukti_lama' =>
                    $pembayaranLama?->bukti_pembayaran,
            ];
        });

        // Menghapus bukti lama apabila tersedia
        if ($hasil['bukti_lama']) {

            Storage::disk('local')->delete(
                $hasil['bukti_lama']
            );
        }

        return back()->with(
            'success',
            'Pembayaran tunai berhasil. Kembalian Rp'
                . number_format(
                    $hasil['kembalian'] / 100,
                    2,
                    ',',
                    '.'
                )
        );
    }

    // ==========================================
    // VERIFIKASI PEMBAYARAN OLEH ADMIN
    // ==========================================

    public function verifikasi(
        Request $request,
        Pembayaran $pembayaran
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isAdmin(),
            403
        );

        $data = $request->validate([

            'aksi' =>
                'required|in:terima,tolak',

            'alasan' =>
                'required_if:aksi,tolak|nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $user,
            $pembayaran,
            $data
        ) {

            // Mengambil dan mengunci pesanan
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail(
                    $pembayaran->tagihan->pesanan_id
                );

            $this->cekStatusPesanan(
                $pesanan
            );

            $tagihan = $this->ambilTagihan(
                $pesanan
            );

            // Mengunci data pembayaran
            $pembayaran = Pembayaran::query()
                ->lockForUpdate()
                ->findOrFail($pembayaran->id);

            // Memeriksa kesesuaian tagihan
            abort_unless(
                (int) $pembayaran->tagihan_id ===
                (int) $tagihan->id,
                409
            );

            // Memeriksa status pembayaran
            abort_unless(
                $pembayaran->status ===
                    'menunggu_verifikasi',
                409,
                'Pembayaran sudah diverifikasi.'
            );

            // ==================================
            // PEMBAYARAN DITOLAK
            // ==================================

            if ($data['aksi'] === 'tolak') {

                $pembayaran->update([

                    'status' =>
                        'ditolak',

                    'dikonfirmasi_oleh' =>
                        $user->id,

                    'tanggal_konfirmasi' =>
                        now(),

                    'tanggal_pembayaran' =>
                        null,

                    'catatan' =>
                        $data['alasan'],
                ]);

                return;
            }

            // ==================================
            // PEMBAYARAN DITERIMA
            // ==================================

            // Memeriksa kesesuaian nominal
            abort_unless(
                $this->keSatuanKecil(
                    $pembayaran->nominal
                ) ===
                $this->keSatuanKecil(
                    $tagihan->total_tagihan
                ),
                409,
                'Nominal pembayaran tidak sesuai.'
            );

            // Memeriksa bukti pembayaran
            abort_unless(
                $pembayaran->bukti_pembayaran &&
                Storage::disk('local')->exists(
                    $pembayaran->bukti_pembayaran
                ),
                409,
                'Bukti pembayaran tidak tersedia.'
            );

            // Memperbarui pembayaran menjadi lunas
            $pembayaran->update([

                'status' =>
                    'lunas',

                'dikonfirmasi_oleh' =>
                    $user->id,

                'tanggal_konfirmasi' =>
                    now(),

                'tanggal_pembayaran' =>
                    now(),
            ]);
        });

        return back()->with(
            'success',
            $data['aksi'] === 'terima'
                ? 'Pembayaran berhasil diverifikasi dan dinyatakan lunas.'
                : 'Pembayaran ditolak. Pelanggan dapat mengajukan ulang.'
        );
    }

    // ==========================================
    // UNDUH BUKTI PEMBAYARAN
    // ==========================================

    public function bukti(
        Request $request,
        Pembayaran $pembayaran
    ) {
        /** @var User $user */
        $user = $request->user();

        $pesanan = $pembayaran->tagihan->pesanan;

        // Memeriksa hak akses
        $this->cekAkses(
            $user,
            $pesanan
        );

        // Mengambil lokasi file
        $path = $pembayaran->bukti_pembayaran;

        abort_unless(
            is_string($path) && $path !== '',
            404,
            'Bukti pembayaran tidak tersedia.'
        );

        // Deklarasi tipe untuk Intelephense
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        // Memeriksa keberadaan file
        abort_unless(
            $disk->exists($path),
            404,
            'File bukti pembayaran tidak ditemukan.'
        );

        // Mengunduh bukti pembayaran
        return $disk->download($path);
    }

    // ==========================================
    // PENYELESAIAN PESANAN AMBIL SENDIRI
    // ==========================================

    public function selesai(
        Request $request,
        Pesanan $pesanan
    ) {
        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user->isAdmin(),
            403
        );

        DB::transaction(function () use (
            $user,
            $pesanan
        ) {

            // Mengunci data pesanan
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            // Memeriksa status pengerjaan
            abort_unless(
                $pesanan->status === 'siap_diserahkan',
                409,
                'Laundry belum siap diserahkan.'
            );

            // Memeriksa metode pengembalian
            abort_unless(
                $pesanan->metode_pengembalian ===
                    'ambil_sendiri',
                409,
                'Pesanan harus diselesaikan melalui pengantaran.'
            );

            $tagihan = $this->ambilTagihan(
                $pesanan
            );

            // Mengambil pembayaran
            $pembayaran = Pembayaran::where(
                'tagihan_id',
                $tagihan->id
            )
                ->lockForUpdate()
                ->first();

            // Memastikan pembayaran lunas
            abort_unless(
                $pembayaran?->status === 'lunas',
                409,
                'Pembayaran belum lunas.'
            );

            // Memperbarui status pesanan
            StatusPesananService::ubah(
                $pesanan,
                'selesai',
                $user->id,
                'Pakaian telah diambil oleh pelanggan.'
            );

            // Menyimpan tanggal selesai
            $pesanan->update([
                'tanggal_selesai' => now(),
            ]);
        });

        return redirect()
            ->route(
                'admin.pesanan.show',
                $pesanan->id
            )
            ->with(
                'success',
                'Pesanan berhasil diselesaikan.'
            );
    }

    // ==========================================
    // VALIDASI HAK AKSES
    // ==========================================

    private function cekAkses(
        User $user,
        Pesanan $pesanan
    ): void {

        if ($user->isAdmin()) {

            return;
        }

        abort_unless(
            $user->isPelanggan() &&
            $user->pelanggan &&
            (int) $pesanan->pelanggan_id ===
            (int) $user->pelanggan->id,
            403,
            'Anda tidak memiliki akses ke transaksi ini.'
        );
    }

    // ==========================================
    // VALIDASI STATUS PESANAN
    // ==========================================

    private function cekStatusPesanan(
        Pesanan $pesanan
    ): void {

        abort_unless(
            in_array(
                $pesanan->status,
                [
                    'dalam_antrean',
                    'diproses',
                    'siap_diserahkan',
                ],
                true
            ),
            409,
            'Status pesanan tidak memungkinkan pembayaran.'
        );
    }

    // ==========================================
    // MENGAMBIL TAGIHAN
    // ==========================================

    private function ambilTagihan(
        Pesanan $pesanan
    ): Tagihan {

        $tagihan = Tagihan::where(
            'pesanan_id',
            $pesanan->id
        )
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            $tagihan->status === 'disetujui',
            409,
            'Tagihan belum disetujui.'
        );

        return $tagihan;
    }

    // ==========================================
    // VALIDASI PENGAJUAN PEMBAYARAN
    // ==========================================

    private function cekPengajuan(
        ?Pembayaran $pembayaran
    ): void {

        abort_if(
            $pembayaran &&
            $pembayaran->status === 'lunas',
            409,
            'Tagihan sudah lunas.'
        );

        abort_if(
            $pembayaran &&
            $pembayaran->status ===
                'menunggu_verifikasi',
            409,
            'Pembayaran masih menunggu verifikasi.'
        );
    }

    // ==========================================
    // MEMBUAT KODE PEMBAYARAN
    // ==========================================

    private function kodePembayaran(): string
    {
        return 'PAY-' . strtoupper(
            (string) Str::ulid()
        );
    }

    // ==========================================
    // KONVERSI ANGKA DESIMAL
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
}
