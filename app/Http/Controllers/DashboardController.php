<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\Antrean;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // ==========================================
    // HALAMAN GUEST
    // ==========================================

    public function home()
    {
        $layanan = Layanan::with('kategori')
            ->where('aktif', true)
            ->whereHas('kategori', function ($query) {
                $query->where('aktif', true);
            })
            ->orderBy('nama')
            ->get();

        $kategori = KategoriLayanan::where('aktif', true)
            ->orderBy('nama_kategori')
            ->get();

        $layananAktif = $layanan;
        $kategoriAktif = $kategori;

        return view('welcome', compact(
            'layanan',
            'kategori',
            'layananAktif',
            'kategoriAktif'
        ));
    }

    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================

    public function admin(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User &&
            $user->isAdmin() &&
            $user->aktif,
            403
        );

        // Total pelanggan
        $totalPelanggan = Pelanggan::count();

        // Total kategori
        $totalKategori = KategoriLayanan::count();

        // Total seluruh layanan
        $totalLayanan = Layanan::count();

        // Mengambil daftar layanan aktif
        $layananAktif = Layanan::with('kategori')
            ->where('aktif', true)
            ->whereHas('kategori', function ($query) {
                $query->where('aktif', true);
            })
            ->orderBy('nama')
            ->get();

        // Menghitung jumlah layanan aktif
        $totalLayananAktif = $layananAktif->count();

        // Mengambil kategori aktif
        $kategoriAktif = KategoriLayanan::where(
            'aktif',
            true
        )
            ->orderBy('nama_kategori')
            ->get();

        // Total pesanan
        $totalPesanan = Pesanan::count();

        // Pesanan aktif
        $pesananAktif = Pesanan::whereNotIn('status', [
            'selesai',
            'dibatalkan',
        ])->count();

        // Pesanan selesai
        $pesananSelesai = Pesanan::where(
            'status',
            'selesai'
        )->count();

        // Pesanan dibatalkan
        $pesananBatal = Pesanan::where(
            'status',
            'dibatalkan'
        )->count();

        // Antrean aktif
        $antreanAktif = Antrean::whereIn('status', [
            'menunggu',
            'diproses',
        ])->count();

        // Total pendapatan lunas
        $totalPendapatan = Pembayaran::where(
            'status',
            'lunas'
        )
            ->whereHas('tagihan', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->sum('nominal');

        // Lima pesanan terbaru
        $pesananTerbaru = Pesanan::with([
            'pelanggan.user',
            'tagihan.pembayaran',
            'antrean',
        ])
            ->orderByDesc('tanggal_pesanan')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Mengirim seluruh data ke Blade Admin
        return view('admin.dashboard', compact(
            'user',
            'totalPelanggan',
            'totalKategori',
            'totalLayanan',
            'totalLayananAktif',
            'layananAktif',
            'kategoriAktif',
            'totalPesanan',
            'pesananAktif',
            'pesananSelesai',
            'pesananBatal',
            'antreanAktif',
            'totalPendapatan',
            'pesananTerbaru'
        ));
    }

    // ==========================================
    // DASHBOARD PELANGGAN
    // ==========================================

    public function pelanggan(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User &&
            $user->isPelanggan() &&
            $user->aktif,
            403
        );

        // Profil pelanggan yang sedang login
        $pelanggan = $user->pelanggan;

        abort_unless(
            $pelanggan !== null,
            403,
            'Profil pelanggan tidak tersedia.'
        );

        // Total pesanan pelanggan
        $totalPesanan = $pelanggan->pesanan()
            ->count();

        // Pesanan aktif
        $pesananAktif = $pelanggan->pesanan()
            ->whereNotIn('status', [
                'selesai',
                'dibatalkan',
            ])
            ->count();

        // Pesanan selesai
        $pesananSelesai = $pelanggan->pesanan()
            ->where('status', 'selesai')
            ->count();

        // Pesanan dibatalkan
        $pesananBatal = $pelanggan->pesanan()
            ->where('status', 'dibatalkan')
            ->count();

        // Lima pesanan terbaru milik pelanggan
        $pesananTerbaru = $pelanggan->pesanan()
            ->with([
                'tagihan.pembayaran',
                'antrean',
            ])
            ->orderByDesc('tanggal_pesanan')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Katalog layanan aktif
        $layananAktif = Layanan::with('kategori')
            ->where('aktif', true)
            ->whereHas('kategori', function ($query) {
                $query->where('aktif', true);
            })
            ->orderBy('nama')
            ->get();

        // Mengirim data ke Blade Pelanggan
        return view('pelanggan.dashboard', compact(
            'user',
            'pelanggan',
            'totalPesanan',
            'pesananAktif',
            'pesananSelesai',
            'pesananBatal',
            'pesananTerbaru',
            'layananAktif'
        ));
    }
}
