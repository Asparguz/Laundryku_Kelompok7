<?php

use Illuminate\Support\Facades\Route;

// AUTHENTICATION & DASHBOARD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// MASTER DATA
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LayananController;

// TRANSAKSI T1 - T5
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AntarJemputController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\AntreanController;
use App\Http\Controllers\PembayaranController;

// PROFIL & LAPORAN
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LaporanController;


// ==========================================
// GUEST - HALAMAN PUBLIK
// ==========================================

Route::get('/', [
    DashboardController::class,
    'home'
])->name('home');


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    // ==================================
    // LOGIN KHUSUS PELANGGAN
    // ==================================

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])
        ->middleware('throttle:5,1')
        ->name('login.process');


    // ==================================
    // LOGIN KHUSUS ADMIN
    // ==================================

    Route::get('/admin/login', [
        AuthController::class,
        'showAdminLogin'
    ])->name('admin.login');

    Route::post('/admin/login', [
        AuthController::class,
        'adminLogin'
    ])
        ->middleware('throttle:5,1')
        ->name('admin.login.process');


    // ==================================
    // REGISTRASI PELANGGAN
    // ==================================

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])
        ->middleware('throttle:5,1')
        ->name('register.process');

});


// ==========================================
// USER YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Redirect dashboard berdasarkan role
    Route::get('/dashboard', [
        AuthController::class,
        'dashboard'
    ])->name('dashboard');

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

});


// ==========================================
// ROUTING KHUSUS ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {


        // ==================================
        // DASHBOARD ADMIN
        // ==================================

        Route::get('/dashboard', [
            DashboardController::class,
            'admin'
        ])->name('dashboard');


        // ==================================
        // M1 - MASTER DATA PELANGGAN
        // ==================================

        Route::resource(
            'pelanggan',
            PelangganController::class
        )->parameters([
            'pelanggan' => 'pelanggan'
        ]);


        // ==================================
        // M2 - MASTER DATA LAYANAN
        // ==================================

        Route::resource(
            'layanan',
            LayananController::class
        )
            ->except(['show'])
            ->parameters([
                'layanan' => 'layanan'
            ]);


        // ==================================
        // M3 - MASTER KATEGORI LAYANAN
        // ==================================

        Route::resource(
            'kategori',
            KategoriController::class
        )
            ->except(['show'])
            ->parameters([
                'kategori' => 'kategori'
            ]);


        // ==================================
        // T1 - PEMESANAN LAUNDRY
        // ==================================

        // Daftar pesanan
        Route::get('/pesanan', [
            PesananController::class,
            'index'
        ])->name('pesanan.index');

        // Form pemesanan baru
        Route::get('/pesanan/create', [
            PesananController::class,
            'create'
        ])->name('pesanan.create');

        // Simpan pesanan
        Route::post('/pesanan', [
            PesananController::class,
            'store'
        ])->name('pesanan.store');

        // Detail pesanan
        Route::get('/pesanan/{pesanan}', [
            PesananController::class,
            'show'
        ])->name('pesanan.show');

        // Konfirmasi pesanan
        Route::patch(
            '/pesanan/{pesanan}/konfirmasi',
            [
                PesananController::class,
                'konfirmasi'
            ]
        )->name('pesanan.konfirmasi');

        // Batalkan pesanan
        Route::patch(
            '/pesanan/{pesanan}/batal',
            [
                PesananController::class,
                'batal'
            ]
        )->name('pesanan.batal');


        // ==================================
        // T2 - ANTAR JEMPUT LAUNDRY
        // ==================================

        // Daftar antar jemput
        Route::get('/antar-jemput', [
            AntarJemputController::class,
            'index'
        ])->name('antar-jemput.index');

        // Detail antar jemput
        Route::get(
            '/antar-jemput/{antarJemput}',
            [
                AntarJemputController::class,
                'show'
            ]
        )->name('antar-jemput.show');

        // Perbarui status antar jemput
        Route::patch(
            '/antar-jemput/{antarJemput}/status',
            [
                AntarJemputController::class,
                'updateStatus'
            ]
        )->name('antar-jemput.status');

        // Ubah jadwal dan alamat antar jemput
        Route::patch(
            '/antar-jemput/{antarJemput}/jadwal',
            [
                AntarJemputController::class,
                'ubahJadwal'
            ]
        )->name('antar-jemput.jadwal');


        // ==================================
        // T3 - PENIMBANGAN DAN TAGIHAN
        // ==================================

        // Daftar penimbangan dan tagihan
        Route::get('/tagihan', [
            TagihanController::class,
            'index'
        ])->name('tagihan.index');

        // Form penimbangan
        Route::get(
            '/tagihan/{pesanan}/timbang',
            [
                TagihanController::class,
                'timbang'
            ]
        )->name('tagihan.timbang');

        // Simpan penimbangan dan tagihan
        Route::post(
            '/tagihan/{pesanan}/timbang',
            [
                TagihanController::class,
                'store'
            ]
        )->name('tagihan.store');

        // Detail tagihan
        Route::get('/tagihan/{pesanan}', [
            TagihanController::class,
            'show'
        ])->name('tagihan.show');


        // ==================================
        // T4 - ANTREAN DAN PROSES LAUNDRY
        // ==================================

        // Daftar antrean
        Route::get('/antrean', [
            AntreanController::class,
            'index'
        ])->name('antrean.index');

        // Detail antrean
        Route::get('/antrean/{antrean}', [
            AntreanController::class,
            'show'
        ])->name('antrean.show');

        // Mulai atau selesaikan pengerjaan
        Route::patch(
            '/antrean/{antrean}/status',
            [
                AntreanController::class,
                'updateStatus'
            ]
        )->name('antrean.status');


        // ==================================
        // T5 - PEMBAYARAN LAUNDRY
        // ==================================

        // Daftar pembayaran
        Route::get('/pembayaran', [
            PembayaranController::class,
            'index'
        ])->name('pembayaran.index');

        // Detail pembayaran
        Route::get('/pembayaran/{pesanan}', [
            PembayaranController::class,
            'show'
        ])->name('pembayaran.show');

        // Pembayaran tunai oleh Admin
        Route::post(
            '/pembayaran/{pesanan}/tunai',
            [
                PembayaranController::class,
                'tunai'
            ]
        )->name('pembayaran.tunai');

        // Verifikasi transfer atau QRIS
        Route::patch(
            '/pembayaran/{pembayaran}/verifikasi',
            [
                PembayaranController::class,
                'verifikasi'
            ]
        )->name('pembayaran.verifikasi');

        // Unduh bukti pembayaran
        Route::get(
            '/pembayaran/{pembayaran}/bukti',
            [
                PembayaranController::class,
                'bukti'
            ]
        )->name('pembayaran.bukti');

        // Penyelesaian pesanan ambil sendiri
        Route::patch(
            '/pesanan/{pesanan}/selesai',
            [
                PembayaranController::class,
                'selesai'
            ]
        )->name('pesanan.selesai');


        // ==================================
        // LAPORAN TRANSAKSI ADMIN
        // ==================================

        Route::get('/laporan', [
            LaporanController::class,
            'index'
        ])->name('laporan.index');

        // Cetak laporan dan simpan PDF
        Route::get('/laporan/cetak', [
            LaporanController::class,
            'cetak'
        ])->name('laporan.cetak');


    });


// ==========================================
// ROUTING KHUSUS PELANGGAN
// ==========================================

Route::prefix('pelanggan')
    ->name('pelanggan.')
    ->middleware(['auth', 'role:pelanggan'])
    ->group(function () {


        // ==================================
        // DASHBOARD PELANGGAN
        // ==================================

        Route::get('/dashboard', [
            DashboardController::class,
            'pelanggan'
        ])->name('dashboard');


        // ==================================
        // T1 - PEMESANAN LAUNDRY
        // ==================================

        // Daftar pesanan pelanggan
        Route::get('/pesanan', [
            PesananController::class,
            'index'
        ])->name('pesanan.index');

        // Form pemesanan baru
        Route::get('/pesanan/create', [
            PesananController::class,
            'create'
        ])->name('pesanan.create');

        // Simpan pesanan
        Route::post('/pesanan', [
            PesananController::class,
            'store'
        ])->name('pesanan.store');

        // Detail dan tracking pesanan
        Route::get('/pesanan/{pesanan}', [
            PesananController::class,
            'show'
        ])->name('pesanan.show');

        // Batalkan pesanan
        Route::patch(
            '/pesanan/{pesanan}/batal',
            [
                PesananController::class,
                'batal'
            ]
        )->name('pesanan.batal');


        // ==================================
        // T2 - ANTAR JEMPUT LAUNDRY
        // ==================================

        // Daftar antar jemput pelanggan
        Route::get('/antar-jemput', [
            AntarJemputController::class,
            'index'
        ])->name('antar-jemput.index');

        // Detail antar jemput
        Route::get(
            '/antar-jemput/{antarJemput}',
            [
                AntarJemputController::class,
                'show'
            ]
        )->name('antar-jemput.show');

        // Ubah jadwal dan alamat
        Route::patch(
            '/antar-jemput/{antarJemput}/jadwal',
            [
                AntarJemputController::class,
                'ubahJadwal'
            ]
        )->name('antar-jemput.jadwal');


        // ==================================
        // T3 - PENIMBANGAN DAN TAGIHAN
        // ==================================

        // Daftar tagihan pelanggan
        Route::get('/tagihan', [
            TagihanController::class,
            'index'
        ])->name('tagihan.index');

        // Detail tagihan dan hasil penimbangan
        Route::get('/tagihan/{pesanan}', [
            TagihanController::class,
            'show'
        ])->name('tagihan.show');

        // Menyetujui atau menolak tagihan
        Route::patch(
            '/tagihan/{pesanan}/konfirmasi',
            [
                TagihanController::class,
                'konfirmasi'
            ]
        )->name('tagihan.konfirmasi');


        // ==================================
        // T4 - ANTREAN DAN PROSES LAUNDRY
        // ==================================

        // Daftar antrean pelanggan
        Route::get('/antrean', [
            AntreanController::class,
            'index'
        ])->name('antrean.index');

        // Detail dan progres pengerjaan
        Route::get('/antrean/{antrean}', [
            AntreanController::class,
            'show'
        ])->name('antrean.show');


        // ==================================
        // T5 - PEMBAYARAN LAUNDRY
        // ==================================

        // Daftar pembayaran pelanggan
        Route::get('/pembayaran', [
            PembayaranController::class,
            'index'
        ])->name('pembayaran.index');

        // Detail pembayaran
        Route::get('/pembayaran/{pesanan}', [
            PembayaranController::class,
            'show'
        ])->name('pembayaran.show');

        // Pengajuan pembayaran transfer / QRIS
        Route::post('/pembayaran/{pesanan}', [
            PembayaranController::class,
            'store'
        ])->name('pembayaran.store');

        // Unduh bukti pembayaran
        Route::get(
            '/pembayaran/{pembayaran}/bukti',
            [
                PembayaranController::class,
                'bukti'
            ]
        )->name('pembayaran.bukti');


        // ==================================
        // PROFIL PELANGGAN
        // ==================================

        // Halaman profil pelanggan
        Route::get('/profil', [
            ProfilController::class,
            'index'
        ])->name('profil.index');

        // Form edit profil
        Route::get('/profil/edit', [
            ProfilController::class,
            'edit'
        ])->name('profil.edit');

        // Simpan perubahan profil
        Route::patch('/profil', [
            ProfilController::class,
            'update'
        ])->name('profil.update');

        // Form ganti password
        Route::get('/profil/password', [
            ProfilController::class,
            'password'
        ])->name('profil.password');

        // Simpan password baru
        Route::patch('/profil/password', [
            ProfilController::class,
            'updatePassword'
        ])
            ->middleware('throttle:5,1')
            ->name('profil.password.update');


    });
