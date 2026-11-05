# A2 Topup Game

Platform website top up game dan produk digital otomatis berbasis CodeIgniter 4, CodeIgniter Shield, Tailwind CSS 4, MySQL, dan Redis.

## Kebutuhan Sistem

- PHP 8.2 atau lebih baru (direkomendasikan PHP 8.4)
- Ekstensi PHP wajib: intl, mbstring, curl, mysqli, pdo_mysql, redis
- MySQL 8.0+ atau MariaDB 10.5+
- Redis Server 6.0+ (untuk cache, sesi, rate limit, dan antrian job)
- Node.js 20+ dan npm (untuk kompilasi Tailwind CSS 4)
- Composer 2.7+

## Panduan Setup Lokal

### 1. Lingkungan Windows (Laragon)

1. Pastikan Laragon telah terpasang dengan PHP 8.2+ dan MySQL 8.0+.
2. Aktifkan service Redis pada Laragon (Menu -> Quick Settings -> Redis).
3. Clone atau ekstrak repositori ke folder `C:\laragon\www\a2-topup`.
4. Buka terminal Laragon dan masuk ke direktori proyek:
   ```cmd
   cd C:\laragon\www\a2-topup
   ```
5. Install dependensi Composer:
   ```cmd
   composer install
   ```
6. Salin file konfigurasi lingkungan:
   ```cmd
   copy .env.example .env
   ```
7. Buat database `a2_topup` di MySQL melalui phpMyAdmin atau HeidiSQL.
8. Sesuaikan parameter database dan Redis pada file `.env`.
9. Generate encryption key aplikasi:
   ```cmd
   php spark key:generate
   ```
10. Jalankan migrasi dan seeder awal:
    ```cmd
    php spark migrate --all
    php spark db:seed InitialSeeder
    ```
11. Install dependensi aset frontend dan bangun CSS:
    ```cmd
    npm install
    npm run build:css
    ```
12. Akses aplikasi melalui virtual host Laragon di `http://a2-topup.test/`.

### 2. Lingkungan Linux / macOS (Lerd)

Proyek ini telah dikonfigurasi menggunakan Lerd (Podman):

1. Link direktori proyek ke Lerd:
   ```bash
   lerd link a2-topup
   ```
2. Pastikan service MySQL dan Redis berjalan:
   ```bash
   lerd service start mysql
   lerd service start redis
   ```
3. Buat database:
   ```bash
   lerd db:create a2_topup
   ```
4. Salin `.env.example` ke `.env` dan jalankan migrasi serta seeder:
   ```bash
   lerd console migrate --all
   lerd console db:seed InitialSeeder
   ```
5. Bangun aset CSS Tailwind:
   ```bash
   npm run build:css
   ```
6. Akses melalui peramban di `http://a2-topup.test/`.

## Kompilasi Asset CSS (Tailwind CSS 4)

Proyek ini menggunakan Tailwind CSS versi 4 dengan konfigurasi berbasis CSS `@theme` di `resources/css/app.css`.

- Membangun CSS untuk produksi (ter-minify):
  ```bash
  npm run build:css
  ```
- Mode watch selama pengembangan tampilan:
  ```bash
  npm run watch:css
  ```

File keluaran disimpan secara otomatis pada `public/assets/css/app.css`. Seluruh font tampilan (Barlow Condensed) dan teks isi (Plus Jakarta Sans) disimpan mandiri (self-hosted) dalam folder `public/assets/fonts/`.

## Menjalankan Background Worker (Queue)

Antrian pemenuhan produk dan notifikasi menggunakan library `codeigniter4/queue` dengan driver Redis.

### 1. Menjalankan Worker di Lingkungan Lokal

Buka terminal terpisah dan jalankan perintah:
```bash
php spark queue:work
```
Atau jika menggunakan Lerd:
```bash
lerd console queue:work
```

Opsi tambahan yang tersedia:
- Memilih nama antrian tertentu: `php spark queue:work --queue=default`
- Mengatur batas waktu eksekusi job: `php spark queue:work --timeout=60`
- Mengatur jeda istirahat jika antrian kosong: `php spark queue:work --rest=3`

### 2. Menjalankan Worker di Lingkungan Produksi (Supervisor)

Di server produksi Linux, gunakan Supervisor agar worker berjalan terus-menerus di latar belakang dan restart otomatis jika terjadi kegagalan.

Buat file konfigurasi Supervisor di `/etc/supervisor/conf.d/a2-topup-worker.conf`:

```ini
[program:a2-topup-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/a2-topup/spark queue:work --queue=default --rest=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/supervisor/a2-topup-worker.log
stopwaitsecs=3600
```

Aktifkan konfigurasi:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start a2-topup-worker:*
```

## Struktur Folder Proyek

```
A2-Top Up/
|-- app/
|   |-- Config/            # Konfigurasi aplikasi, database, cache, auth, filters
|   |-- Controllers/       # Controller web dan API (tipis, memanggil Services)
|   |-- Database/
|   |   |-- Migrations/    # Definisi skema tabel database
|   |   `-- Seeds/         # Data awal pengujian (users, games, nominal, FAQ)
|   |-- Filters/           # Filter keamanan global (CSRF, SecureHeaders, dll)
|   |-- Libraries/
|   |   |-- Payment/       # Gateway pembayaran (Interface, Fake, Midtrans)
|   |   `-- Provider/      # Provider produk (Interface, Fake, Digiflazz)
|   |-- Models/            # Model akses database
|   |-- Services/          # Lapisan logika bisnis (Order, Pricing, Fulfillment)
|   `-- Views/
|       |-- components/    # Komponen UI reusable (tombol, kartu game, pill)
|       |-- dashboard/     # Halaman area pembeli terdaftar
|       |-- game/          # Halaman katalog dan formulir order
|       |-- layouts/       # Kerangka dasar (public.php dan dashboard.php)
|       `-- order/         # Halaman pelacakan status pesanan
|-- docs/
|   |-- PRD.md             # Kebutuhan produk dan alur bisnis
|   |-- design.md          # Panduan desain dan token Tailwind
|   |-- SECURITY.md        # Aturan keamanan dan kepatuhan
|   |-- logo/              # Berkas sumber aset logo SVG
|   `-- reference/         # Gambar acuan visual (landing & dashboard)
|-- public/
|   |-- assets/
|   |   |-- css/           # File CSS ter-minify (app.css)
|   |   |-- fonts/         # File font woff2 self-hosted
|   |   `-- img/           # Aset visual, logo, dan favicon
|   |-- index.php          # Entry point aplikasi web
|   `-- favicon.svg        # Favicon browser
|-- resources/
|   `-- css/
|       `-- app.css        # File sumber CSS Tailwind 4 beserta token desain
|-- tests/
|   |-- unit/              # Pengujian unit logic, gateway, dan provider
|   `-- feature/           # Pengujian integrasi endpoint dan alur order
|-- .env.example           # Contoh variabel lingkungan
|-- composer.json          # Manajemen paket PHP
|-- package.json           # Manajemen paket frontend dan skrip build
`-- README.md              # Dokumentasi proyek
```

## Pengujian Otomatis

Jalankan suite pengujian menggunakan PHPUnit:
```bash
vendor/bin/phpunit
```
Atau melalui container lingkungan Lerd:
```bash
podman exec -w "/home/serv/Projects/development/A2-Top Up" lerd-php84-fpm php vendor/bin/phpunit
```

## Sistem Komponen UI & Loading

Platform A2 Topup dilengkapi dengan sistem status loading, skeleton placeholder, empty state, dan halaman penanganan kendala yang aksesibel dan bebas layout shift (CLS: 0).

### 1. Spinner (`app/Views/components/spinner.php`)
Menampilkan indikator animasi berbasis SVG inline yang mengadopsi warna teks induk (`currentColor`) tanpa ketergantungan SMIL.
- **Varian**:
  - `eclipse`: Putaran halus linear 0,6 detik (`animate-spin-eclipse`) untuk elemen tombol dan inline.
  - `dots`: Putaran bertahap 8 langkah 0,75 detik (`animate-spin-dots`) untuk modal dan blok besar.
- **Ukuran**: `sm` (16px), `md` (24px), `lg` (48px).
- **Aksesibilitas**: Dilengkapi atribut `role="status"` dan teks tersembunyi pembaca layar (`sr-only`) "Memuat...". Pada pengaturan `prefers-reduced-motion`, animasi putaran otomatis beralih menjadi denyut opasitas lembut (1,5s).

**Contoh Penggunaan**:
```php
<?= view('components/spinner', ['variant' => 'eclipse', 'size' => 'sm']) ?>
<?= view('components/spinner', ['variant' => 'dots', 'size' => 'lg', 'class' => 'text-brand-500']) ?>
```

### 2. Button Loading (`app/Views/components/button_loading.php`)
Pola tombol interaktif dengan pencegahan klik ganda (double-submit prevention) dan perlindungan anti-flicker 300 ms.
- Menampilkan spinner di sisi kiri teks saat pemrosesan berlangsung.
- Teks berubah secara dinamis (misalnya "Memproses...").
- Menerapkan status `disabled` dan `aria-busy="true"`.

**Contoh Penggunaan**:
```php
<?= view('components/button_loading', [
    'text'        => 'Lacak Pesanan',
    'loadingText' => 'Memproses...',
    'type'        => 'submit',
    'icon'        => '<svg class="w-4 h-4" ...></svg>',
]) ?>
```

### 3. Loading Overlay Layar Penuh (`app/Views/components/loading_overlay.php`)
Lapisan overlay kaca gelap berkabut (*frosted dark glass*) untuk proses pembuatan pembayaran.
- Menggunakan spinner `dots` ukuran `lg` (48px) dengan aksen warna crimson brand.
- Memiliki jeda penundaan 300 ms untuk mencegah kedipan pada koneksi instan.
- Fokus keyboard terkunci di dalam dialog (`@keydown.tab.prevent`), `role="dialog"`, dan pengumuman pembaca layar `aria-live="polite"`.

**Contoh Penggunaan**:
```php
<?= view('components/loading_overlay', ['binding' => 'isSubmitting']) ?>
```

### 4. Skeleton Placeholder (`app/Views/components/skeleton.php`)
Elemen penampung sementara dengan dimensi tetap untuk menjaga skor CLS tetap 0.
- Menggunakan animasi kilauan halus CSS (`.skeleton-shimmer`).
- Animasi kilauan otomatis dinonaktifkan di bawah mode `prefers-reduced-motion`.
- **Varian**:
  - `game_card`: Placeholder kartu poster katalog game.
  - `denomination`: Placeholder kartu pemilihan nominal top up.
  - `table_row`: Placeholder baris tabel transaksi dashboard.
  - `promo_card`: Placeholder kartu artikel dan promo berita.

**Contoh Penggunaan**:
```php
<?= view('components/skeleton', ['variant' => 'game_card', 'count' => 4]) ?>
<?= view('components/skeleton', ['variant' => 'denomination', 'count' => 6]) ?>
```

### 5. Empty State (`app/Views/components/empty_state.php`)
Komponen visual untuk menampilkan keadaan data kosong dengan pesan edukatif bahasa Indonesia yang ramah, tanpa emoji.
- **Tipe**:
  - `transaction`: Riwayat transaksi kosong ("Belum ada transaksi. Mulai top up pertamamu").
  - `search`: Hasil pencarian game tidak ditemukan dengan opsi reset filter.
  - `notification`: Kotak masuk notifikasi kosong.
  - `general`: Tampilan kosong generik.

**Contoh Penggunaan**:
```php
<?= view('components/empty_state', [
    'type'        => 'transaction',
    'title'       => 'Belum Ada Transaksi',
    'description' => 'Mulai top up game favoritmu sekarang.',
    'ctaText'     => 'Top Up Sekarang',
    'ctaUrl'      => '/game',
]) ?>
```

### 6. Halaman Error & Mode Pemeliharaan
- **404 (`app/Views/errors/error_404.php`)**: Ilustrasi SVG line-art original berkonsep jendela browser + angka 404 + ekspresi wajah sedih beraksen crimson (< 8 KB), tombol Kembali ke Beranda, kotak pencarian game instan, dan daftar rekomendasi game populer. Menggunakan layout publik resmi dengan status HTTP 404.
- **500 (`app/Views/errors/error_500.php`)**: Pesan kendala sistem netral tanpa membocorkan rincian teknis (*stack trace leak-free*), tombol muat ulang halaman, dan pintasan kontak Customer Service. Status HTTP 500.
- **503 Maintenance (`app/Views/errors/maintenance.php`)**: Diaktifkan melalui saklar darurat di panel admin (`Admin -> Pengaturan`). Menampilkan informasi pemeliharaan berkala dengan status HTTP 503 dan header `Retry-After: 300`. Rute admin dan webhook pembayaran tetap dikecualikan agar operasional tidak terputus.

