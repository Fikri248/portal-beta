# Portal TAT — BNNP Jawa Timur

Aplikasi web pencatatan, pengelolaan, dan pelaporan Register Tim Asesmen Terpadu (TAT) untuk lingkungan BNN Provinsi Jawa Timur dan 18 BNN Kabupaten/Kota (BNNK).

---

## Ringkasan Fitur

- **Dashboard Statistik** (`/dashboard`): Ringkasan jumlah berkas (Total, Final, Draft, Arsip, Bulan Ini) serta grafik statistik asesmen menggunakan Chart.js yang otomatis menyesuaikan cakupan peran pengguna.
- **Manajemen Register TAT** (`/register-tat`): Siklus lengkap berkas TAT meliputi **Final**, **Draft** (`/register-tat/draft`), dan **Arsip / Soft Delete** (`/register-tat/arsip`) beserta fitur pemulihan (`restore`), penomoran otomatis per BNNK/bulan/tahun (`TatNumberService`), dan pencatatan multi-item barang bukti narkotika.
- **Penyimpanan Foto Klien Privat** (`/register-tat/{tatRegister}/photo`): Foto klien disimpan di disk `local` (`storage/app/private/tat-client-photos`) dan hanya disajikan melalui controller terautentikasi sesuai hak akses unit kerja.
- **Pencarian Riwayat TAT** (`/register-tat/search`): Pencarian riwayat asesmen berdasarkan NIK atau kombinasi Nama dan Tanggal Lahir untuk mendeteksi klien berulang.
- **Impor Excel Bertahap (Khusus BNNK)** (`/register-tat/import`): Unduh template `.xlsx`, validasi berkas, pratinjau hasil validasi berbasis token terenkripsi, lalu konfirmasi atau pembatalan impor.
- **Laporan & Ekspor** (`/laporan/register-tat`): Rekap berkas berstatus Final dengan filter periode tanggal pelaksanaan, BNNK (untuk BNNP), rekomendasi, pelaksanaan, jenis narkotika, dan pencarian teks, lengkap dengan ekspor **Excel (`.xlsx`)** dan **PDF**.
- **Manajemen Pengguna & Unit BNNK (Khusus BNNP)** (`/users`): Pembuatan akun, pembaruan profil, penambahan satuan kerja BNNK, dan aktivasi/nonaktivasi akun.
- **Audit Log (Khusus BNNP)** (`/audit-logs`): Pencatatan jejak aktivitas perubahan data beserta filter dan halaman detail.
- **Lokalisasi Indonesia**: Penamaan hari, bulan, dan format tanggal aplikasi mengikuti locale `id` dan zona waktu `Asia/Jakarta`.

---

## Matriks Hak Akses

| Modul / Rute | BNNP | BNNK |
|---|---|---|
| Dashboard (`/dashboard`) | Seluruh BNNK | Unit sendiri |
| Register TAT Final, Draft, Arsip (`/register-tat`) | Seluruh BNNK | Unit sendiri |
| Pencarian Riwayat (`/register-tat/search`) | Seluruh BNNK | Unit sendiri |
| Impor Excel (`/register-tat/import`) | Tidak tersedia | Tersedia |
| Laporan & Ekspor Excel/PDF (`/laporan/register-tat`) | Seluruh BNNK (dengan filter BNNK) | Unit sendiri |
| Manajemen User & BNNK (`/users`, `POST /bnnks`) | Tersedia | Tidak tersedia |
| Audit Log (`/audit-logs`) | Tersedia | Tidak tersedia |
| Profil & Ubah Password (`/profile`, `/profile/password`) | Tersedia | Tersedia |

---

## Persyaratan Lingkungan

- **PHP 8.3+** (64-bit)
- **Composer 2**
- **Node.js 22+** dan **npm**
- **MySQL 8+**

Ekstensi PHP yang dibutuhkan oleh Laravel, PhpSpreadsheet, dan DomPDF:

`bcmath`, `ctype`, `dom`, `exif`, `fileinfo`, `filter`, `gd`, `iconv`, `intl`, `libxml`, `mbstring`, `pdo_mysql`, `simplexml`, `xml`, `xmlreader`, `xmlwriter`, `zip`, `zlib`

Verifikasi runtime lokal dengan:

```bash
php -m
composer check-platform-reqs
```

---

## Instalasi Lokal

1. Clone repository dan masuk ke direktori proyek:

```bash
git clone <url-repository>
cd portal-TAT
```

2. Instal dependensi PHP dan JavaScript:

```bash
composer install
npm install
```

3. Salin konfigurasi environment dan buat `APP_KEY`:

```bash
cp .env.example .env
php artisan key:generate
```

4. Sesuaikan kredensial database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada `.env`, pastikan database MySQL sudah dibuat, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

5. Build asset frontend dan jalankan server lokal:

```bash
npm run build
php artisan serve
```

Untuk pengembangan dengan hot reload Vite, queue listener, dan log tail secara bersamaan:

```bash
composer dev
```

### Sinkronisasi Update dari Repository

```bash
git pull origin <branch>
composer install
npm install
php artisan migrate
npm run build
```

Jika terdapat perubahan lokal yang belum di-commit saat `git pull`:

```bash
git stash push -m "perubahan-sementara"
git pull origin <branch>
git stash pop
```

---

## Konfigurasi Environment Utama

| Variabel | Nilai Default / Contoh | Keterangan |
|---|---|---|
| `APP_ENV` | `local` / `production` | Mode environment aplikasi |
| `APP_DEBUG` | `true` / `false` | Wajib `false` di production |
| `APP_URL` | `http://localhost` | URL publik aplikasi (HTTPS di production) |
| `APP_LOCALE` | `id` | Locale utama aplikasi dan format tanggal |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu aplikasi dan PHP |
| `DB_CONNECTION` | `mysql` | Driver database |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | — | Koneksi database MySQL |
| `SESSION_DRIVER` | `database` | Penyimpanan sesi pengguna |
| `CACHE_STORE` | `database` | Penyimpanan cache aplikasi |
| `QUEUE_CONNECTION` | `database` | Driver antrean |
| `RUN_MIGRATIONS` | `true` | (Docker) Menjalankan `migrate --force` saat startup container |
| `RUN_SEEDER` | `false` | (Docker) Menjalankan `db:seed --force` saat startup jika bernilai `true` |

---

## Seeder dan Data Uji Development

`DatabaseSeeder` (`database/seeders/DatabaseSeeder.php`) mengisi:

1. **1 akun BNNP** dan **18 akun BNNK** se-Jawa Timur.
2. **Data master** melalui `NarcoticTypeSeeder` (5 jenis narkotika aktif) dan `UnitSeeder` (`BATANG`, `BOTOL`, `BUTIR`, `GRAM`, `ONS`).
3. **Data register demo** melalui `TatRegisterSeeder` (5 Final, 5 Draft, dan 5 Arsip untuk setiap BNNK — total 270 berkas synthetic dengan NIK 16-digit prefix `35`).
4. **Data uji riwayat NIK** melalui `DummyNikTatSeeder`.

> Seluruh akun di bawah adalah fixture pengembangan lokal dengan password default `password`. Jangan gunakan password default pada lingkungan produksi.

### Daftar Akun Fixture

| Role | Unit Kerja | Email | Password |
|---|---|---|---|
| BNNP | BNNP Jawa Timur | `bnnp_jatim@bnn.go.id` | `password` |
| BNNK | BNN Kota Malang | `bnnk_kota_malang@bnn.go.id` | `password` |
| BNNK | BNN Kota Kediri | `bnnk_kota_kediri@bnn.go.id` | `password` |
| BNNK | BNN Kota Batu | `bnnk_kota_batu@bnn.go.id` | `password` |
| BNNK | BNN Kota Surabaya | `bnnk_kota_surabaya@bnn.go.id` | `password` |
| BNNK | BNN Kota Mojokerto | `bnnk_kota_mojokerto@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Nganjuk | `bnnk_kab_nganjuk@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Blitar | `bnnk_kab_blitar@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Sidoarjo | `bnnk_kab_sidoarjo@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Tulungagung | `bnnk_kab_tulungagung@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Kediri | `bnnk_kab_kediri@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Malang | `bnnk_kab_malang@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Lumajang | `bnnk_kab_lumajang@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Gresik | `bnnk_kab_gresik@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Trenggalek | `bnnk_kab_trenggalek@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Sumenep | `bnnk_kab_sumenep@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Pasuruan | `bnnk_kab_pasuruan@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Tuban | `bnnk_kab_tuban@bnn.go.id` | `password` |
| BNNK | BNN Kabupaten Banyuwangi | `bnnk_kab_banyuwangi@bnn.go.id` | `password` |

### Data Dummy NIK Terverifikasi (`DummyNikTatSeeder`)

Untuk menjalankan seeder uji riwayat NIK secara terpisah:

```bash
php artisan db:seed --class=DummyNikTatSeeder
```

Data ini dapat diuji melalui `/register-tat/search`:

| NIK | Nama Klien | BNNK | Skenario Uji |
|---|---|---|---|
| `3578011504920001` | Bambang Tri Atmojo | BNN Kota Surabaya & BNN Kab. Sidoarjo | Kasus berulang (2 berkas berbeda), rekomendasi Rawat Inap |
| `3578055208960003` | Dewi Anggraeni Putri | BNN Kota Surabaya | Perempuan, BB Shabu, rekomendasi Rawat Jalan |
| `3573021005990002` | Rizky Maulana Firmansyah | BNN Kota Malang | BB Ganja, rekomendasi Rawat Jalan |
| `3515082103880005` | Hendra Setiawan | BNN Kab. Sidoarjo | Multi BB (Shabu + Ekstasi), rekomendasi Tidak Rehab / Proses Hukum |
| `3525041407950004` | Ahmad Fauzi Rahman | BNN Kab. Gresik | Rekomendasi Rehab di Lapas/Rutan |
| `3571012809930007` | Bayu Wicaksono | BNN Kota Kediri | Rekomendasi Rawat Inap |
| `3504064511980002` | Siti Nurhaliza Rahayu | BNN Kab. Tulungagung | Perempuan, rekomendasi Rawat Jalan |
| `3576021801040001` | Dimas Arya Pratama | BNN Kota Mojokerto | Usia muda, rekomendasi Rawat Jalan |
| `3510010306900006` | Eko Prasetyo Utomo | BNN Kab. Banyuwangi | Rekomendasi Rawat Inap |
| `3578022412940008` | Ferry Kurniawan | BNN Kota Surabaya | Berkas berstatus Draft belum lengkap |

### Alur Reset Seeder Lokal

- Reset total skema dan data (khusus lokal, jangan jalankan di production):

```bash
php artisan migrate:fresh --seed
```

- Mempertahankan riwayat migrasi dan menyegarkan data seed:

```bash
php artisan migrate
php artisan db:seed
```

---

## Pengujian

Jalankan seluruh unit test dan feature test:

```bash
composer test
```

Atau langsung melalui Artisan:

```bash
php artisan test
```

Menjalankan grup pengujian tertentu:

```bash
php artisan test --filter=TatRegisterReportTest
php artisan test --filter=DatabaseSeederTest
```

