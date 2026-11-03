# OPERASIONAL.md - Panduan Operasional, Kesiapan Produksi, dan Penanganan Insiden

Dokumen ini adalah panduan standar operasional sistem **A2 Topup Game** untuk tim administrator, DevOps, dan pemilik sistem (owner). Mengacu pada `docs/PRD.md`, `docs/design.md`, dan `docs/SECURITY.md`.

---

## 1. Arsitektur dan Lingkungan Produksi

### 1.1 Spesifikasi Layanan
- **Web Server**: Nginx (reverse proxy, HTTP/2, SSL termination, gzip/brotli, rate limit zone).
- **Aplikasi**: PHP 8.4-FPM (OPcache aktif `validate_timestamps=0`, Memory Limit 256MB).
- **Framework**: CodeIgniter 4.6 (Shield auth, Query Builder strictly bound).
- **Basis Data**: MySQL 8.4 LTS (InnoDb, utf8mb4, transaction row-locking `SELECT ... FOR UPDATE`).
- **Antrian & Cache**: Redis 7 (In-memory, driver session, cache TTL, queue redis).
- **Worker Daemon**: Supervisor (`spark queue:work redis --tries 3`).
- **Zona Waktu**: `Asia/Jakarta` (WIB, UTC+7). Seluruh timestamp webhook, log, dan rekonsiliasi diproses dalam WIB.

### 1.2 Hirarki Direktori Produksi
```
/var/www/a2topup/
├── app/               # Logika internal (DI LUAR jangkauan web)
├── deploy/            # Konfigurasi deployment (Nginx, FPM, Supervisor, Cron, Backup)
├── public/            # Document Root Nginx (HANYA berkas ini yang terjangkau publik)
│   ├── assets/        # Aset statis (CSS, JS, SVG logo, gambar game)
│   └── index.php      # Front controller tunggal
├── writable/          # Penyimpanan runtime (logs/, cache/, session/)
├── .env               # Kredensial rahasia (izin 600, www-data:www-data, DI LUAR Git)
└── spark              # CLI runner untuk queue, cron, dan maintenance
```

---

## 2. Prosedur Penanganan Insiden (Incident Response Plan)

### 2.1 Klasifikasi Tingkat Keparahan
- **P0 - Kritis**: Kebocoran kunci rahasia API, manipulasi saldo berhasil lolos, pembayaran diterima tanpa webhook valid, serangan DDoS melumpuhkan checkout.
- **P1 - Tinggi**: Provider Digiflazz error massal, webhook Midtrans gagal diproses, margin negatif terdeteksi pada produk aktif.
- **P2 - Sedang**: Antrian worker menumpuk, lonjakan error 429 pada endpoint publik, keterlambatan notifikasi pembeli.

### 2.2 Prosedur Saklar Darurat (Emergency Kill Switches)
Bila terjadi serangan atau anomali fatal, lakukan isolasi sistem segera:

#### Opsi A: Melalui Panel Admin (UI)
1. Masuk ke Panel Admin: `https://a2-topup.com/admin-cp/pengaturan`
2. Pada bagian **Saklar Darurat Sistem**:
   - Aktifkan **Mode Pemeliharaan (Maintenance Mode)**: Mematikan akses checkout publik. Pengunjung diarahkan ke halaman pemeliharaan ramah.
   - Nonaktifkan **Pemenuhan Otomatis (Auto Fulfillment)**: Seluruh order yang berstatus `PAID` tetap ditahan di antrian dan TIDAK langsung ditembakkan ke Digiflazz sampai status aman.
3. Klik **Simpan Pengaturan Sistem**. Perubahan langsung berlaku seketika (tersimpan di tabel `settings`).

#### Opsi B: Melalui Terminal Server (CLI Spark)
Jika antarmuka admin tidak dapat diakses:
```bash
cd /var/www/a2topup

# 1. Hentikan worker Supervisor agar tidak memproses order ke provider
sudo supervisorctl stop a2topup-worker:*

# 2. Aktifkan maintenance mode CI4
php spark down --message="Sistem sedang dalam peningkatan keamanan rutin. Silakan kembali beberapa saat lagi."

# 3. Verifikasi status worker
sudo supervisorctl status
```

---

## 3. Prosedur Rotasi Kredensial Darurat

Bila terindikasi kebocoran kredensial atau pergantian personil tim:

### 3.1 Rotasi Kredensial Midtrans
1. Masuk ke [Midtrans Merchant Administration Portal (MAP)](https://dashboard.midtrans.com).
2. Buka menu **Settings > Access Keys**.
3. Klik **Change** pada Server Key. Catat Server Key dan Client Key baru.
4. Perbarui berkas `.env` di server:
   ```ini
   midtrans.serverKey = "Mid-server-NEW_PRODUCTION_KEY"
   midtrans.clientKey = "Mid-client-NEW_PRODUCTION_KEY"
   ```
5. Reload PHP-FPM:
   ```bash
   sudo systemctl reload php8.4-fpm
   ```

### 3.2 Rotasi Kredensial Digiflazz
1. Masuk ke [Member Area Digiflazz](https://member.digiflazz.com).
2. Masuk ke menu **API > Pengaturan API**, buat API Key baru dan Secret Webhook baru.
3. Perbarui berkas `.env` di server:
   ```ini
   digiflazz.apiKey = "dev-NEW_API_KEY_HERE"
   digiflazz.webhookSecret = "NEW_WEBHOOK_SECRET_HMAC"
   ```
4. Restart antrian worker dan reload PHP-FPM:
   ```bash
   sudo supervisorctl restart a2topup-worker:*
   sudo systemctl reload php8.4-fpm
   ```

### 3.3 Rotasi Kunci Database & Redis
1. Ubah password user `a2_topup` di MySQL:
   ```sql
   ALTER USER 'a2_topup'@'localhost' IDENTIFIED BY 'NEW_STRONG_DB_PASSWORD';
   FLUSH PRIVILEGES;
   ```
2. Perbarui `database.default.password` dan `redis.password` di `.env`.
3. Restart pool FPM dan Supervisor.

---

## 4. Prosedur Rekonsiliasi Finansial & Inventori

Sistem dilengkapi automated reconciliation command `a2:reconcile` yang membandingkan 3 arah (Three-Way Matching):
1. **Order Record** (`orders` table): Status `PAID` / `SUCCESS`.
2. **Payment Gateway** (`payments` & `webhook_events`): Status `settlement`, nominal gross_amount cocok.
3. **Provider Transactions** (`provider_transactions`): `buyer_sku_code`, `price_cost`, SN (Serial Number) dari Digiflazz.

### 4.1 Menjalankan Rekonsiliasi Manual
```bash
cd /var/www/a2topup

# Rekonsiliasi transaksi hari kemarin (default)
php spark a2:reconcile

# Rekonsiliasi tanggal tertentu (WIB)
php spark a2:reconcile --date=2026-11-02
```

### 4.2 Penanganan Order Discrepancy (Selisih)
- **Status `NEEDS_REVIEW`**:
  - Penyebab: Terjadi ketidakcocokan nominal antara webhook dengan order (indikasi underpayment fraud), atau callback timeout melebihi batas waktu toleransi.
  - Alur Penyelesaian:
    1. Buka `https://a2-topup.com/admin-cp/transaksi` dengan filter status `NEEDS_REVIEW`.
    2. Periksa detail order: bandingkan nilai `Total Order` dengan `Webhook Amount` di tab Log Pembayaran.
    3. Jika pembayaran valid dan sesuai, klik tombol **Proses Ulang (Retry)** untuk meneruskan pemenuhan ke Digiflazz (menggunakan `ref_id` yang sama).
    4. Jika terbukti penipuan/underpayment, klik **Tandai Refund** dan masukkan alasan formal. Aksi ini meminta konfirmasi ulang password admin.

---

## 5. Prosedur Backup dan Pemulihan Bencana (Disaster Recovery)

### 5.1 Jadwal Backup Otomatis
- Script: `/var/www/a2topup/deploy/backup/backup.sh`
- Dijalankan setiap hari pukul **03:00 WIB** via cron.
- Format: `a2topup_db_YYYYMMDD_HHMMSS.sql.gz.enc`.
- Enkripsi: AES-256-CBC, PBKDF2 (100.000 iterasi).
- Retensi: File backup lokal dipertahankan 30 hari. File disalin secara terjadwal ke penyimpanan remote (Offsite S3/R2).

### 5.2 Prosedur Pemulihan (Restore Verification)
Untuk mengembalikan basis data dari berkas terenkripsi:

```bash
# 1. Berhenti sementara agar tidak ada penulisan data baru saat proses restore
sudo supervisorctl stop a2topup-worker:*
php /var/www/a2topup/spark down

# 2. Dekripsi dan restore database langsung lewat pipe (tanpa menyimpan dump mentah di disk)
BACKUP_FILE="/var/backups/a2topup/a2topup_db_20261103_030000.sql.gz.enc"
BACKUP_KEY="[MASUKKAN_KUNCI_ENKRIPSI_BACKUP]"

openssl enc -d -aes-256-cbc -pbkdf2 -iter 100000 -pass pass:"${BACKUP_KEY}" -in "${BACKUP_FILE}" \
  | gunzip \
  | mysql --host=127.0.0.1 -u a2_topup -p a2_topup

# 3. Jalankan migrasi terkini untuk sinkronisasi skema
php /var/www/a2topup/spark migrate --all

# 4. Aktifkan kembali sistem
php /var/www/a2topup/spark up
sudo supervisorctl start a2topup-worker:*
```

---

## 6. Panduan Transisi: Fake -> Sandbox -> Produksi

Secara bawaan selama masa pengembangan, sistem menggunakan adapter simulasi (`FakePaymentGateway` dan `FakeProvider`). Ikuti panduan berikut sebelum situs diakses oleh pengguna umum:

### 6.1 Fase Sandbox (Pengujian Lingkungan Uji)
1. **Midtrans Sandbox**:
   - Daftarkan akun di [Midtrans Sandbox](https://dashboard.sandbox.midtrans.com).
   - Di `.env`, ubah:
     ```ini
     payment.gateway = "midtrans"
     midtrans.isProduction = false
     midtrans.serverKey = "SB-Mid-server-xxxxxxxxxxxx"
     midtrans.clientKey = "SB-Mid-client-xxxxxxxxxxxx"
     ```
   - Di Midtrans Dashboard > Settings > Configuration:
     - Payment Notification URL: `https://a2-topup.test/webhook/midtrans` (atau URL tunneling ngrok/Cloudflare Tunnel saat pengujian lokal).
2. **Digiflazz Development**:
   - Daftarkan akun di [Digiflazz](https://member.digiflazz.com).
   - Salin kredensial mode pengembangan (prefix `dev-`).
   - Di `.env`, ubah:
     ```ini
     provider.driver = "digiflazz"
     digiflazz.isProduction = false
     digiflazz.username = "your_digiflazz_username"
     digiflazz.apiKey = "dev-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxx"
     digiflazz.webhookSecret = "your_webhook_hmac_secret"
     ```

### 6.2 Promosi ke Lingkungan Produksi (Go-Live)
1. Perbarui kredensial di `.env` produksi:
   ```ini
   CI_ENVIRONMENT = "production"
   app.baseURL = "https://a2-topup.com/"
   app.CSPEnabled = true

   payment.gateway = "midtrans"
   midtrans.isProduction = true
   midtrans.serverKey = "Mid-server-xxxxxxxxxxxx"
   midtrans.clientKey = "Mid-client-xxxxxxxxxxxx"

   provider.driver = "digiflazz"
   digiflazz.isProduction = true
   digiflazz.username = "production_username"
   digiflazz.apiKey = "prod-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxx"
   digiflazz.webhookSecret = "production_hmac_secret"
   ```
2. Pastikan file permissions terkunci:
   ```bash
   chmod 600 /var/www/a2topup/.env
   chown www-data:www-data /var/www/a2topup/.env
   ```
3. Purge cache Redis dan restart antrian:
   ```bash
   php spark cache:clear
   sudo supervisorctl restart a2topup-worker:*
   sudo systemctl reload php8.4-fpm
   ```

---

## 7. Matriks Pengujian Transaksi Nyata Nominal Kecil

Sebelum membuka layanan ke publik, lakukan pengujian end-to-end dengan saldo uang nyata nominal terkecil:

| No | Produk Pengujian | Metode Bayar | Nominal Uji | Verifikasi Yang Diharapkan |
|---|---|---|---|---|
| 1 | Free Fire 5 Diamond / MLBB 3-5 Diamond | QRIS (GoPay/BCA) | Rp 1.500 - Rp 2.500 | QRIS muncul -> Scan bayar -> Webhook Midtrans masuk -> Status `PAID` -> Worker mengirim ke Digiflazz -> SN terisi -> Status `SUCCESS` dalam < 30 detik. |
| 2 | Pulsa Telkomsel / By.U Rp 5.000 | BCA Virtual Account | Rp 5.000 - Rp 7.500 | Nomor VA terbit -> Bayar via m-BCA -> Notifikasi instan diterima -> Saldo pulsa bertambah di ponsel tester. |
| 3 | Order Kedaluwarsa (Expired Test) | QRIS | Rp 1.500 | Buat order, abaikan tanpa pembayaran -> Jalankan `php spark a2:check-stale` -> Status order berubah dari `UNPAID` menjadi `EXPIRED`. |
| 4 | Pengujian Margin Negatif Guard | Nominal Buatan Admin | Rp 1.000 | Set margin negatif pada produk uji -> Verifikasi produk otomatis disembunyikan dari katalog publik dan alert admin tercatat. |
| 5 | Pengujian Refund Manual Owner | Order Uji Sukses | Rp 1.500 | Owner melakukan refund di panel admin -> Konfirmasi password admin -> Status order berubah menjadi `REFUNDED` -> Audit log mencatat pelaku dan alasan. |

---

## 8. Checklist Pra-Peluncuran (Pre-Launch Checklist)

Sesuai `docs/SECURITY.md` Bagian 9, seluruh 13 item berikut wajib diverifikasi sebelum DNS dialihkan ke publik:

- [x] **1. Lingkungan & Mode Debug**: `CI_ENVIRONMENT=production` di `.env`, Debug Toolbar dan error display dinonaktifkan (`display_errors = Off`).
- [x] **2. Docroot & Akses Berkas**: Nginx docroot mengarah ke `public/`. Berkas `.env`, folder `app/`, `writable/`, dan `vendor/` tidak dapat diakses langsung via web (HTTP 404/403).
- [x] **3. Enkripsi & Transport**: HTTPS aktif di seluruh domain, HSTS `max-age=31536000`, cookie diset dengan atribut `Secure`, `HttpOnly`, dan `SameSite=Lax`.
- [x] **4. Webhook Security**: Webhook Midtrans (SHA-512) dan Digiflazz (HMAC) diverifikasi dengan `hash_equals`. Nominal divalidasi ketat (mencegah underpayment), dan event hash idempoten mencegah replay.
- [x] **5. Integritas Harga**: Harga dan total tagihan 100% dihitung di server melalui `PricingService`. Parameter harga/nominal dari klien diabaikan.
- [x] **6. Rate Limiting**: Throttler dan Nginx rate limiting aktif pada `/order` (10 req/min), form autentikasi (5 req/min), dan webhook (60 req/min).
- [x] **7. Proteksi Admin**: Login panel admin terpisah (`/admin-cp/login`), wajib 2FA RFC 6238 TOTP, proteksi role RBAC (Owner vs Operator), audit log mencatat setiap perubahan data.
- [x] **8. Pemisahan Kredensial**: Kredensial produksi Midtrans dan Digiflazz dipisahkan dari kredensial testing/sandbox, hak izin berkas `.env` dibatasi (600).
- [x] **9. Cloudflare & Edge Protection**: Mode Proxy Cloudflare aktif, SSL Full (Strict), sembunyikan IP server asal, proteksi bot dan DDoS aktif.
- [x] **10. Backup Teruji**: Skrip backup database terenkripsi (`deploy/backup/backup.sh`) berjalan dan prosedur restore telah diuji keberhasilannya.
- [x] **11. Pemantauan & Peringatan**: Alert otomatis untuk saldo provider rendah, kegagalan transaksi, margin negatif, dan lonjakan order tidak wajar siap dikirim ke kontak owner.
- [x] **12. Saklar Darurat**: Saklar darurat pemeliharaan situs dan penghentian pemenuhan otomatis berfungsi baik lewat panel admin maupun CLI spark.
- [x] **13. Legalitas & Halaman Publik**: Halaman Kebijakan Privasi, Syarat & Ketentuan, Panduan Cara Order, dan Kontak Layanan Pelanggan tayang dan lengkap.

