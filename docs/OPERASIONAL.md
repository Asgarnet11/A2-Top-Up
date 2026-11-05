# Panduan Operasional & Runbook Keamanan A2-Topup

Dokumen ini adalah runbook operasional standar untuk tim DevOps, Engineer, dan Administrator sistem A2-Topup.

---

## 1. Saklar Darurat (Kill Switch)

A2-Topup dilengkapi dua saklar darurat independen yang dapat dipicu secara instan tanpa perlu rebuild aplikasi:

1. **Saklar Darurat Checkout (`emergencyCheckoutDisabled`)**:
   - Fungsi: Menutup seluruh jalur pembuatan pesanan baru (`OrderService::createOrder`).
   - Respon pembeli: HTTP 400 dengan pesan "Layanan transaksi saat ini sedang dinonaktifkan sementara untuk pemeliharaan."
   - Cara aktifkan lewat konfigurasi / `.env`:
     ```env
     A2Topup.emergencyCheckoutDisabled = true
     ```
   - Cara aktifkan lewat database settings (instan):
     ```bash
     php spark settings:set A2Topup.emergencyCheckoutDisabled 1
     ```

2. **Saklar Darurat Pemenuhan (`emergencyFulfillmentDisabled`)**:
   - Fungsi: Menghentikan seluruh pengiriman transaksi ke provider (Digiflazz/Provider pihak ketiga).
   - Efek pada pesanan: Pembayaran tetap diterima bila gateway aktif, namun pesanan ditahan dengan aman dalam status `PAID` (tidak pernah diteruskan ke provider sampai saklar dibuka kembali).
   - Cara aktifkan:
     ```env
     A2Topup.emergencyFulfillmentDisabled = true
     ```
   - Cara aktifkan lewat database settings:
     ```bash
     php spark settings:set A2Topup.emergencyFulfillmentDisabled 1
     ```

3. **Pemulihan Setelah Insiden Selesai**:
   - Nonaktifkan saklar:
     ```bash
     php spark settings:set A2Topup.emergencyCheckoutDisabled 0
     php spark settings:set A2Topup.emergencyFulfillmentDisabled 0
     ```
   - Jalankan sweeper untuk memproses pesanan `PAID` yang sempat tertahan:
     ```bash
     php spark orders:sweep
     ```

---

## 2. Prosedur Rotasi Kredensial

Rotasi berkala wajib dilakukan setiap 90 hari atau segera setelah ada indikasi kebocoran kredensial:

1. **Midtrans Server Key & Client Key**:
   - Buat kunci API baru di dashboard Midtrans (Settings -> Access Keys).
   - Perbarui `.env`:
     ```env
     MIDTRANS_SERVER_KEY = "Mid-server-NEW_KEY_HERE"
     MIDTRANS_CLIENT_KEY = "Mid-client-NEW_KEY_HERE"
     ```
   - Uji verifikasi signature webhook dengan sandbox payload.
   - Cabut (*revoke*) kunci lama di dashboard Midtrans.

2. **Digiflazz Secret Key & Webhook Secret**:
   - Generate API Key baru di dashboard Digiflazz (Pengaturan -> Koneksi API).
   - Perbarui `.env`:
     ```env
     DIGIFLAZZ_KEY = "NEW_DIGIFLAZZ_KEY"
     DIGIFLAZZ_WEBHOOK_SECRET = "NEW_WEBHOOK_SECRET"
     ```
   - Restart background workers (`supervisorctl restart a2topup-worker:*`).

3. **Database & Redis Password**:
   - Update password di server database Podman/Quadlet.
   - Update `.env` (`database.default.password` dan `cache.redis.password`).
   - Reload PHP-FPM container:
     ```bash
     podman restart lerd-php84-fpm
     ```

---

## 3. Rekonsiliasi Harian & Penanganan Selisih

Jalankan perintah rekonsiliasi harian melalui cronjob setiap pukul 01:00 dini hari:

```bash
php spark orders:reconcile
```

### Jenis Anomali dan Langkah Penanganannya

1. **`fake_paid_order` (Pesanan berstatus PAID/SUCCESS tanpa mutasi settlement di Gateway)**:
   - **Tindakan**: Indikasi bypass webhook atau manipulasi database lokal.
   - Segera buka invoice terkait di admin panel, ubah status ke `NEEDS_REVIEW` jika belum dipenuhi, dan periksa tabel `audit_logs` serta IP penyerang di `webhook_events`.

2. **`unfulfilled_success_order` (Pesanan SUCCESS tanpa bukti Serial Number provider)**:
   - **Tindakan**: Buka invoice di admin panel, klik tombol "Cek Status Provider Ulang".
   - Jika transaksi provider berstatus gagal, lakukan refund manual.

3. **`amount_mismatch` (Selisih omzet order vs mutasi gateway)**:
   - Bandingkan mutasi akun bank/QRIS Midtrans dengan database. Lakukan audit pada transaksi dengan status `NEEDS_REVIEW`.

---

## 4. Pencadangan (*Backup*) & Pemulihan (*Restore*) Terenkripsi

Database memuat data transaksi sensitif. Seluruh backup wajib terenkripsi saat diam (*at-rest*).

### Backup Terenkripsi (Harian)
```bash
#!/usr/bin/env bash
set -euo pipefail

BACKUP_DIR="/var/backups/a2topup"
DATE=$(date +%Y%m%d_%H%M%S)
ENC_PASSPHRASE_FILE="/etc/a2topup/backup.key"

mkdir -p "${BACKUP_DIR}"

# Dump MySQL dan langsung enkripsi dengan OpenSSL AES-256-CBC
mysqldump -u root -p"${DB_PASSWORD}" --single-transaction --quick --routines a2_topup \
  | gzip -9 \
  | openssl enc -aes-256-cbc -salt -pbkdf2 -pass file:"${ENC_PASSPHRASE_FILE}" -out "${BACKUP_DIR}/a2topup_backup_${DATE}.sql.gz.enc"

chmod 600 "${BACKUP_DIR}/a2topup_backup_${DATE}.sql.gz.enc"

# Hapus backup lebih lama dari 30 hari
find "${BACKUP_DIR}" -type f -name "*.enc" -mtime +30 -delete
```

### Prosedur Uji Restore Terisolasi
```bash
# 1. Dekripsi file backup
openssl enc -d -aes-256-cbc -pbkdf2 -pass file:/etc/a2topup/backup.key -in a2topup_backup_20261105.sql.gz.enc \
  | gunzip \
  > /tmp/restore_test.sql

# 2. Restore ke database uji terisolasi (bukan produksi!)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS a2_topup_restore_drill;"
mysql -u root -p a2_topup_restore_drill < /tmp/restore_test.sql

# 3. Hapus file sementara
shred -u /tmp/restore_test.sql
```

---

## 5. Prosedur Pemberitahuan Insiden Kebocoran Data (UU PDP)

Sesuai Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP):

1. **Tenggat Waktu Wajib**:
   - Pemberitahuan tertulis wajib dikirimkan dalam waktu **maksimal 3 x 24 jam** sejak terkonfirmasi adanya kebocoran data.

2. **Pihak yang Wajib Diberitahu**:
   - Lembaga Pengawas Pelindungan Data Pribadi / Kominfo.
   - Subjek Data Pribadi (pelanggan/pengguna yang terdampak).

3. **Konten Notifikasi Tertulis yang Wajib Disampaikan**:
   - Data pribadi apa saja yang terkompromi (nomor kontak, detail transaksi, invoice).
   - Kapan dan bagaimana insiden terjadi.
   - Upaya penanganan, mitigasi, dan pemulihan yang telah dan sedang dilakukan pengelola data.
   - Narahubung resmi dan kontak saluran bantuan tim keamanan informasi A2-Topup bagi subjek data.

