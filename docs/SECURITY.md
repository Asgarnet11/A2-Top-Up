# SECURITY.md - Keamanan Website Top Up

Dokumen terkait: `PRD.md`, `design.md`

Prinsip utama: **keamanan penuh di jalur uang dan pemenuhan produk; kompromi terukur di area lain demi kecepatan.** Dokumen ini membedakan dengan jelas mana yang tidak boleh dikompromikan dan mana yang boleh dilonggarkan.

---

## 1. Model Ancaman

Aset yang dilindungi, berurutan dari yang paling kritis:

1. Saldo dan kredensial Digiflazz (API key, webhook secret) dan Midtrans (Server Key).
2. Integritas order: tidak ada produk terkirim tanpa bayar, tidak ada order ganda.
3. Akun admin dan panel admin.
4. Data pribadi pembeli (email, nomor WhatsApp, riwayat).
5. Ketersediaan situs.

Ancaman utama untuk situs top up:

| Ancaman | Contoh |
|---|---|
| Manipulasi harga | Mengubah nominal/harga dari sisi klien |
| Webhook palsu | Penyerang memanggil endpoint webhook seolah Midtrans sudah menerima bayar |
| Race condition/replay | Webhook atau klik ganda menyebabkan produk terkirim dua kali |
| Carding | Memakai kartu curian untuk membeli produk digital yang cepat dijual ulang |
| Penyalahgunaan promo/limit | Bot menghabiskan promo, memborong stok |
| Pengambilalihan admin | Brute force, phishing, kebocoran password |
| Kebocoran rahasia | `.env`, repositori, log, backup |
| Injeksi | SQL injection, XSS, CSRF |
| DDoS/scraping | Membebani situs saat promo atau mencuri katalog harga |
| Enumerasi order | Menebak nomor invoice untuk melihat data orang lain |

---

## 2. Yang Tidak Boleh Dikompromikan (Wajib)

| # | Kontrol | Alasan |
|---|---|---|
| 1 | HTTPS di seluruh situs, HSTS, cookie `Secure` | Dasar |
| 2 | Verifikasi signature **setiap** webhook Midtrans dan Digiflazz, bandingkan dengan `hash_equals` | Mencegah webhook palsu |
| 3 | Harga dan total dihitung ulang di server. Harga dari klien diabaikan | Mencegah manipulasi harga |
| 4 | Cocokkan nominal webhook pembayaran dengan nominal order | Mencegah underpayment |
| 5 | Idempotensi: kunci unik `invoice_no`, `ref_id`, `idempotency_key`, dan status guard (hanya transisi sah) | Mencegah kirim ganda |
| 6 | Semua query lewat Query Builder/binding (tanpa string SQL gabungan) | Mencegah SQL injection |
| 7 | Output di-escape (`esc()`), CSP diterapkan | Mencegah XSS |
| 8 | CSRF aktif pada semua form dan aksi POST non-webhook | Mencegah CSRF |
| 9 | Rahasia hanya di `.env` di luar docroot dan di luar repositori, `CI_ENVIRONMENT=production`, debug off | Mencegah kebocoran |
| 10 | Docroot server = folder `public/`. Folder `app/`, `writable/`, `.env` tidak terjangkau web | Mencegah akses berkas internal |
| 11 | Panel admin dengan 2FA, hash password (Argon2id/bcrypt via Shield), rate limit login | Mencegah pengambilalihan admin |
| 12 | Panggilan ke Digiflazz hanya dari job server, tidak pernah dari klien | Melindungi API key |
| 13 | Tidak menyimpan data kartu. Pembayaran lewat Snap Midtrans (halaman hosted) | Menghindari beban PCI-DSS |
| 14 | Backup terenkripsi, uji pemulihan berkala | Pemulihan insiden |
| 15 | Log audit semua aksi admin dan semua transisi status order | Penelusuran |

---

## 3. Kompromi Keamanan vs Kecepatan (Batasan yang Disengaja)

Inilah "batasan keamanan" yang wajar untuk situs yang harus cepat. Setiap kompromi punya syarat agar tetap aman.

| Area | Kompromi yang diambil | Syarat/penjaga |
|---|---|---|
| Landing dan katalog | Cache penuh (CDN + Redis), tanpa pengecekan per-request pengguna | Tidak ada data pribadi di halaman cache. Purge saat konten berubah |
| Harga di katalog | Ditampilkan dari cache (bisa tertinggal beberapa menit) | Harga final **selalu** dihitung ulang saat membuat order |
| Checkout tamu | Tanpa akun dan tanpa verifikasi email di muka (gesekan rendah) | Rate limit, deteksi fraud, nomor invoice sulit ditebak, akses status memerlukan token/kontak |
| CAPTCHA | Tidak dipasang untuk semua pengunjung | Cloudflare Turnstile **adaptif**: hanya muncul bila IP/perilaku mencurigakan atau saat lonjakan |
| 2FA pembeli | Tidak wajib (opsional) | 2FA **wajib** untuk admin. Pembeli tidak menyimpan saldo, risiko lebih rendah |
| Sesi | Sesi di Redis, kedaluwarsa panjang untuk pembeli | Admin: sesi pendek, regenerasi ID saat login |
| CSP | Mulai `Report-Only`, lalu perketat bertahap | Hindari `unsafe-inline` pada produksi akhir. Gunakan nonce/hash |
| Enkripsi kolom | Hanya data benar-benar sensitif (token, rahasia). Kontak pembeli tidak dienkripsi di level kolom | Akses DB dibatasi, backup terenkripsi, masking kontak di UI admin |
| Rekonsiliasi | Harian (bukan real-time) | Alert instan untuk anomali nominal/status |
| Verifikasi ulang status ke Midtrans | Hanya pada kasus tertentu (nominal tinggi, anomali) | Webhook tetap wajib bertanda tangan valid |
| WAF | Aturan standar Cloudflare, bukan inspeksi mendalam semua request | Aturan khusus untuk `/webhook/*`, `/admin/*`, `/login`, `/order` |
| Pemindaian dependensi | Mingguan/otomatis di CI | Perbaikan kritis segera |
| Log | Level info di produksi, tanpa payload penuh data pribadi | Payload mentah webhook disimpan (tanpa kartu) dengan masa simpan terbatas |

Aturan emas: bila ragu antara kecepatan dan keamanan **di jalur uang, pilih keamanan**. Di halaman publik statis, pilih kecepatan.

---

## 4. Kontrol per Lapisan

### 4.1 Aplikasi (CodeIgniter 4)

- Aktifkan filter global: `csrf` (kecuali route webhook), `secureheaders`, `honeypot` (form publik), `invalidchars`, `forcehttps`.
- Rate limit dengan `Throttler` (berbasis Redis) per IP dan per kontak:
  - `POST /order`: mis. 10 per menit per IP, 20 per jam per nomor kontak/ID game.
  - `/login`, `/register`, `/forgot-password`: ketat (mis. 5 per menit per IP + per akun).
  - `/webhook/*`: longgar tetapi dibatasi, plus daftar IP resmi bila disediakan penyedia.
- Validasi input dengan `Validation` CI4: whitelist (tipe, panjang, regex). Validasi ID game per game (regex di tabel `games`).
- Gunakan `ModelEntity` dengan `$allowedFields` ketat (hindari mass assignment).
- Upload gambar (admin): validasi MIME sebenarnya, ekstensi whitelist, ganti nama acak, proses ulang gambar (WebP) dan simpan di folder tanpa eksekusi PHP.
- Header keamanan: `Strict-Transport-Security`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` minimal, `X-Frame-Options`/`frame-ancestors` (kecuali yang dibutuhkan Midtrans Snap).
- Cookie: `Secure`, `HttpOnly`, `SameSite=Lax` (Strict untuk admin).
- Pesan galat umum ke pengguna, detail hanya di log.

### 4.2 Autentikasi dan Otorisasi

- Gunakan CodeIgniter Shield: hashing kuat, throttle, grup/izin.
- Kebijakan password: minimal 10 karakter, cek terhadap daftar password bocor bila memungkinkan, tanpa aturan kompleksitas aneh.
- Admin: 2FA TOTP wajib, path admin non-default, pembatasan IP opsional, sesi pendek, notifikasi login baru.
- Otorisasi per aksi (owner vs operator). Aksi sensitif (ubah margin massal, refund, ubah kredensial) butuh konfirmasi ulang password.
- Pembeli hanya dapat melihat order miliknya (cek kepemilikan di setiap query, bukan hanya di UI).
- Status order tamu: invoice acak panjang (mis. 12+ karakter tidak berurutan) + token pada URL atau kecocokan kontak. Jangan gunakan ID auto-increment di URL.

### 4.3 Integrasi Pembayaran (Midtrans)

1. Server Key hanya di server. Client Key (publik) boleh di halaman.
2. Endpoint webhook:
   - Baca body mentah, simpan ke `webhook_events` (termasuk hasil verifikasi signature).
   - Hitung `SHA512(order_id + status_code + gross_amount + ServerKey)` dan banding dengan `signature_key` memakai `hash_equals`.
   - Tolak (HTTP 4xx) bila tidak valid, jangan proses.
   - Cek `order_id` ada, status order masih memungkinkan, `gross_amount` sama dengan total order.
   - Ubah status dalam transaksi DB dengan penguncian baris (`SELECT ... FOR UPDATE`) agar webhook ganda tidak berdampak ganda.
   - Balas 200 cepat, lanjutkan kerja berat lewat antrian.
3. Untuk order bernilai besar atau mencurigakan, konfirmasi status lewat API status Midtrans sebelum `PAID`.
4. Jangan percaya parameter hasil pada halaman redirect (`finish`/`unfinish`). Status hanya berasal dari webhook/API.
5. Matikan metode berisiko di awal (kartu kredit). Aktifkan fraud detection Midtrans bila kartu diaktifkan nanti.

### 4.4 Integrasi Provider (Digiflazz)

1. API key dan webhook secret di `.env`. Pisahkan kredensial development dan produksi.
2. Satu transaksi per `ref_id` unik (disimpan dengan indeks unik di `provider_transactions`).
3. Retry hanya pada timeout/jaringan dan memakai `ref_id` sama. Status `Pending` dicek ulang, tidak dikirim ulang.
4. Webhook Digiflazz: verifikasi signature HMAC, batasi IP sumber bila ada daftar resmi, idempoten.
5. Pembatas biaya: batas harian pengeluaran otomatis (circuit breaker). Bila pengeluaran/rasio gagal melewati ambang, hentikan pemenuhan otomatis dan beri alert.
6. Jangan tampilkan pesan galat mentah provider ke pembeli. Terjemahkan ke pesan umum.
7. Saldo rendah: alert dan otomatis sembunyikan produk/hentikan checkout bila tidak cukup.

### 4.5 Basis Data

- User DB aplikasi dengan hak minimum (tanpa `DROP`, `ALTER`, `FILE`). Migrasi memakai user terpisah.
- Koneksi hanya dari host aplikasi (firewall/private network). Tidak membuka port DB ke publik.
- Kolom uang: `DECIMAL`/integer rupiah, bukan float.
- Indeks unik untuk kunci idempotensi. Transaksi DB untuk perubahan status + log.
- Backup harian terenkripsi di lokasi terpisah, uji restore berkala.

### 4.6 Infrastruktur

- Firewall: buka hanya 80/443 (dan SSH dari IP terbatas/kunci SSH, tanpa login password). Redis hanya di localhost/jaringan privat dengan password.
- PHP: `expose_php=Off`, `display_errors=Off`, `disable_functions` sesuai kebutuhan, OPcache aktif.
- Update OS dan paket otomatis untuk patch keamanan.
- Cloudflare di depan: proteksi DDoS, aturan rate limit tambahan, Turnstile, sembunyikan IP asal (batasi server hanya menerima dari IP Cloudflare).
- Pisahkan worker antrian (proses terpisah, Supervisor) dari proses web.
- Secret management: `.env` berizin 600, tidak di Git. Rotasi kunci bila ada kecurigaan kebocoran atau saat anggota tim keluar.

### 4.7 Rantai Pasok dan Kode

- `composer audit` dan pemindaian dependensi di CI. Kunci versi (`composer.lock` di-commit).
- Review kode untuk jalur uang (OrderService, PaymentService, FulfillmentService, webhook).
- Tidak ada rahasia di repositori. Aktifkan pemindai rahasia (mis. gitleaks) di CI.
- Akun GitHub dengan 2FA dan branch protection untuk `main`.

---

## 5. Fraud dan Penyalahgunaan

| Skenario | Kontrol |
|---|---|
| Carding | Tunda kartu kredit di MVP. QRIS/VA/e-wallet berdasarkan pembayaran nyata dari rekening/dompet pengguna, risiko jauh lebih rendah |
| Order massal oleh bot | Rate limit, Turnstile adaptif, batas order per ID game/kontak per hari, honeypot |
| Penyalahgunaan promo | Batas per kontak/perangkat, validasi server, kuota total |
| Order ke ID salah (komplain) | Tampilkan konfirmasi nickname bila tersedia, ringkasan sebelum bayar, syarat "kesalahan ID bukan tanggung jawab" yang jelas |
| Refund abuse | Refund hanya ke metode asal, alur persetujuan admin untuk nilai besar |
| Order anomali | Aturan: nominal tidak cocok, banyak order dari satu IP/kontak dalam waktu singkat -> `NEEDS_REVIEW`, tidak otomatis dikirim |

---

## 6. Privasi dan Kepatuhan

- Kumpulkan data seminimal mungkin: kontak (WhatsApp/email), ID game, riwayat order. Jangan minta data yang tidak diperlukan.
- Sediakan Kebijakan Privasi dan Syarat & Ketentuan, jelaskan tujuan, masa simpan, dan kanal permintaan data/penghapusan.
- Tetapkan masa simpan: payload webhook dan log teknis dibersihkan berkala (mis. 90-180 hari), data order mengikuti kebutuhan pembukuan.
- Mask data pribadi di log dan di UI admin (mis. `0812****789`).
- Pendaftaran Penyelenggara Sistem Elektronik (PSE) dan kewajiban terkait data pribadi di Indonesia berlaku. Konsultasikan kepatuhan ke ahli hukum (dokumen ini bukan nasihat hukum).

---

## 7. Logging, Monitoring, dan Insiden

**Dicatat**: login admin (sukses/gagal), perubahan harga/margin, perubahan status order, webhook (valid/tidak valid), aksi refund, perubahan pengaturan.

**Alert** (kirim ke WhatsApp/Telegram/email owner):
- Lonjakan webhook dengan signature tidak valid.
- Saldo Digiflazz di bawah ambang.
- Rasio transaksi gagal melewati ambang.
- Banyak order `NEEDS_REVIEW`.
- Margin negatif terdeteksi.
- Login admin dari lokasi/perangkat baru.
- Error 5xx melonjak, antrian menumpuk.

**Rencana insiden** (tulis dan simulasikan):
1. Kunci: nonaktifkan checkout dan pemenuhan otomatis (saklar di `settings`).
2. Rotasi kredensial yang mungkin bocor (Digiflazz, Midtrans, DB, `.env`, admin).
3. Telusuri log audit dan webhook.
4. Rekonsiliasi order, hubungi pembeli terdampak.
5. Tinjau pasca insiden dan perbaiki akar masalah.

---

## 8. Pengujian Keamanan

- Uji otomatis (unit/feature) untuk: perhitungan harga, idempotensi webhook, signature valid/invalid, transisi status tidak sah, nominal tidak cocok.
- Uji manual: manipulasi harga lewat devtools, replay webhook, webhook palsu, order ganda dengan klik cepat, akses order milik orang lain (IDOR), XSS/SQLi pada semua input.
- Uji beban: pastikan rate limit dan antrian bertahan saat lonjakan.
- Sebelum go-live: pindai dengan alat standar (OWASP ZAP/Nuclei), tinjau konfigurasi server, uji restore backup.
- Berkala: audit dependensi, tinjau akun admin, rotasi kunci.

---

## 9. Checklist Pra-Peluncuran

- [ ] `CI_ENVIRONMENT=production`, debug dan toolbar mati.
- [ ] Docroot ke `public/`, `.env` di luar jangkauan web dan tidak di Git.
- [ ] HTTPS + HSTS aktif, cookie Secure/HttpOnly/SameSite.
- [ ] Webhook Midtrans dan Digiflazz: signature diverifikasi, idempoten, nominal dicocokkan, diuji dengan payload palsu.
- [ ] Harga dihitung server, diuji manipulasi klien.
- [ ] Rate limit aktif pada `/order`, `/login`, `/register`, `/webhook/*`.
- [ ] 2FA admin aktif, path admin non-default, audit log berjalan.
- [ ] Kredensial produksi terpisah dari sandbox/development, dirotasi sebelum launch.
- [ ] Cloudflare aktif, IP asal terkunci, Turnstile adaptif siap.
- [ ] Backup terenkripsi berjalan dan restore sudah diuji.
- [ ] Alert saldo, error, dan anomali terkirim ke owner (sudah diuji).
- [ ] Saklar darurat (matikan checkout/pemenuhan) berfungsi.
- [ ] Halaman Privasi, Syarat, dan kontak CS tayang. Registrasi PSE dan dokumen usaha beres.
- [ ] Uji transaksi nyata bernominal kecil dari awal sampai akhir (bayar -> kirim -> notifikasi -> rekonsiliasi).
