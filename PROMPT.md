# PROMPT.md - Prompt Build Website Top Up (untuk AI coding agent)

Dipakai untuk Antigravity, Claude Code, Cursor, atau agent sejenis.

## Cara pakai

1. Taruh dokumen dan aset di project, misalnya:
   ```
   docs/PRD.md
   docs/design.md
   docs/SECURITY.md
   docs/reference/landing_page.png
   docs/reference/dashboard.png
   docs/logo/            (folder logo SVG)
   ```
   Sesuaikan path pada prompt bila berbeda.
2. Tempel **Prompt Induk** lebih dulu (sekali di awal sesi).
3. Lanjutkan dengan **Fase 1 sampai 6**, satu per satu. Review hasil tiap fase sebelum lanjut. Jangan tempel semuanya sekaligus, agent cenderung dangkal bila diberi terlalu banyak.
4. Bila sesi baru atau konteks agent penuh, tempel lagi Prompt Induk, lalu fase yang sedang dikerjakan.

---

## Prompt Induk (tempel pertama)

```
Kamu adalah senior full-stack engineer (PHP/CodeIgniter 4). Kita membangun website top up game dan produk digital.

SUMBER KEBENARAN (baca semuanya sebelum menulis kode):
- docs/PRD.md : kebutuhan produk, alur, state machine order, model data, route
- docs/design.md : panduan desain, token Tailwind 4, layout landing dan dashboard
- docs/SECURITY.md : kontrol keamanan wajib dan kompromi yang disengaja
- docs/reference/landing_page.png dan docs/reference/dashboard.png : referensi visual (arahan gaya, BUKAN untuk disalin)
- docs/logo/ : logo SVG (icon.svg, logo-horizontal-dark.svg, favicon.svg, dst)

TECH STACK (tetap, jangan diganti):
- PHP 8.2+, CodeIgniter 4 (versi stabil terbaru), CodeIgniter Shield untuk auth
- MySQL/MariaDB (InnoDB), Redis untuk cache, sesi, throttle, dan antrian
- Tailwind CSS 4 (konfigurasi berbasis CSS @theme) lewat standalone CLI atau Vite
- Alpine.js seperlunya, tanpa framework JS berat
- Pembayaran: Midtrans (Snap). Provider produk: Digiflazz. KEDUANYA BELUM ADA AKUN.

ATURAN KERJA:
1. Sebelum coding, tulis ringkasan pemahamanmu (maks 15 baris) dan daftar hal ambigu atau keputusan yang butuh input saya. Tunggu jawaban bila ada yang penting.
2. Kerjakan per fase. Berhenti di akhir tiap fase, tunjukkan apa yang selesai, cara menjalankannya, dan apa yang belum. Jangan lompat ke fase berikutnya sendiri.
3. Karena akun Midtrans dan Digiflazz belum ada: buat PaymentGatewayInterface dan ProviderInterface, dengan implementasi Fake (untuk lokal/tes) dan implementasi Midtrans/Digiflazz (siap sandbox, dibaca dari .env). Pilihan implementasi lewat konfigurasi .env.
4. Jangan pernah hardcode rahasia. Sediakan .env.example lengkap. Jangan commit .env.
5. Controller tipis. Logika di Services (OrderService, PricingService, PaymentService, FulfillmentService, CatalogService). Akses data lewat Models.
6. Perubahan status order hanya lewat state machine di OrderService (transisi tidak sah ditolak, setiap transisi dicatat di order_status_logs, dalam transaksi DB).
7. Harga selalu dihitung ulang di server. Nilai harga dari klien diabaikan.
8. Pekerjaan berat (panggil Digiflazz, kirim notifikasi) lewat antrian, bukan di request pengguna atau di webhook.
9. Ikuti docs/SECURITY.md bagian "Yang Tidak Boleh Dikompromikan" tanpa pengecualian.
10. Ikuti anggaran performa di docs/design.md bagian 10 (JS landing < 100 KB, CLS < 0,1, gambar WebP/AVIF dengan dimensi, font self-host).
11. UI berbahasa Indonesia. Kode, nama class, dan komentar berbahasa Inggris. Dokumen dan pesan commit bebas.
12. TANPA EMOJI di UI, kode, komentar, dan dokumen apa pun. Gunakan ikon SVG.
13. Jangan menyalin artwork, karakter, nama, atau logo dari gambar referensi. Untuk gambar game gunakan placeholder (gradien CSS atau SVG) yang mudah diganti aset resmi nanti.
14. Tulis tes otomatis untuk logika kritis (lihat Fase 3 dan 6). Jalankan tes dan perbaiki sebelum menyatakan fase selesai.
15. Bila ada konflik antar dokumen atau ada hal yang tidak tercakup, tanyakan atau catat sebagai asumsi eksplisit, jangan menebak diam-diam.

Balas dengan ringkasan pemahamanmu dan daftar pertanyaan (bila ada). Jangan menulis kode dulu.
```

---

## Fase 1 - Fondasi

```
FASE 1: Fondasi project.

Kerjakan:
1. Inisialisasi CodeIgniter 4 (appstarter), install Shield, konfigurasi untuk production-ready: CI_ENVIRONMENT lewat .env, timezone Asia/Makassar atau sesuai kebutuhan (tanya bila ragu), bahasa Indonesia.
2. Konfigurasi Redis untuk cache, sesi, dan Throttler. Siapkan antrian (codeigniter4/queue dengan driver Redis, atau worker spark command bila lebih sederhana; jelaskan pilihanmu).
3. Setup Tailwind CSS 4: salin token dari docs/design.md bagian 2 ke file CSS input, siapkan script build dan watch, hasilkan satu file CSS ter-minify. Self-host font Barlow Condensed dan Plus Jakarta Sans (woff2 subset Latin).
4. Layout dasar: app/Views/layouts/public.php dan dashboard.php sesuai struktur di docs/design.md bagian 12. Pasang favicon dan logo dari docs/logo/.
5. Migrations untuk seluruh tabel di docs/PRD.md bagian 9, lengkap dengan indeks dan kunci unik (invoice_no, ref_id, idempotency_key). Kolom uang bertipe integer rupiah atau DECIMAL, bukan float.
6. Seeders: akun owner/operator dummy, 8 game dummy, 4-8 nominal per game, banner dan FAQ dummy.
7. Interface dan implementasi Fake: PaymentGatewayInterface, ProviderInterface. Fake mensimulasikan skenario: sukses, pending lalu sukses, gagal.
8. Filter global: csrf (kecuali webhook), secureheaders, forcehttps (production), invalidchars. Header keamanan sesuai docs/SECURITY.md bagian 4.1.
9. README.md: cara setup lokal di Windows (Laragon), perintah build CSS, menjalankan worker, dan struktur folder. Tanpa emoji.

Selesai bila: aplikasi jalan di lokal, migrate dan seed sukses, CSS terbangun, halaman kosong dengan layout tampil benar.
Berhenti dan laporkan.
```

## Fase 2 - Landing, katalog, halaman produk (UI)

```
FASE 2: Antarmuka publik.

Kerjakan sesuai docs/design.md dan docs/reference/landing_page.png:
1. Landing page dengan 9 seksi (design.md bagian 3): navbar, hero, strip kategori, 4 kartu keunggulan, game populer (kartu miring/skew), promo dan berita, newsletter, footer, tombol bantuan mengambang.
2. Halaman daftar game (/game) dengan pencarian dan filter kategori. Render server-side, cache fragmen daftar di Redis.
3. Halaman produk (/game/{slug}): form 5 langkah dari design.md bagian 5 (ID game + zone, pilih nominal, metode bayar, kontak, ringkasan sticky). Validasi format ID game (regex dari tabel games) di klien dan server. Tombol Bayar belum terhubung ke pembayaran (stub).
4. Halaman konten: cara order, FAQ, syarat, privasi, kontak.
5. Komponen reusable di app/Views/components/ (button, kartu poster, kartu skew, tag, status pill).
6. Mobile-first. Uji lebar 360, 768, 1280. Hormati prefers-reduced-motion.
7. Carousel dan scroll horizontal memakai CSS scroll-snap, bukan pustaka berat.

Selesai bila: tampilan mendekati suasana referensi (hitam-merah, sudut potong), Lighthouse mobile Performa >= 90 dan Aksesibilitas >= 95 pada landing dan halaman produk. Laporkan skor aktual.
Berhenti dan laporkan.
```

## Fase 3 - Order, pembayaran, pemenuhan (jalur uang)

```
FASE 3: Checkout, pembayaran, dan pemenuhan. Ini area paling kritis, ikuti docs/SECURITY.md bagian 2, 4.3, dan 4.4 dengan ketat.

Kerjakan:
1. POST /order: validasi, hitung harga ulang di server (PricingService), simpan price_snapshot, buat invoice_no acak tidak berurutan, idempotency_key, status PENDING_PAYMENT, panggil PaymentGatewayInterface untuk membuat pembayaran (Snap token pada implementasi Midtrans). Throttle per IP dan per kontak.
2. OrderService dengan state machine penuh sesuai docs/PRD.md bagian 8. Transisi di dalam transaksi DB, kunci baris (SELECT ... FOR UPDATE), log ke order_status_logs.
3. POST /webhook/midtrans: simpan payload mentah ke webhook_events, verifikasi signature (SHA512 order_id+status_code+gross_amount+server key) dengan hash_equals, cocokkan nominal, idempoten, balas 200 cepat, taruh job ke antrian.
4. Job FulfillmentJob: panggil ProviderInterface dengan ref_id = invoice_no (unik, tidak berubah saat retry). Tangani Sukses, Pending (polling terjadwal dengan jeda bertahap, bukan transaksi baru), Gagal (menuju FAILED_PROVIDER lalu REFUND_PENDING). Retry hanya untuk error jaringan dan selalu dengan ref_id sama.
5. POST /webhook/digiflazz: verifikasi signature HMAC, idempoten.
6. Spark command terjadwal (cron): sinkron produk dan harga Digiflazz (bukan di request pengguna), expire order tidak dibayar, cek ulang status pending, alert saldo menipis, rekonsiliasi harian.
7. Halaman status order /order/{invoice}: akses lewat token atau kecocokan kontak, tampilkan timeline status, tanpa auto-increment ID di URL.
8. Implementasi Midtrans dan Digiflazz sungguhan harus siap sandbox (baca kredensial dari .env), tetapi seluruh alur harus bisa diuji penuh memakai Fake.
9. Saklar darurat di settings: matikan checkout dan pemenuhan otomatis.

TES WAJIB (PHPUnit):
- perhitungan harga dan margin, harga klien diabaikan
- klik ganda / idempotency_key tidak membuat order ganda
- webhook dengan signature salah ditolak
- webhook valid yang dikirim dua kali tidak menjalankan pemenuhan dua kali
- nominal webhook tidak cocok menghasilkan NEEDS_REVIEW
- transisi status tidak sah ditolak
- skenario provider: sukses, pending lalu sukses, gagal
Jalankan semua tes dan laporkan hasilnya.
Berhenti dan laporkan.
```

## Fase 4 - Akun dan dashboard pembeli

```
FASE 4: Akun dan dashboard.

Kerjakan sesuai docs/design.md bagian 4 dan docs/reference/dashboard.png:
1. Registrasi, login, logout, lupa password, verifikasi email via Shield. Throttle ketat pada endpoint auth.
2. Layout dashboard: sidebar kaca, topbar (pencarian, notifikasi, profil), konten.
3. Halaman: Dashboard (banner carousel + panel "Terakhir Dibeli" + "Mungkin Anda Suka"), Daftar Game, Riwayat Pembelian, Pembayaran, Notifikasi. Tidak ada fitur Friends/Online Players.
4. Otorisasi: pembeli hanya dapat melihat order miliknya (cek kepemilikan pada query, uji IDOR).
5. Simpan ID game favorit untuk checkout lebih cepat.
6. Hubungkan order tamu ke akun bila email/kontak cocok setelah registrasi (opsional, tandai jelas bila ditunda).
7. Di mobile, sidebar menjadi bottom navigation.

Selesai bila: pembeli dapat daftar, login, checkout, dan melihat riwayat. Tes IDOR lulus.
Berhenti dan laporkan.
```

## Fase 5 - Panel admin

```
FASE 5: Panel admin.

Kerjakan sesuai docs/PRD.md bagian 4.5:
1. Login admin terpisah dengan 2FA TOTP wajib, path non-default (konfigurasi lewat .env), sesi pendek, regenerasi ID sesi.
2. Role owner dan operator dengan izin berbeda lewat Shield.
3. Daftar transaksi dengan filter status/tanggal/kontak, halaman detail menampilkan log status, pembayaran, dan transaksi provider.
4. Aksi manual: cek ulang status, retry (dengan ref_id sama), tandai refund. Aksi sensitif minta konfirmasi password ulang.
5. Kelola game, nominal, margin (persentase atau nominal), banner, FAQ, pengaturan. Guard: produk dengan margin negatif otomatis disembunyikan dan memicu alert.
6. Laporan omzet dan margin per periode dengan ekspor CSV.
7. Audit log untuk semua aksi admin (siapa, apa, sebelum/sesudah, IP).
8. Mask kontak pembeli di daftar (mis. 0812****789), tampil penuh hanya di detail untuk owner.

Selesai bila: seluruh fitur P0 admin di PRD berjalan dan tercatat di audit log.
Berhenti dan laporkan.
```

## Fase 6 - Hardening, uji, dan kesiapan produksi

```
FASE 6: Hardening dan kesiapan produksi.

Kerjakan:
1. Audit mandiri terhadap docs/SECURITY.md: buat tabel status tiap kontrol wajib (sudah / belum / sebagian) beserta bukti (file dan baris). Perbaiki semua yang belum.
2. Uji manual dan otomatis: manipulasi harga dari devtools, replay webhook, webhook palsu, order ganda, akses order orang lain (IDOR), XSS dan SQL injection pada semua input.
3. CSP: mulai Report-Only, lalu siapkan versi ketat dengan nonce atau hash, dokumentasikan perbedaannya.
4. Rate limit final per endpoint dan dokumentasikan angkanya.
5. Caching: halaman publik, fragmen katalog, aturan purge saat admin mengubah konten.
6. Konfigurasi deployment: contoh Nginx (docroot ke public/, header keamanan, gzip/brotli, cache aset), PHP-FPM + OPcache, Supervisor untuk worker, cron untuk spark command, rotasi log.
7. Skrip uji beban (k6) untuk landing, katalog, dan POST /order. Laporkan hasilnya dan titik lemah.
8. Dokumen OPERASIONAL.md: prosedur insiden (saklar darurat, rotasi kredensial), rekonsiliasi, backup dan restore, checklist go-live dari docs/SECURITY.md bagian 9.
9. Sebelum go-live: instruksi mengganti Fake menjadi Midtrans/Digiflazz sandbox lalu produksi, dan daftar uji transaksi nyata nominal kecil.

Selesai bila: seluruh tes lulus, tabel audit tidak memiliki item "belum", dan dokumen operasional lengkap.
```

---

## Prompt tambahan (pakai bila perlu)

### Review keamanan independen

```
Lakukan review keamanan seperti penguji penetrasi pada kode di folder app/. Fokus: OrderService, PaymentService, FulfillmentService, controller webhook, filter, dan auth admin. Cari: manipulasi harga, race condition pada webhook, kirim ganda, IDOR, bypass 2FA, kebocoran rahasia di log, SQL injection, XSS. Untuk tiap temuan: tingkat keparahan, file dan baris, cara eksploitasi singkat, dan perbaikan konkret. Jangan mengubah kode dulu, laporkan saja.
```

### Penyesuaian desain terhadap referensi

```
Bandingkan hasil halaman [NAMA HALAMAN] dengan docs/reference/[landing_page.png | dashboard.png]. Tulis daftar selisih yang spesifik (warna, spasi, bentuk, tipografi, komposisi), lalu perbaiki yang paling terlihat dampaknya. Tetap patuhi anggaran performa di docs/design.md bagian 10. Jangan menyalin artwork referensi.
```

### Saat agent keluar jalur

```
Berhenti. Kamu menyimpang dari docs/[PRD.md | design.md | SECURITY.md] pada bagian [BAGIAN]. Baca ulang bagian itu, jelaskan di mana kamu menyimpang, lalu perbaiki sesuai dokumen. Jika menurutmu dokumen perlu diubah, jelaskan alasannya dan tunggu persetujuan saya.
```
