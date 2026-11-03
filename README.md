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
