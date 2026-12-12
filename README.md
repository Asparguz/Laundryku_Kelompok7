<div align="center">

# LaundryKu

**Sistem Informasi Manajemen Operasional dan Layanan Laundry**

Project Ujian Akhir Semester — Kelompok 7  
Pengembangan Perangkat Lunak Web (Framework) (Praktikum)  
D4 Teknik Informatika · Fakultas Vokasi · Universitas Airlangga · 2026

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?logo=postgresql&logoColor=white)

[Instalasi](#8-instalasi-dan-menjalankan-aplikasi) · [Akun Demo](#9-akun-seeder) · [ERD](#6-entity-relationship-diagram-erd) · [Laporan UAS](#12-dokumentasi)

</div>

---

## 1. Deskripsi Aplikasi

LaundryKu adalah aplikasi berbasis web yang membantu pengelola laundry dan pelanggan menjalankan proses layanan secara terintegrasi. Sistem menggantikan pencatatan manual dengan pemesanan online, penjemputan dan pengantaran, penimbangan aktual, persetujuan tagihan, antrean pengerjaan, verifikasi pembayaran, serta laporan transaksi.

Aplikasi dibangun menggunakan Laravel dengan arsitektur Model-View-Controller (MVC), Blade Template Engine, Eloquent ORM, Query Builder, dan PostgreSQL. Pembatasan hak akses diterapkan pada sisi server melalui autentikasi dan middleware berbasis peran (RBAC).

## 2. Anggota Kelompok dan Pembagian Tugas


| Anggota | Nama | NIM | Tanggung jawab utama | Modul |
| --- | --- | --- | --- | --- |
| 1 (Ketua) | Ibra Rahmada An Harist | 434251065 | Repository dan branch Git, autentikasi, RBAC, seeder akun, pengelolaan pelanggan dan pemesanan | M1, T1 |
| 2 | Isvy Ardill Mufidah | 434251048 | Layout Blade, CSS, halaman Guest, dashboard setiap role, pengelolaan layanan dan antar jemput | M2, T2 |
| 3 | Dean Hasiholan Purba | 434251057 | Automated testing, README, ERD, kategori layanan, penimbangan dan tagihan | M3, T3 |
| 4 | Bintani Arina Sabiqo | 434251041 | Laporan dengan Query Builder, review pull request, antrean, pengerjaan laundry dan pembayaran | T4, T5 |

Setiap penanggung jawab menangani migration, model, controller, routing, validasi, tampilan, serta pengujian modul masing-masing. Integrasi antarmodul dilakukan melalui kolaborasi tim dan code review. Docker bersifat opsional dan tidak menjadi prasyarat panduan instalasi ini.

## 3. Teknologi dan Arsitektur

| Komponen | Teknologi |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Blade Template Engine, HTML, CSS, JavaScript |
| Database | PostgreSQL 18 |
| Akses data | Eloquent ORM dan Laravel Query Builder |
| Autentikasi dan otorisasi | Laravel Authentication, RoleMiddleware |
| Pengujian | PHPUnit melalui `php artisan test` |
| Pengembangan | Composer, Git, GitHub, VS Code, Laragon/pgAdmin 4 |

```mermaid
flowchart LR
    A[Browser] --> B[Routing]
    B --> C[Middleware]
    C --> D[Controller]
    D --> E[Model / Service]
    E <--> F[(PostgreSQL)]
    D --> G[Blade View / Redirect]
    G --> A
```

Komponen utama:

- `routes/web.php`: definisi rute publik, Admin dan Pelanggan.
- `app/Http/Controllers/`: logika autentikasi, master data, transaksi dan laporan.
- `app/Http/Middleware/RoleMiddleware.php`: pemeriksaan akun aktif dan role pengguna.
- `app/Models/`: model Eloquent dan relasi antartabel.
- `app/Services/`: `StatusPesananService` untuk riwayat status dan `AntreanService` untuk penerbitan nomor antrean.
- `resources/views/`: antarmuka menggunakan layout Blade.
- `database/migrations/` dan `database/seeders/`: struktur basis data dan data awal.
- `tests/Feature/LaundryKuTest.php`: pengujian fitur dan hak akses.

## 4. Pengguna dan Matriks Hak Akses (RBAC)

| Pengguna | Keterangan |
| --- | --- |
| Guest | Pengunjung tanpa login; dapat membaca katalog layanan serta membuka halaman registrasi dan login. |
| Admin (Role 1) | Pengelola operasional; mengelola master data, memproses transaksi, memverifikasi pembayaran dan melihat laporan. |
| Pelanggan (Role 2) | Pengguna terdaftar; membuat pesanan, mengatur jadwal, menyetujui tagihan dan memantau transaksi miliknya sendiri. |

### Matriks hak akses

| Fitur | Guest | Admin | Pelanggan |
| --- | :---: | :---: | :---: |
| Beranda dan katalog aktif | R | R | R |
| Registrasi pelanggan | C | – | – |
| Login sesuai portal | C | – | – |
| Dashboard | – | R | R sendiri |
| M1 — Pelanggan | – | CRUD | R/U profil sendiri |
| M2 — Layanan | R | CRUD | R katalog aktif |
| M3 — Kategori Layanan | R | CRUD | R kategori aktif |
| T1 — Pemesanan Laundry | – | C/R/U | C/R/U sendiri (batal sebelum konfirmasi) |
| T2 — Antar & Jemput | – | R/U | R/U jadwal sendiri |
| T3 — Penimbangan & Tagihan | – | C/R/U | R/U persetujuan sendiri |
| T4 — Antrean & Proses Laundry | – | R/U | R sendiri |
| T5 — Pembayaran | – | C/R/U | C/R/U pengajuan sendiri sesuai status |
| Laporan transaksi dan cetak | – | R | – |
| Logout | – | U | U |

**Keterangan:** C = Create, R = Read, U = Update, D = Delete, – = tidak memiliki akses. Login dan logout dicantumkan sebagai operasi sesi, bukan CRUD tabel master. T2 dibuat melalui pemesanan, sedangkan nomor antrean T4 diterbitkan otomatis ketika tagihan disetujui. Data transaksi pelanggan dibatasi pada kepemilikannya. Pengguna dengan role yang tidak sesuai menerima HTTP 403; Guest dialihkan ke login pada rute terlindungi.

## 5. Modul dan Alur Bisnis

### 5.1 Tiga Data Master

| ID | Data master | Fungsi | Controller |
| --- | --- | --- | --- |
| M1 | Pelanggan | Mengelola akun, nama, email, nomor HP, alamat dan status akun pelanggan. | `PelangganController` |
| M2 | Layanan | Mengelola jenis layanan, kategori, tarif, satuan kg/pcs, estimasi jam dan status aktif. | `LayananController` |
| M3 | Kategori Layanan | Mengelompokkan layanan, misalnya Kiloan dan Satuan. | `KategoriController` |

Ketiga master dikelola dengan resource controller, validasi server, pencarian dan pagination. Penghapusan dibatasi jika data telah digunakan pada transaksi atau masih memiliki relasi. Kategori dan Layanan mempunyai relasi one-to-many (`hasMany` / `belongsTo`).

### 5.2 Lima Transaksi

| ID | Transaksi | Proses bisnis | Controller / Service |
| --- | --- | --- | --- |
| T1 | Pemesanan Laundry | Membuat pesanan multi-layanan (header-detail), memilih metode penerimaan/pengembalian, konfirmasi dan pembatalan sebelum konfirmasi. | `PesananController` |
| T2 | Antar & Jemput | Membuat data logistik berdasarkan pilihan pesanan, mengatur jadwal, konfirmasi, perjalanan dan penyelesaian serah terima. | `AntarJemputController` |
| T3 | Penimbangan & Tagihan | Admin memasukkan berat/jumlah aktual dan membuat tagihan; pelanggan menyetujui atau menolak tagihan. | `TagihanController` |
| T4 | Antrean & Proses Laundry | Menerbitkan nomor antrean otomatis setelah persetujuan tagihan, memperbarui progres pengerjaan sampai siap diserahkan. | `AntreanController`, `AntreanService` |
| T5 | Pembayaran | Pembayaran tunai atau pengajuan transfer/QRIS, verifikasi Admin, bukti pembayaran dan penyelesaian pesanan. | `PembayaranController` |

### 5.3 Alur transaksi

```mermaid
flowchart TD
    A[T1 - Buat pesanan] --> B[Admin konfirmasi]
    B --> C{Metode penerimaan}
    C -->|Jemput| D[T2 - Penjemputan]
    C -->|Datang langsung| E[T3 - Penimbangan dan tagihan]
    D --> E
    E --> F{Pelanggan setuju?}
    F -->|Tolak| E
    F -->|Setuju| G[Nomor antrean otomatis]
    G --> H[T4 - Pengerjaan laundry]
    H --> I[Siap diserahkan]
    I --> J{Metode pengembalian}
    J -->|Ambil sendiri| K[Serah terima setelah lunas]
    J -->|Antar| L[T2 - Pengantaran, selesai setelah lunas]
    P[T5 - Pembayaran dan verifikasi] --> K
    P --> L
    F -->|Setuju| P
    K --> M[Pesanan selesai]
    L --> M
```

Pembayaran dapat diproses setelah tagihan disetujui sesuai metode dan aturan status. Diagram menunjukkan syarat pelunasan sebelum penyelesaian pesanan, bukan kewajiban menunggu pengerjaan selesai untuk setiap metode pembayaran.

**Integrasi transaksi:** T1 menggunakan `DB::transaction()` untuk menyimpan header dan detail secara atomik. Nama dan tarif layanan disalin ke detail pesanan sebagai snapshot harga. T2 menyelesaikan penjemputan dan mengubah status pesanan menjadi menunggu penimbangan. T3 menghubungkan persetujuan pelanggan dengan penerbitan antrean T4. T5 mencatat pelunasan sebelum penyelesaian serah terima. `StatusPesananService` mencatat perubahan dalam `riwayat_status`.

### 5.4 Laporan dengan Query Builder

Admin dapat memfilter laporan menurut periode, status pesanan dan metode pembayaran, melihat ringkasan transaksi, pendapatan per metode, pendapatan harian, layanan terlaris, serta mencetak laporan.

Contoh potongan `LaporanController::ambilData()` (laporan UAS bagian 6.5):

```php
$queryPendapatan = DB::table('pembayaran as b')
    ->join('tagihan as t', 't.id', '=', 'b.tagihan_id')
    ->join('pesanan as p', 'p.id', '=', 't.pesanan_id')
    ->where('b.status', 'lunas')
    ->where('t.status', 'disetujui')
    ->where('b.tanggal_pembayaran', '>=', $awal)
    ->where('b.tanggal_pembayaran', '<', $akhir);

$pendapatanMetode = (clone $queryPendapatan)
    ->select('b.metode_pembayaran')
    ->selectRaw('COUNT(b.id) as jumlah_transaksi')
    ->selectRaw('SUM(b.nominal) as total_pendapatan')
    ->groupBy('b.metode_pembayaran')
    ->orderByDesc('total_pendapatan')
    ->get();
```

`join()` menghubungkan tabel transaksi, `COUNT()` menghitung jumlah pembayaran, `SUM()` menjumlahkan nominal, dan `groupBy()` mengelompokkan hasil berdasarkan metode pembayaran. Pendapatan dihitung dari pembayaran lunas, bukan semua tagihan.

## 6. Entity Relationship Diagram (ERD)

Database utama: `db_laundryku`.

[**Lihat ERD LaundryKu di Google Drive**](https://drive.google.com/drive/folders/13JXgvDwf1wzLzdN4ZYgDO1_jJ00pu_Ip)

ERD tersedia di folder Google Drive bersama laporan UAS. Struktur detail kolom dan constraint mengikuti migration aplikasi; apabila terdapat perbedaan dengan gambar ERD, gunakan migration sebagai acuan implementasi.

| Tabel | Fungsi dan relasi utama |
| --- | --- |
| `roles` | Peran Admin dan Pelanggan; satu role memiliki banyak users. |
| `users` | Akun pengguna; `role_id` merujuk ke roles. |
| `pelanggan` | Profil pelanggan; `user_id` unik, relasi one-to-one dengan users. |
| `kategori_layanan` | Master kategori; satu kategori memiliki banyak layanan. |
| `layanan` | Master layanan; `kategori_layanan_id` merujuk ke kategori_layanan. |
| `pesanan` | Header pesanan; terhubung dengan pelanggan dan user pembuat. |
| `detail_pesanan` | Detail layanan; terhubung dengan pesanan dan layanan. |
| `antar_jemput` | Jadwal, biaya dan status logistik; terhubung dengan pesanan, pelanggan dan user terkait. |
| `tagihan` | Rincian biaya dan persetujuan; satu pesanan memiliki maksimal satu tagihan. |
| `antrean` | Nomor urut serta status pengerjaan; satu pesanan memiliki maksimal satu antrean. |
| `riwayat_status` | Audit trail perubahan status pesanan dan user yang mengubah. |
| `pembayaran` | Catatan pelunasan dan verifikasi; terhubung dengan tagihan dan user terkait. |

## 7. Keamanan dan Integritas Data

- Role tersimpan pada tabel `roles` dan berelasi dengan `users`; akses dibatasi melalui middleware di server.
- Password akun disimpan dalam bentuk hash; formulir menggunakan CSRF dan validasi server.
- Login Admin dan Pelanggan menggunakan portal terpisah dengan pembatasan percobaan login.
- Primary key, foreign key, unique constraint dan pemeriksaan penghapusan menjaga integritas data.
- `DB::transaction()` dan `lockForUpdate()` digunakan pada proses yang membutuhkan konsistensi perubahan data.
- Bukti transfer/QRIS disimpan melalui disk privat dan diakses melalui pemeriksaan hak akses controller. Transfer dan QRIS merupakan alur demo dengan verifikasi manual, bukan integrasi payment gateway aktif.

## 8. Instalasi dan Menjalankan Aplikasi

Panduan berikut menggunakan Windows PowerShell. Pastikan Git, PHP 8.3 yang kompatibel dengan project, Composer, PostgreSQL dan ekstensi PHP `pdo_pgsql` tersedia. Node.js/npm diperlukan apabila project menggunakan aset Vite.

### 8.1 Clone repository dan instal dependensi

```powershell
git clone https://github.com/Asparguz/PPLW_UAS_Kelompok7.git
cd PPLW_UAS_Kelompok7
composer install
```

Jika project sudah tersedia dari ZIP, cukup buka folder project yang berisi `artisan` dan `composer.json`, lalu jalankan `composer install`.

### 8.2 Buat konfigurasi lokal

Jika `.env` belum ada, jalankan:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buka pgAdmin 4, sambungkan ke server PostgreSQL, lalu buat database kosong bernama `db_laundryku`. Dapat dibuat melalui **Databases → Create → Database** atau Query Tool pada database `postgres`:

```sql
CREATE DATABASE db_laundryku;
```

Sesuaikan konfigurasi berikut pada file `.env` lokal:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_laundryku
DB_USERNAME=postgres
DB_PASSWORD="GANTI_DENGAN_PASSWORD_POSTGRESQL_LOKAL"

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Ganti placeholder dengan password PostgreSQL milik masing-masing pengguna. Jangan menyalin password anggota lain. Pertahankan `APP_KEY` yang dihasilkan oleh `key:generate`.

### 8.3 Migration dan Seeder

```powershell
php artisan optimize:clear
php artisan migrate --seed
php artisan migrate:status
```

Seeder mengisi role, akun demo, profil pelanggan, kategori dan layanan awal. Jalankan pada database baru atau database yang memang disiapkan untuk project. Jangan menggunakan `migrate:fresh` pada database yang berisi transaksi penting.

### 8.4 Jalankan aplikasi

Jika template project menggunakan `@vite`, instal dan build aset terlebih dahulu:

```powershell
npm install
npm run build
```

Kemudian jalankan server Laravel:

```powershell
php artisan serve
```

| Halaman | URL lokal |
| --- | --- |
| Beranda Guest | <http://127.0.0.1:8000/> |
| Registrasi pelanggan | <http://127.0.0.1:8000/register> |
| Login Pelanggan | <http://127.0.0.1:8000/login> |
| Login Admin | <http://127.0.0.1:8000/admin/login> |
| Dashboard Admin | <http://127.0.0.1:8000/admin/dashboard> |
| Dashboard Pelanggan | <http://127.0.0.1:8000/pelanggan/dashboard> |
| Laporan Admin | <http://127.0.0.1:8000/admin/laporan> |

## 9. Akun Seeder

Akun berikut merupakan akun demo lokal untuk pengujian dan presentasi UAS, bukan akun produksi atau kredensial PostgreSQL.

| Role | Email | Password demo | Portal |
| --- | --- | --- | --- |
| Admin | `admin@laundryku.test` | `LaundryDemo123!` | `/admin/login` |
| Pelanggan | `pelanggan@laundryku.test` | `LaundryDemo123!` | `/login` |

Apabila akun tidak tersedia, pastikan database yang digunakan benar dan jalankan seeder pada database project yang sesuai. Gunakan akun demo hanya untuk lingkungan lokal.

## 10. Pengujian Sistem

### 10.1 Automated testing

Gunakan database terpisah agar pengujian tidak mengubah data operasional utama.

1. Buat database kosong `db_laundryku_testing` di PostgreSQL.
2. Jika belum ada, salin konfigurasi lokal: `Copy-Item .env .env.testing`.
3. Ubah nilai berikut pada `.env.testing`. Pertahankan APP_KEY serta kredensial lokal yang benar.

```dotenv
APP_ENV=testing
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_laundryku_testing
DB_USERNAME=postgres
DB_PASSWORD="GANTI_DENGAN_PASSWORD_POSTGRESQL_LOKAL"
SESSION_DRIVER=array
CACHE_STORE=array
QUEUE_CONNECTION=sync
```

Pastikan `phpunit.xml` menggunakan PostgreSQL dan database `db_laundryku_testing`, bukan SQLite atau database utama.

```xml
<env name="APP_ENV" value="testing" force="true"/>
<env name="DB_CONNECTION" value="pgsql" force="true"/>
<env name="DB_DATABASE" value="db_laundryku_testing" force="true"/>
```

Potongan XML tersebut ditempatkan di dalam elemen `<php>` yang sudah ada; jangan membuat duplikat konfigurasi.

```powershell
php artisan optimize:clear
php artisan migrate --seed --env=testing
php artisan test --filter=LaundryKuTest
```

File pengujian: `tests/Feature/LaundryKuTest.php`.

Cakupan pengujian otomatis meliputi akses halaman publik, login kedua role, penolakan kredensial/portal yang tidak sesuai, akses dashboard, pembatasan lintas role, akses halaman master dan transaksi, laporan serta logout. Pengujian akses halaman tidak sama dengan pengujian otomatis seluruh proses bisnis.

### 10.2 Skenario demo dan pengujian manual

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Login Admin dan Pelanggan pada portal masing-masing | Dashboard sesuai role ditampilkan. |
| Pelanggan membuka URL khusus Admin | Akses ditolak (403). |
| Tambah, cari, edit dan hapus master data | Data tersimpan/berubah sesuai validasi; penghapusan data terpakai ditolak. |
| Buat pesanan multi-layanan | Header dan detail tersimpan bersama. |
| Selesaikan penjemputan | Pesanan menjadi menunggu penimbangan. |
| Setujui atau tolak tagihan | Nomor antrean terbit atau pesanan kembali ke penimbangan. |
| Proses antrean sampai selesai | Pesanan menjadi siap diserahkan. |
| Pembayaran dan serah terima | Pelunasan tercatat; pesanan selesai setelah syarat terpenuhi. |
| Filter laporan dan cetak | Ringkasan dan pendapatan ditampilkan sesuai periode dan filter. |

## 11. Troubleshooting dan Keamanan Repository

| Kendala | Pemeriksaan |
| --- | --- |
| `could not find driver` | Aktifkan `pdo_pgsql` dan `pgsql` pada PHP yang digunakan CLI. Periksa dengan `php -m`. |
| PostgreSQL gagal terhubung | Pastikan server berjalan, host/port/database benar dan password lokal sesuai. |
| Registrasi/login gagal atau tabel kosong | Cek `php artisan migrate:status`, jalankan seeder yang sesuai dan pastikan database aktif adalah `db_laundryku`. |
| Perubahan `.env` belum terbaca | Jalankan `php artisan optimize:clear`. |
| `No application encryption key` | Jalankan `php artisan key:generate` pada instalasi lokal baru. |
| Pengujian mengarah ke database utama | Hentikan pengujian, periksa `.env.testing` dan `phpunit.xml`, lalu pastikan nama database testing benar. |

Pastikan `.gitignore` memuat konfigurasi lokal berikut:

```gitignore
.env
.env.*
!.env.example
!.env.testing.example
```

Jangan upload `.env`, `.env.testing`, password PostgreSQL, APP_KEY, atau bukti pembayaran pribadi. File contoh hanya boleh berisi placeholder. Jika file rahasia sudah terlanjur dilacak Git, `.gitignore` saja tidak cukup: hapus dari tracking, ganti kredensial yang bocor, dan koordinasikan pembersihan riwayat dengan pemilik repository. Jangan menimpa konfigurasi lokal anggota lain ketika menyinkronkan project.

## 12. Dokumentasi

| Dokumen | Akses |
| --- | --- |
| ERD LaundryKu | [Lihat ERD di Google Drive](https://drive.google.com/drive/folders/13JXgvDwf1wzLzdN4ZYgDO1_jJ00pu_Ip) |
| Laporan UAS LaundryKu Kelompok 7 | [Buka / unduh laporan PDF di Google Drive](https://drive.google.com/drive/folders/13JXgvDwf1wzLzdN4ZYgDO1_jJ00pu_Ip) |
| Repository GitHub | [Asparguz/PPLW_UAS_Kelompok7](https://github.com/Asparguz/PPLW_UAS_Kelompok7) |

Laporan UAS memuat konsep sistem, pengguna dan RBAC, matriks akses, konsep CRUD, arsitektur, penjelasan kode utama, perancangan database, screenshot antarmuka serta kesimpulan.


---

<div align="center">

**LaundryKu — Kelompok 7**  
D4 Teknik Informatika · Universitas Airlangga · 2026

</div>
