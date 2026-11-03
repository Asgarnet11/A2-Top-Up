# PRD - Website Top Up Game dan Produk Digital

Versi: 0.1 (draft awal)
Nama brand: [NAMA_BRAND] (placeholder)
Dokumen terkait: `design.md` (panduan desain), `SECURITY.md` (keamanan)

---

## 1. Ringkasan

Website top up untuk game, voucher, dan produk digital lain. Pembeli memilih produk, mengisi ID game, membayar lewat Midtrans, lalu produk dikirim otomatis lewat Digiflazz. Fokus utama: **cepat** (halaman katalog dan checkout ringan), **otomatis** (tanpa intervensi admin untuk transaksi normal), dan **aman secukupnya** (kontrol wajib di jalur uang, kompromi di area lain, lihat `SECURITY.md`).

### Tujuan

1. Pembeli bisa menyelesaikan top up dalam kurang dari 60 detik dari membuka halaman produk sampai membayar.
2. Lebih dari 95% transaksi berbayar terkirim otomatis tanpa campur tangan admin.
3. Tidak ada transaksi yang terkirim tanpa pembayaran terverifikasi, dan tidak ada pembayaran yang "hilang" tanpa tercatat.
4. Stabil saat lonjakan trafik (promo, rilis event game).

### Bukan tujuan (MVP)

- Saldo/wallet pengguna (menimbulkan beban regulasi uang elektronik dan risiko fraud lebih besar).
- Marketplace akun game, joki, atau jual beli item antar pengguna.
- Pembayaran kartu kredit (risiko chargeback; aktifkan setelah operasional matang).
- Aplikasi mobile native. Web harus mobile-first.
- Fitur sosial seperti "Friends" dan "Online Players" pada gambar referensi dashboard. Hanya diadopsi gaya visualnya.

---

## 2. Persona

| Persona | Kebutuhan | Catatan |
|---|---|---|
| Pembeli tamu (guest) | Top up cepat tanpa daftar | Mayoritas pengguna. Wajib bisa checkout tanpa akun, cukup ID game dan nomor WhatsApp/email |
| Pembeli terdaftar | Riwayat transaksi, simpan ID game, notifikasi | Dashboard sesuai referensi visual |
| Admin/Operator | Pantau transaksi, atur harga/margin, tangani transaksi gagal | Panel admin terpisah |
| Owner | Laporan omzet, margin, saldo Digiflazz | Dashboard ringkas + alert saldo menipis |

---

## 3. User Flow Utama

**Checkout (tamu atau terdaftar)**

1. Landing page atau katalog -> pilih game.
2. Halaman produk: isi ID game (+ server/zone bila perlu) -> pilih nominal -> pilih metode bayar -> isi kontak (WhatsApp/email).
3. Ringkasan pesanan (harga final dari server) -> tombol "Bayar".
4. Server membuat order (status `PENDING_PAYMENT`) dan Snap token Midtrans -> popup/redirect Midtrans.
5. Pembeli membayar -> Midtrans mengirim notifikasi ke webhook.
6. Webhook terverifikasi -> order `PAID` -> job antrian memanggil Digiflazz -> status `PROCESSING`.
7. Digiflazz membalas sukses (sinkron atau lewat webhook) -> order `SUCCESS` -> notifikasi WhatsApp/email -> halaman status order menampilkan hasil.
8. Jika gagal -> order `FAILED_PROVIDER` -> prosedur refund/retry (lihat bagian 8).

**Cek status order**: pembeli tamu cukup memasukkan nomor invoice + kontak yang dipakai.

---

## 4. Kebutuhan Fungsional

Prioritas: **P0** wajib MVP, **P1** sebaiknya MVP, **P2** fase berikutnya.

### 4.1 Katalog dan Landing

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Landing page sesuai arah desain (hero, strip platform/kategori, 4 kartu keunggulan, daftar game unggulan, berita/promo, form newsletter, footer) | P0 |
| FR-02 | Daftar game dengan pencarian dan filter kategori (cache, halaman pertama dirender server-side) | P0 |
| FR-03 | Halaman produk: form ID game, pilihan nominal, harga, estimasi proses | P0 |
| FR-04 | Validasi format ID game di sisi klien dan server (regex per game). Cek nickname lewat provider bila tersedia | P1 |
| FR-05 | Banner/promo yang dikelola admin | P1 |
| FR-06 | Halaman konten: cara order, FAQ, syarat, privasi, kontak | P0 |

### 4.2 Pemesanan dan Pembayaran

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-10 | Checkout tamu tanpa akun | P0 |
| FR-11 | Harga selalu dihitung ulang di server dari database. Nilai dari klien tidak dipercaya | P0 |
| FR-12 | Pembuatan order idempoten (kunci idempotensi per percobaan checkout agar klik ganda tidak membuat order ganda) | P0 |
| FR-13 | Integrasi Midtrans Snap: QRIS, Virtual Account bank, e-wallet. Batas waktu bayar bisa diatur (default 30-60 menit) | P0 |
| FR-14 | Webhook Midtrans dengan verifikasi signature, idempoten, dan konfirmasi status ke API Midtrans | P0 |
| FR-15 | Order kedaluwarsa otomatis bila tidak dibayar | P0 |
| FR-16 | Kode promo/voucher diskon sederhana | P2 |

### 4.3 Pemenuhan (Digiflazz)

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-20 | Sinkronisasi daftar produk dan harga dasar dari Digiflazz secara terjadwal (bukan saat request pengguna) | P0 |
| FR-21 | Margin per produk atau per kategori (persentase/nominal) yang diatur admin | P0 |
| FR-22 | Eksekusi transaksi lewat antrian (job) dengan `ref_id` unik dan retry aman | P0 |
| FR-23 | Webhook Digiflazz dengan verifikasi signature | P0 |
| FR-24 | Penanganan status `Pending` dengan pengecekan ulang terjadwal memakai `ref_id` yang sama | P0 |
| FR-25 | Produk otomatis dinonaktifkan di katalog bila provider melaporkan produk gangguan/habis | P1 |
| FR-26 | Alert saat saldo Digiflazz di bawah ambang batas | P1 |

### 4.4 Akun dan Dashboard Pembeli

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-30 | Registrasi/login (email + password, verifikasi email). Login sosial opsional | P1 |
| FR-31 | Dashboard: ringkasan, riwayat transaksi, game terakhir/favorit, ID game tersimpan, notifikasi | P1 |
| FR-32 | Rekomendasi "Mungkin Anda Suka" berdasarkan game populer atau riwayat | P2 |
| FR-33 | Pengguna tamu yang kemudian mendaftar dengan email sama dapat melihat riwayat lamanya | P2 |

### 4.5 Admin

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-40 | Login admin dengan 2FA wajib | P0 |
| FR-41 | Daftar transaksi dengan filter status/tanggal/kontak, detail log provider dan pembayaran | P0 |
| FR-42 | Aksi manual: cek ulang status, retry, tandai refund | P0 |
| FR-43 | Kelola game, nominal, margin, banner, FAQ | P0 |
| FR-44 | Laporan omzet, margin, jumlah transaksi per periode (ekspor CSV) | P1 |
| FR-45 | Audit log semua aksi admin | P0 |
| FR-46 | Role: owner, operator (akses terbatas) | P1 |

---

## 5. Kebutuhan Non-Fungsional

### Performa

| Metrik | Target |
|---|---|
| LCP landing/katalog (4G, perangkat menengah) | < 2,5 detik |
| TTFB halaman terkenal cache | < 300 ms |
| JavaScript landing page (terkompresi) | < 100 KB |
| Waktu respons endpoint pembuatan order (di luar Midtrans) | < 500 ms p95 |
| Webhook (Midtrans/Digiflazz) | balas HTTP 200 < 1 detik, kerja berat di job antrian |

### Ketersediaan dan skalabilitas

- Aplikasi stateless: sesi dan cache di Redis, file upload di object storage atau folder terpisah, sehingga bisa ditambah instance di belakang load balancer.
- Pemisahan beban: halaman publik (cache agresif), jalur checkout (tanpa cache), webhook (ringan dan idempoten), worker antrian (proses terpisah).
- Target awal: 99,5% uptime. Backup database harian + point-in-time bila memungkinkan.
- Uji beban sebelum launch (k6 atau sejenisnya): minimal simulasi lonjakan 10x trafik normal pada landing dan katalog.

### Keandalan transaksi

- Setiap perubahan status order dalam transaksi database dan tercatat di tabel log status.
- Tidak ada pengiriman produk dua kali untuk satu order (kunci unik `ref_id`, status guard).
- Rekonsiliasi harian: cocokkan order vs Midtrans vs Digiflazz, tandai selisih.

---

## 6. Arsitektur dan Tech Stack

| Lapisan | Pilihan | Alasan |
|---|---|---|
| Backend | CodeIgniter 4 (PHP 8.2+) | Ringan, cepat, sesuai preferensi |
| Auth | CodeIgniter Shield | Resmi dari tim CI4: hashing, sesi, throttle login, grup/izin |
| Frontend | Server-rendered view CI4 + Tailwind CSS 4 + Alpine.js (opsional) | JS minimal demi kecepatan |
| Build CSS | Tailwind 4 standalone CLI atau Vite | Standalone CLI tidak memerlukan Node di server |
| Database | MySQL 8 / MariaDB (InnoDB) | Sudah dikuasai |
| Cache/sesi/antrian | Redis | Cache katalog, sesi, rate limit, queue |
| Antrian job | Paket `codeigniter4/queue` (driver Redis) atau worker spark command + Supervisor | Pemanggilan Digiflazz tidak boleh di request pengguna |
| Penjadwal | Cron memanggil `php spark` command | Sinkron produk, expire order, cek status pending, rekonsiliasi |
| Web server | Nginx + PHP-FPM, OPcache aktif | Docroot hanya folder `public/` |
| CDN/WAF | Cloudflare (gratis cukup untuk awal) | Cache aset, proteksi DDoS dasar, Turnstile |
| Panel admin | View CI4 sendiri (kontrol penuh) atau modul terpisah | Pilih saat implementasi |
| Penyimpanan gambar | Folder `public/uploads` + konversi WebP/AVIF | Ukuran kecil |
| Monitoring | Log terstruktur + Sentry (opsional) + uptime monitor | Deteksi dini |

### Prinsip arsitektur

1. **Adapter pattern** karena akun Digiflazz dan Midtrans belum ada: buat `ProviderInterface` dan `PaymentGatewayInterface`, dengan implementasi `Fake` untuk pengembangan lokal dan `Digiflazz`/`Midtrans` untuk sandbox/produksi. Pengembangan tidak perlu menunggu akun.
2. **Service layer**: controller tipis. Logika di `OrderService`, `PricingService`, `FulfillmentService`, `PaymentService`.
3. **State machine eksplisit** untuk order (bagian 8). Transisi tidak sah ditolak.
4. **Webhook cepat**: verifikasi signature -> simpan payload mentah -> taruh job -> balas 200.

---

## 7. Integrasi Eksternal

> Catatan: rincian di bawah berdasarkan pemahaman umum dokumentasi kedua layanan. Karena akun belum ada, **verifikasi ulang** ke dokumentasi resmi (docs.digiflazz.com dan docs.midtrans.com) saat mendaftar, terutama nama endpoint, format signature, dan batas pemanggilan.

### 7.1 Digiflazz

| Fungsi | Gambaran |
|---|---|
| Cek saldo | POST ke endpoint cek saldo, signature MD5 dari username + API key + kata kunci tertentu |
| Daftar harga | POST ke endpoint price list (prepaid). Panggil terjadwal dan simpan di database, **jangan** dipanggil per request pengguna. Ada pembatasan frekuensi, hormati |
| Transaksi | POST dengan `buyer_sku_code`, `customer_no` (ID game, gabungan zone bila perlu), `ref_id` unik, `sign` (MD5 username + API key + ref_id) |
| Status akhir | `Sukses`, `Pending`, `Gagal` (plus kode `rc`). Pengiriman ulang dengan `ref_id` sama dipakai untuk cek status, bukan membuat transaksi baru |
| Webhook | Callback ber-signature (HMAC) ke URL kita. Verifikasi signature, dan batasi sumber IP sesuai daftar resmi Digiflazz bila tersedia |
| Mode uji | Gunakan development key/flag testing selama pengembangan. Pisahkan kredensial dev dan produksi |

Aturan bisnis:
- `ref_id` = nomor invoice internal (unik, tidak berubah saat retry).
- Retry hanya untuk kegagalan jaringan/timeout dan **selalu dengan `ref_id` yang sama**.
- Status `Pending` tidak boleh di-retry sebagai transaksi baru; polling status dengan jeda bertahap.
- Harga jual = harga dasar terbaru saat sinkron + margin. Harga yang dibayar pembeli dikunci (snapshot) di order.
- Bila harga dasar naik di atas harga jual (margin negatif), produk otomatis disembunyikan sampai dihitung ulang.

### 7.2 Midtrans

| Fungsi | Gambaran |
|---|---|
| Pembuatan pembayaran | Snap API dari server (Server Key tidak pernah ke klien), `order_id` = nomor invoice, `gross_amount` dari server |
| Notifikasi | HTTP notification ke endpoint webhook. Verifikasi `signature_key` (SHA512 dari order_id + status_code + gross_amount + Server Key) |
| Konfirmasi | Setelah signature valid, opsional tanya API status Midtrans sebelum menandai `PAID` |
| Status | `pending`, `settlement`, `capture`, `deny`, `cancel`, `expire`, `refund` dipetakan ke status internal |
| Mode | Sandbox dulu, produksi setelah verifikasi bisnis Midtrans selesai |

Aturan bisnis:
- Webhook idempoten: notifikasi yang sama diterima berulang tidak mengubah hasil.
- Cocokkan nominal webhook dengan nominal order. Tidak sama -> tandai `NEEDS_REVIEW`, jangan kirim produk.
- Metode awal: QRIS, VA, e-wallet. Kartu kredit ditunda.

---

## 8. State Machine Order

```
PENDING_PAYMENT --(bayar sukses terverifikasi)--> PAID --(job dikirim)--> PROCESSING
PENDING_PAYMENT --(kedaluwarsa/batal)--> EXPIRED / CANCELED

PROCESSING --(Digiflazz Sukses)--> SUCCESS
PROCESSING --(Digiflazz Pending)--> PROCESSING (polling status)
PROCESSING --(Digiflazz Gagal)--> FAILED_PROVIDER --> REFUND_PENDING --> REFUNDED
PAID/PROCESSING --(anomali nominal/duplikat)--> NEEDS_REVIEW (manual admin)
```

Aturan kegagalan:
- **Gagal setelah bayar**: coba produk setara/alternatif provider hanya jika diatur admin; selain itu refund ke pembeli lewat Midtrans/manual dan beri notifikasi. Batas waktu SLA penanganan didefinisikan di halaman syarat.
- Setiap transisi dicatat (waktu, sumber: webhook/job/admin, payload ringkas).

---

## 9. Model Data (ringkas)

| Tabel | Isi utama |
|---|---|
| `users` (Shield) | akun pembeli dan admin, grup |
| `games` | nama, slug, kategori, gambar, status, aturan format ID (regex), butuh zone/server |
| `products` | `game_id`, nama nominal, `provider_sku`, `base_price`, `margin_type`, `margin_value`, `sell_price`, status, urutan |
| `product_price_history` | perubahan harga dasar/jual untuk audit |
| `orders` | `invoice_no` (unik), `user_id` nullable, kontak, `game_id`, `product_id`, `customer_no`, `price_snapshot`, `fee`, `total`, status, `idempotency_key` (unik), timestamps |
| `order_status_logs` | riwayat transisi |
| `payments` | `order_id`, `gateway`, `gateway_ref`, metode, status, nominal, payload ringkas |
| `provider_transactions` | `order_id`, `ref_id` (unik), request/response ringkas, `rc`, status, `sn` (serial number) |
| `webhook_events` | sumber, payload mentah, signature valid/tidak, diproses/tidak, hash (anti duplikat) |
| `banners`, `pages`, `faqs` | konten |
| `audit_logs` | aksi admin: siapa, apa, sebelum/sesudah, IP |
| `settings` | margin default, ambang saldo, jam operasional, kunci fitur |

Indeks penting: `orders(invoice_no)`, `orders(status, created_at)`, `orders(contact)`, `provider_transactions(ref_id)`, `payments(gateway_ref)`, `products(game_id, status)`.

---

## 10. Halaman dan Route (usulan)

| Area | Route | Cache |
|---|---|---|
| Landing | `/` | Cache halaman penuh (CDN + cache aplikasi), purge saat konten berubah |
| Katalog | `/game`, `/game/{slug}` | Cache fragmen daftar nominal |
| Checkout | `POST /order` | Tanpa cache, CSRF + throttle |
| Status order | `/order/{invoice}` (dengan token/kontak) | Tanpa cache |
| Webhook | `POST /webhook/midtrans`, `POST /webhook/digiflazz` | Tanpa cache, tanpa CSRF, signature wajib |
| Dashboard | `/dashboard`, `/dashboard/transaksi`, `/dashboard/favorit`, `/dashboard/notifikasi` | Per pengguna |
| Auth | `/login`, `/register`, `/logout` | - |
| Admin | `/admin/...` (path non-default + 2FA) | - |
| Konten | `/cara-order`, `/faq`, `/syarat`, `/privasi`, `/kontak` | Cache |

Adaptasi menu dashboard dari referensi: My Dashboard -> **Dashboard**; Game's List -> **Daftar Game**; Explore Store -> **Jelajahi**; Purchased -> **Riwayat Pembelian**; Payments -> **Pembayaran**; Notification -> **Notifikasi**; "Friends/Online Players" tidak dibuat.

---

## 11. Metrik Keberhasilan

- Konversi: kunjungan produk -> pembayaran (target awal > 8%).
- Tingkat sukses otomatis (`SUCCESS` / `PAID`) > 95%.
- Median waktu `PAID` -> `SUCCESS` < 30 detik.
- Order `NEEDS_REVIEW` < 1% dari total.
- Core Web Vitals "good" untuk landing dan produk.
- Selisih rekonsiliasi harian = 0 atau terdokumentasi.

---

## 12. Risiko dan Asumsi

| Risiko | Mitigasi |
|---|---|
| Akun Digiflazz/Midtrans belum ada, jadwal tak pasti | Adapter + implementasi Fake, uji alur penuh lokal; daftar akun paralel dengan pengembangan |
| Verifikasi bisnis Midtrans produksi butuh dokumen usaha | Siapkan NIB/legalitas dan data rekening lebih awal |
| Saldo Digiflazz habis saat ramai | Alert saldo, top up deposit terjadwal, auto-sembunyikan produk bila saldo kurang |
| Harga dasar berubah cepat, margin negatif | Sinkron berkala, guard margin minimum, alert admin |
| Fraud (carding, order palsu, penyalahgunaan promo) | Lihat `SECURITY.md` bagian fraud, batas order, Turnstile adaptif |
| Aset gambar game (hak cipta) | Pakai materi resmi publisher/press kit atau ilustrasi sendiri. Gambar referensi hanya arahan gaya, **jangan** dipakai ulang di produksi |
| Lonjakan trafik | Cache + CDN, worker terpisah, uji beban |
| Kewajiban hukum (PSE, perlindungan data pribadi, syarat layanan) | Daftarkan sebagai Penyelenggara Sistem Elektronik, siapkan kebijakan privasi/syarat. Konsultasikan ke ahli hukum (dokumen ini bukan nasihat hukum) |

Asumsi: operasional di Indonesia, mata uang Rupiah, bahasa Indonesia (i18n bisa ditambah kemudian), satu penyedia produk (Digiflazz) dan satu gateway (Midtrans) pada MVP.

---

## 13. Roadmap

| Fase | Isi |
|---|---|
| 0. Fondasi | Setup CI4 + Shield + Redis, Tailwind 4, skeleton adapter + Fake, skema database, CI/CD dasar |
| 1. Katalog | Landing, katalog, halaman produk, admin kelola game/produk, sinkron (Fake lalu Digiflazz sandbox) |
| 2. Transaksi | Checkout, Midtrans sandbox, webhook, antrian fulfillment, state machine, notifikasi |
| 3. Akun | Registrasi/login, dashboard pembeli, riwayat |
| 4. Hardening | Rate limit, fraud rules, audit log, 2FA admin, uji beban, uji keamanan, rekonsiliasi |
| 5. Go-live | Akun produksi Digiflazz/Midtrans, uji transaksi nyata nominal kecil, monitoring, soft launch |
| 6. Lanjutan | Promo/voucher, rekomendasi, laporan lanjutan, metode bayar tambahan |

---

## 14. Pertanyaan Terbuka

1. Nama brand dan domain?
2. Apakah checkout tamu diizinkan penuh, atau mewajibkan akun untuk transaksi di atas nominal tertentu?
3. Kebijakan refund jika produk gagal terkirim: otomatis ke metode bayar asal, atau manual oleh admin?
4. Siapa yang menangani CS (WhatsApp) dan jam operasionalnya?
5. Target jumlah transaksi per hari di 3 bulan pertama (menentukan ukuran server)?
