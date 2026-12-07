<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaundryKuTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan pengujian tidak menggunakan
        // database utama LaundryKu.

        $this->assertSame(
            'testing',
            app()->environment()
        );

        $this->assertSame(
            'pgsql',
            config('database.default')
        );

        $this->assertSame(
            'db_laundryku_testing',
            DB::selectOne(
                'select current_database()'
            )->current_database
        );
    }

    private function akunAdmin(): User
    {
        return User::where(
            'email',
            'admin@laundryku.test'
        )->firstOrFail();
    }

    private function akunPelanggan(): User
    {
        return User::where(
            'email',
            'pelanggan@laundryku.test'
        )->firstOrFail();
    }


    // ======================================
    // TEST 01 - HALAMAN BERANDA
    // ======================================

    public function test_halaman_beranda_dapat_diakses(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 02 - HALAMAN LOGIN PELANGGAN
    // ======================================

    public function test_halaman_login_pelanggan(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 03 - HALAMAN LOGIN ADMIN
    // ======================================

    public function test_halaman_login_admin(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 04 - HALAMAN REGISTRASI
    // ======================================

    public function test_halaman_registrasi(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 05 - LOGIN ADMIN
    // ======================================

    public function test_admin_berhasil_login(): void
    {
        $response = $this->post(
            route('admin.login.process'),
            [
                'email' => 'admin@laundryku.test',
                'password' => 'LaundryDemo123!',
            ]
        );

        $response->assertRedirect(
            route('admin.dashboard')
        );

        $this->assertAuthenticatedAs(
            $this->akunAdmin()
        );
    }


    // ======================================
    // TEST 06 - LOGIN PELANGGAN
    // ======================================

    public function test_pelanggan_berhasil_login(): void
    {
        $response = $this->post(
            route('login.process'),
            [
                'email' => 'pelanggan@laundryku.test',
                'password' => 'LaundryDemo123!',
            ]
        );

        $response->assertRedirect(
            route('pelanggan.dashboard')
        );

        $this->assertAuthenticatedAs(
            $this->akunPelanggan()
        );
    }


    // ======================================
    // TEST 07 - PASSWORD SALAH
    // ======================================

    public function test_password_salah_ditolak(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login.process'), [
                'email' => 'pelanggan@laundryku.test',
                'password' => 'PasswordSalah',
            ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }


    // ======================================
    // TEST 08 - ADMIN SALAH HALAMAN LOGIN
    // ======================================

    public function test_admin_ditolak_di_login_pelanggan(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login.process'), [
                'email' => 'admin@laundryku.test',
                'password' => 'LaundryDemo123!',
            ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }


    // ======================================
    // TEST 09 - PELANGGAN SALAH HALAMAN LOGIN
    // ======================================

    public function test_pelanggan_ditolak_di_login_admin(): void
    {
        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.process'), [
                'email' => 'pelanggan@laundryku.test',
                'password' => 'LaundryDemo123!',
            ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }


    // ======================================
    // TEST 10 - GUEST DILARANG AKSES ADMIN
    // ======================================

    public function test_guest_tidak_bisa_akses_admin(): void
    {
        $response = $this->get(
            route('admin.dashboard')
        );

        $response->assertStatus(302);
    }


    // ======================================
    // TEST 11 - GUEST DILARANG AKSES PELANGGAN
    // ======================================

    public function test_guest_tidak_bisa_akses_pelanggan(): void
    {
        $response = $this->get(
            route('pelanggan.dashboard')
        );

        $response->assertStatus(302);
    }


    // ======================================
    // TEST 12 - DASHBOARD ADMIN
    // ======================================

    public function test_admin_dapat_akses_dashboard(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.dashboard'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 13 - DASHBOARD PELANGGAN
    // ======================================

    public function test_pelanggan_dapat_akses_dashboard(): void
    {
        $response = $this->actingAs(
            $this->akunPelanggan()
        )->get(route('pelanggan.dashboard'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 14 - RBAC PELANGGAN
    // ======================================

    public function test_pelanggan_tidak_bisa_akses_admin(): void
    {
        $response = $this->actingAs(
            $this->akunPelanggan()
        )->get(route('admin.dashboard'));

        $response->assertForbidden();
    }


    // ======================================
    // TEST 15 - RBAC ADMIN
    // ======================================

    public function test_admin_tidak_bisa_akses_pelanggan(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('pelanggan.dashboard'));

        $response->assertForbidden();
    }


    // ======================================
    // TEST 16 - MASTER DATA PELANGGAN
    // ======================================

    public function test_admin_dapat_akses_master_pelanggan(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.pelanggan.index'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 17 - MASTER DATA LAYANAN
    // ======================================

    public function test_admin_dapat_akses_master_layanan(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.layanan.index'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 18 - MASTER DATA KATEGORI
    // ======================================

    public function test_admin_dapat_akses_master_kategori(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.kategori.index'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 19 - TRANSAKSI ADMIN
    // ======================================

    public function test_admin_dapat_akses_transaksi(): void
    {
        $this->actingAs($this->akunAdmin());

        $routes = [
            'admin.pesanan.index',
            'admin.antar-jemput.index',
            'admin.tagihan.index',
            'admin.antrean.index',
            'admin.pembayaran.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertStatus(200);
        }
    }


    // ======================================
    // TEST 20 - TRANSAKSI PELANGGAN
    // ======================================

    public function test_pelanggan_dapat_akses_transaksi(): void
    {
        $this->actingAs($this->akunPelanggan());

        $routes = [
            'pelanggan.pesanan.index',
            'pelanggan.antar-jemput.index',
            'pelanggan.tagihan.index',
            'pelanggan.antrean.index',
            'pelanggan.pembayaran.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertStatus(200);
        }
    }


    // ======================================
    // TEST 21 - PROFIL PELANGGAN
    // ======================================

    public function test_pelanggan_dapat_akses_profil(): void
    {
        $response = $this->actingAs(
            $this->akunPelanggan()
        )->get(route('pelanggan.profil.index'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 22 - LAPORAN ADMIN
    // ======================================

    public function test_admin_dapat_akses_laporan(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.laporan.index'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 23 - CETAK LAPORAN
    // ======================================

    public function test_admin_dapat_cetak_laporan(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->get(route('admin.laporan.cetak'));

        $response->assertStatus(200);
    }


    // ======================================
    // TEST 24 - KEAMANAN LAPORAN
    // ======================================

    public function test_pelanggan_tidak_bisa_akses_laporan(): void
    {
        $response = $this->actingAs(
            $this->akunPelanggan()
        )->get(route('admin.laporan.index'));

        $response->assertForbidden();
    }


    // ======================================
    // TEST 25 - LOGOUT ADMIN
    // ======================================

    public function test_admin_berhasil_logout(): void
    {
        $response = $this->actingAs(
            $this->akunAdmin()
        )->post(route('logout'));

        $response->assertRedirect(
            route('admin.login')
        );

        $this->assertGuest();
    }


    // ======================================
    // TEST 26 - LOGOUT PELANGGAN
    // ======================================

    public function test_pelanggan_berhasil_logout(): void
    {
        $response = $this->actingAs(
            $this->akunPelanggan()
        )->post(route('logout'));

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }
}
