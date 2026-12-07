<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    // ==========================================
    // HALAMAN LAPORAN
    // ==========================================

    public function index(Request $request)
    {
        $data = $this->ambilData($request);

        return view('laporan.index', $data);
    }

    // ==========================================
    // CETAK LAPORAN
    // ==========================================

    public function cetak(Request $request)
    {
        $data = $this->ambilData($request, true);

        return view('laporan.cetak', $data);
    }

    // ==========================================
    // QUERY BUILDER LAPORAN
    // ==========================================

    private function ambilData(
        Request $request,
        bool $cetak = false
    ): array {

        /** @var User $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User &&
            $user->isAdmin() &&
            $user->aktif,
            403
        );

        // ======================================
        // VALIDASI FILTER LAPORAN
        // ======================================

        $filter = $request->validate([

            'tanggal_awal' => [
                'nullable',
                'required_with:tanggal_akhir',
                'date_format:Y-m-d',
            ],

            'tanggal_akhir' => [
                'nullable',
                'required_with:tanggal_awal',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_awal',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'menunggu_konfirmasi',
                    'menunggu_penjemputan',
                    'sudah_dijemput',
                    'menunggu_penimbangan',
                    'menunggu_persetujuan',
                    'dalam_antrean',
                    'diproses',
                    'siap_diserahkan',
                    'selesai',
                    'dibatalkan',
                ]),
            ],

            'metode' => [
                'nullable',
                Rule::in([
                    'tunai',
                    'transfer',
                    'qris',
                ]),
            ],
        ]);

        // Periode default bulan berjalan

        $tanggalAwal = $filter['tanggal_awal']
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $filter['tanggal_akhir']
            ?? now()->toDateString();

        $awal = Carbon::parse($tanggalAwal)
            ->startOfDay();

        $akhir = Carbon::parse($tanggalAkhir)
            ->addDay()
            ->startOfDay();

        // Membatasi periode maksimal 366 hari

        if ($awal->diffInDays($akhir) > 366) {

            throw ValidationException::withMessages([
                'tanggal_akhir' =>
                    'Periode laporan maksimal 366 hari.',
            ]);
        }

        $status = $filter['status'] ?? null;

        $metode = $filter['metode'] ?? null;


        // ======================================
        // 1. LAPORAN TRANSAKSI PESANAN
        // ======================================

        $queryTransaksi = DB::table('pesanan as p')
            ->join(
                'pelanggan as pl',
                'pl.id',
                '=',
                'p.pelanggan_id'
            )
            ->join(
                'users as u',
                'u.id',
                '=',
                'pl.user_id'
            )
            ->leftJoin(
                'tagihan as t',
                't.pesanan_id',
                '=',
                'p.id'
            )
            ->leftJoin(
                'pembayaran as b',
                'b.tagihan_id',
                '=',
                't.id'
            )
            ->where(
                'p.tanggal_pesanan',
                '>=',
                $awal
            )
            ->where(
                'p.tanggal_pesanan',
                '<',
                $akhir
            );

        // Filter status pesanan

        if ($status) {

            $queryTransaksi->where(
                'p.status',
                $status
            );
        }

        // Filter metode pembayaran

        if ($metode) {

            $queryTransaksi->where(
                'b.metode_pembayaran',
                $metode
            );
        }


        // ======================================
        // STATISTIK TRANSAKSI
        // ======================================

        $totalPesanan = (clone $queryTransaksi)
            ->count('p.id');

        $pesananSelesai = (clone $queryTransaksi)
            ->where(
                'p.status',
                'selesai'
            )
            ->count('p.id');

        $pesananAktif = (clone $queryTransaksi)
            ->whereNotIn('p.status', [
                'selesai',
                'dibatalkan',
            ])
            ->count('p.id');

        $pesananBatal = (clone $queryTransaksi)
            ->where(
                'p.status',
                'dibatalkan'
            )
            ->count('p.id');

        $totalTagihan = (clone $queryTransaksi)
            ->where(
                't.status',
                'disetujui'
            )
            ->sum('t.total_tagihan');


        // ======================================
        // DETAIL TRANSAKSI
        // ======================================

        $queryTransaksi->select(
            'p.id',
            'p.kode_pesanan',
            'p.tanggal_pesanan',
            'p.status as status_pesanan',
            'p.metode_penerimaan',
            'p.metode_pengembalian',
            'u.name as nama_pelanggan',
            't.kode_tagihan',
            't.total_tagihan',
            't.status as status_tagihan',
            'b.metode_pembayaran',
            'b.status as status_pembayaran',
            'b.nominal as nominal_pembayaran',
            'b.tanggal_pembayaran'
        )
            ->orderByDesc('p.tanggal_pesanan')
            ->orderByDesc('p.id');

        // Jika mode cetak, ambil seluruh data

        if ($cetak) {

            $transaksi = $queryTransaksi->get();

        } else {

            $transaksi = $queryTransaksi
                ->paginate(15)
                ->withQueryString();
        }


        // ======================================
        // 2. LAPORAN PENDAPATAN
        // ======================================

        $queryPendapatan = DB::table('pembayaran as b')
            ->join(
                'tagihan as t',
                't.id',
                '=',
                'b.tagihan_id'
            )
            ->join(
                'pesanan as p',
                'p.id',
                '=',
                't.pesanan_id'
            )
            ->where(
                'b.status',
                'lunas'
            )
            ->where(
                't.status',
                'disetujui'
            )
            ->where(
                'b.tanggal_pembayaran',
                '>=',
                $awal
            )
            ->where(
                'b.tanggal_pembayaran',
                '<',
                $akhir
            );

        // Filter status pesanan

        if ($status) {

            $queryPendapatan->where(
                'p.status',
                $status
            );
        }

        // Filter metode pembayaran

        if ($metode) {

            $queryPendapatan->where(
                'b.metode_pembayaran',
                $metode
            );
        }

        // Total pendapatan lunas

        $totalPendapatan = (clone $queryPendapatan)
            ->sum('b.nominal');

        // Jumlah pembayaran lunas

        $jumlahPembayaran = (clone $queryPendapatan)
            ->count('b.id');


        // ======================================
        // PENDAPATAN BERDASARKAN METODE
        // ======================================

        $pendapatanMetode = (clone $queryPendapatan)
            ->select(
                'b.metode_pembayaran'
            )
            ->selectRaw(
                'COUNT(b.id) as jumlah_transaksi'
            )
            ->selectRaw(
                'SUM(b.nominal) as total_pendapatan'
            )
            ->groupBy(
                'b.metode_pembayaran'
            )
            ->orderByDesc(
                'total_pendapatan'
            )
            ->get();


        // ======================================
        // PENDAPATAN HARIAN
        // ======================================

        $pendapatanHarian = (clone $queryPendapatan)
            ->selectRaw(
                'DATE(b.tanggal_pembayaran) as tanggal'
            )
            ->selectRaw(
                'COUNT(b.id) as jumlah_transaksi'
            )
            ->selectRaw(
                'SUM(b.nominal) as total_pendapatan'
            )
            ->groupByRaw(
                'DATE(b.tanggal_pembayaran)'
            )
            ->orderByRaw(
                'DATE(b.tanggal_pembayaran) ASC'
            )
            ->get();


        // ======================================
        // 3. LAPORAN LAYANAN TERLARIS
        // ======================================

        $queryLayanan = DB::table('detail_pesanan as d')
            ->join(
                'pesanan as p',
                'p.id',
                '=',
                'd.pesanan_id'
            )
            ->join(
                'layanan as l',
                'l.id',
                '=',
                'd.layanan_id'
            )
            ->join(
                'kategori_layanan as k',
                'k.id',
                '=',
                'l.kategori_layanan_id'
            )
            ->join(
                'tagihan as t',
                't.pesanan_id',
                '=',
                'p.id'
            )
            ->leftJoin(
                'pembayaran as b',
                'b.tagihan_id',
                '=',
                't.id'
            )
            ->where(
                't.status',
                'disetujui'
            )
            ->where(
                'p.status',
                '!=',
                'dibatalkan'
            )
            ->where(
                'p.tanggal_pesanan',
                '>=',
                $awal
            )
            ->where(
                'p.tanggal_pesanan',
                '<',
                $akhir
            );

        // Filter status pesanan

        if ($status) {

            $queryLayanan->where(
                'p.status',
                $status
            );
        }

        // Filter metode pembayaran

        if ($metode) {

            $queryLayanan->where(
                'b.metode_pembayaran',
                $metode
            );
        }


        // ======================================
        // MENGHITUNG LAYANAN TERLARIS
        // ======================================

        $layananTerlaris = $queryLayanan
            ->select(
                'l.id as layanan_id',
                'l.nama as nama_layanan',
                'k.nama_kategori',
                'd.satuan'
            )
            ->selectRaw(
                'COUNT(DISTINCT d.pesanan_id) as jumlah_pesanan'
            )
            ->selectRaw(
                'COALESCE(SUM(d.jumlah), 0) as total_jumlah'
            )
            ->selectRaw(
                'COALESCE(SUM(d.subtotal), 0) as nilai_layanan'
            )
            ->groupBy(
                'l.id',
                'l.nama',
                'k.nama_kategori',
                'd.satuan'
            )
            ->orderByDesc(
                'jumlah_pesanan'
            )
            ->orderByDesc(
                'nilai_layanan'
            )
            ->orderBy(
                'l.nama'
            )
            ->limit(10)
            ->get();


        // ======================================
        // MENGIRIM DATA KE BLADE
        // ======================================

        return compact(
            'tanggalAwal',
            'tanggalAkhir',
            'status',
            'metode',
            'totalPesanan',
            'pesananSelesai',
            'pesananAktif',
            'pesananBatal',
            'totalTagihan',
            'transaksi',
            'totalPendapatan',
            'jumlahPembayaran',
            'pendapatanMetode',
            'pendapatanHarian',
            'layananTerlaris'
        );
    }
}
