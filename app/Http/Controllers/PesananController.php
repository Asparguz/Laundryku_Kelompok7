<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\DetailPesanan;
use App\Models\AntarJemput;
use App\Models\RiwayatStatus;
use App\Services\StatusPesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pesanan = Pesanan::with([
            'pelanggan.user',
            'tagihan',
            'antrean',
        ]);

        if (!$user->isAdmin()) {
            abort_unless($user->pelanggan, 403);

            $pesanan->where(
                'pelanggan_id',
                $user->pelanggan->id
            );
        }

        if ($request->filled('search')) {
            $pesanan->where(
                'kode_pesanan',
                'ilike',
                '%' . $request->input('search') . '%'
            );
        }

        if ($request->filled('status')) {
            $pesanan->where(
                'status',
                $request->input('status')
            );
        }

        $pesanan = $pesanan
            ->latest('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.index', compact('pesanan'));
    }

    public function create(Request $request)
    {
        $layanan = Layanan::with('kategori')
            ->where('aktif', true)
            ->whereHas('kategori', function ($query) {
                $query->where('aktif', true);
            })
            ->orderBy('nama')
            ->get();

        $pelanggan = collect();

        if ($request->user()->isAdmin()) {
            $pelanggan = Pelanggan::with('user')
                ->whereHas('user', function ($query) {
                    $query->where('aktif', true);
                })
                ->get();
        }

        return view('pesanan.create', compact(
            'layanan',
            'pelanggan'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'pelanggan_id' => $user->isAdmin()
                ? 'required|exists:pelanggan,id'
                : 'nullable',

            'layanan_id' => 'required|array|min:1|max:20',
            'layanan_id.*' => 'required|integer|distinct|exists:layanan,id',

            'metode_penerimaan' =>
                'required|in:datang_langsung,jemput',

            'metode_pengembalian' =>
                'required|in:ambil_sendiri,antar',

            'alamat' =>
                'required_if:metode_penerimaan,jemput|required_if:metode_pengembalian,antar|nullable|string|max:1000',

            'no_hp' =>
                'required_if:metode_penerimaan,jemput|required_if:metode_pengembalian,antar|nullable|string|max:20',

            'jadwal_jemput' =>
                'required_if:metode_penerimaan,jemput|nullable|date|after_or_equal:now',

            'jadwal_antar' =>
                'required_if:metode_pengembalian,antar|nullable|date|after_or_equal:now',

            'catatan' => 'nullable|string|max:1000',
        ]);

        if (
            $data['metode_penerimaan'] === 'jemput' &&
            $data['metode_pengembalian'] === 'antar' &&
            strtotime($data['jadwal_antar']) <=
                strtotime($data['jadwal_jemput'])
        ) {
            throw ValidationException::withMessages([
                'jadwal_antar' =>
                    'Jadwal antar harus setelah jadwal jemput.',
            ]);
        }

        $pelanggan = $user->isAdmin()
            ? Pelanggan::with('user')
                ->findOrFail($data['pelanggan_id'])
            : $user->pelanggan;

        abort_unless(
            $pelanggan && $pelanggan->user->aktif,
            403
        );

        $pesanan = DB::transaction(function () use (
            $data,
            $user,
            $pelanggan
        ) {
            $layanan = Layanan::query()
                ->whereIn('id', $data['layanan_id'])
                ->where('aktif', true)
                ->whereHas('kategori', function ($query) {
                    $query->where('aktif', true);
                })
                ->get();

            if ($layanan->count() !== count($data['layanan_id'])) {
                throw ValidationException::withMessages([
                    'layanan_id' =>
                        'Terdapat layanan yang sudah tidak aktif.',
                ]);
            }

            $pesanan = Pesanan::create([
                'kode_pesanan' =>
                    'LDR-' . strtoupper(Str::ulid()->toBase32()),

                'pelanggan_id' => $pelanggan->id,
                'dibuat_oleh' => $user->id,
                'tanggal_pesanan' => now(),

                'metode_penerimaan' =>
                    $data['metode_penerimaan'],

                'metode_pengembalian' =>
                    $data['metode_pengembalian'],

                'status' => 'menunggu_konfirmasi',
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($layanan as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'layanan_id' => $item->id,
                    'nama_layanan' => $item->nama,
                    'tarif' => $item->tarif,
                    'satuan' => $item->satuan,
                    'jumlah' => null,
                    'subtotal' => null,
                ]);
            }

            $jenisLayanan = [];

            if ($data['metode_penerimaan'] === 'jemput') {
                $jenisLayanan['jemput'] =
                    $data['jadwal_jemput'];
            }

            if ($data['metode_pengembalian'] === 'antar') {
                $jenisLayanan['antar'] =
                    $data['jadwal_antar'];
            }

            foreach ($jenisLayanan as $jenis => $jadwal) {
                AntarJemput::create([
                    'pesanan_id' => $pesanan->id,
                    'pelanggan_id' => $pelanggan->id,
                    'dibuat_oleh' => $user->id,
                    'jenis' => $jenis,
                    'alamat' => $data['alamat'],
                    'no_hp' => $data['no_hp'],
                    'jadwal' => $jadwal,
                    'biaya' => 5000,
                    'status' => 'menunggu_konfirmasi',
                ]);
            }

            RiwayatStatus::create([
                'pesanan_id' => $pesanan->id,
                'user_id' => $user->id,
                'status_sebelumnya' => null,
                'status_baru' => 'menunggu_konfirmasi',
                'catatan' => 'Pesanan laundry dibuat.',
                'waktu_perubahan' => now(),
            ]);

            return $pesanan;
        });

        $route = $user->isAdmin()
            ? 'admin.pesanan.show'
            : 'pelanggan.pesanan.show';

        return redirect()
            ->route($route, $pesanan->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(
        Request $request,
        Pesanan $pesanan
    ) {
        $user = $request->user();

        if (!$user->isAdmin()) {
            abort_unless(
                $user->pelanggan &&
                $pesanan->pelanggan_id ===
                    $user->pelanggan->id,
                403
            );
        }

        $pesanan->load([
            'pelanggan.user',
            'detailPesanan.layanan',
            'antarJemput',
            'tagihan.pembayaran',
            'antrean',
            'riwayatStatus',
        ]);

        return view('pesanan.show', compact('pesanan'));
    }

    public function konfirmasi(
        Request $request,
        Pesanan $pesanan
    ) {
        DB::transaction(function () use (
            $request,
            $pesanan
        ) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            abort_unless(
                $pesanan->status === 'menunggu_konfirmasi',
                409,
                'Pesanan sudah diproses.'
            );

            $status = $pesanan->metode_penerimaan === 'jemput'
                ? 'menunggu_penjemputan'
                : 'menunggu_penimbangan';

            StatusPesananService::ubah(
                $pesanan,
                $status,
                $request->user()->id,
                'Pesanan dikonfirmasi admin.'
            );
        });

        return back()->with(
            'success',
            'Pesanan berhasil dikonfirmasi.'
        );
    }

    public function batal(
        Request $request,
        Pesanan $pesanan
    ) {
        DB::transaction(function () use (
            $request,
            $pesanan
        ) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            $user = $request->user();

            if (!$user->isAdmin()) {
                abort_unless(
                    $user->pelanggan &&
                    $pesanan->pelanggan_id ===
                        $user->pelanggan->id,
                    403
                );
            }

            abort_unless(
                $pesanan->status === 'menunggu_konfirmasi',
                409,
                'Pesanan tidak dapat dibatalkan.'
            );

            $pesanan->antarJemput()->update([
                'status' => 'dibatalkan',
            ]);

            StatusPesananService::ubah(
                $pesanan,
                'dibatalkan',
                $user->id,
                'Pesanan dibatalkan.'
            );
        });

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan.'
        );
    }
}
