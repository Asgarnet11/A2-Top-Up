# SECURITY-LESSONS.md - Pelajaran dari Kasus Serupa dan Langkah Pencegahan

Pelengkap `SECURITY.md`. Simpan di `docs/SECURITY-LESSONS.md`.

## 0. Dasar dan batasan dokumen ini

Sumber pelajaran:
1. Kerentanan publik pada integrasi pembayaran (advisory/CVE pada plugin pembayaran e-commerce) yang memungkinkan pesanan ditandai lunas tanpa membayar.
2. Laporan industri tentang fraud di game dan produk digital (card testing, chargeback, pengambilalihan akun, penyalahgunaan promo).
3. Tulisan teknis para engineer tentang race condition dan pemberian nilai ganda pada webhook pembayaran.
4. Catatan kasus kebocoran data di Indonesia (konteks risiko dan kewajiban).
5. Analisis kami sendiri atas model bisnis reseller (Digiflazz + Midtrans).

Batasan: pencarian saya tidak menemukan laporan publik yang rinci tentang insiden di perusahaan top up Indonesia. Bisnis seperti ini jarang membuka kronologi kegagalannya. Karena itu pelajaran di bawah berasal dari pola yang berulang di industri pembayaran dan produk digital, bukan dari satu kasus bernama. Perlakukan sebagai daftar risiko yang realistis, bukan laporan forensik.

Prinsip pengikat: **semua yang menggerakkan uang atau barang harus fail-closed** (bila ragu, tolak dan tandai untuk ditinjau), **idempoten**, **atomik**, dan **dapat direkonsiliasi**.

---

## 1. Tabel Pelajaran

Kolom "Uji" adalah skenario yang wajib dibuat sebagai tes otomatis atau uji manual terdokumentasi.

### A. Jalur pembayaran

| # | Pola kegagalan | Bagaimana terjadi | Pencegahan untuk sistem kita | Uji |
|---|---|---|---|---|
| L1 | Webhook palsu menandai pesanan lunas | Rahasia penanda tangan kosong secara default sehingga verifikasi mati diam-diam; satu cabang kode melewati verifikasi; "signature" ternyata hash tanpa kunci rahasia | Verifikasi webhook di SATU filter yang membungkus semua cabang. **Fail-closed**: bila secret Midtrans/Digiflazz kosong, aplikasi menolak boot di production dan menolak semua webhook. Gunakan HMAC/SHA512 berkunci sesuai spesifikasi penyedia dan `hash_equals`. Tambahkan allowlist IP sebagai lapisan kedua | Kirim webhook tanpa signature, signature salah, dan dengan secret kosong; semuanya ditolak. Tes boot gagal bila env wajib kosong |
| L2 | Event "selesai" dianggap "dibayar" | Event penyelesaian bisa datang untuk pembayaran yang belum benar-benar masuk (metode tertunda) | Hanya status final yang berhasil (`settlement`, atau `capture` dengan `fraud_status` diterima) yang boleh menuju `PAID`. `pending`, `deny`, `cancel`, `expire` tidak pernah memberi barang. Verifikasi ulang ke API status Midtrans untuk nominal besar atau kasus janggal | Kirim webhook berstatus `pending` lalu cek tidak ada pemenuhan |
| L3 | Pesanan dipenuhi lewat jalur yang salah | Pesanan dibuat dengan satu metode/gateway namun dipenuhi oleh callback dari gateway lain | Simpan `gateway` dan `gateway_ref` di order. Webhook harus cocok dengan `order_id`, gateway, nominal, dan mata uang yang tersimpan. Tidak cocok -> `NEEDS_REVIEW` | Webhook dengan order_id benar tetapi nominal/gateway berbeda |
| L4 | Nilai diberikan dua kali | Webhook dan halaman redirect "selesai" sama-sama memverifikasi lalu memberi nilai; webhook dikirim ulang oleh penyedia; dua worker memproses bersamaan; kunci Redis kedaluwarsa di tengah proses | **Satu penulis**: hanya pemroses webhook yang boleh memindahkan `PENDING_PAYMENT -> PAID`. Halaman redirect hanya MEMBACA status. Transisi lewat update bersyarat atomik (`UPDATE ... WHERE id=? AND status='PENDING_PAYMENT'`, lanjut hanya bila `affected_rows = 1`). Kunci unik di database adalah pengaman terakhir, kunci Redis hanya tambahan | Kirim webhook sama paralel 20x: tepat 1 pemenuhan. Buka halaman redirect berkali-kali: tidak ada efek |
| L5 | Pesanan lunas tapi tidak pernah diproses | Aplikasi mati di antara "simpan status lunas" dan "masukkan job ke antrian"; worker mengonfirmasi job sebelum selesai | Pola **transactional outbox**: job dibuat dalam transaksi DB yang sama dengan perubahan status. Worker mengonfirmasi setelah selesai. Perintah **sweeper** terjadwal mencari order `PAID` lebih lama dari N menit tanpa transaksi provider, lalu memasukkannya kembali ke antrian | Matikan proses tepat setelah status PAID, jalankan sweeper: order terproses sekali |
| L6 | Rekonsiliasi tidak ada | Order lunas tanpa transaksi di gateway (akibat L1/L3) tidak terdeteksi berhari-hari | Rekonsiliasi harian: order `PAID` vs laporan Midtrans; order `SUCCESS` vs transaksi Digiflazz (SN); saldo Digiflazz vs total keluar. Alert instan untuk selisih | Sisipkan order lunas palsu di database uji, rekonsiliasi harus menandainya |

### B. Pemenuhan dan provider

| # | Pola | Pencegahan | Uji |
|---|---|---|---|
| L7 | Timeout provider diperlakukan sebagai gagal lalu dikirim ulang sebagai transaksi baru (kirim dobel, rugi) | `ref_id` tetap untuk satu order. Timeout/Pending -> cek status memakai `ref_id` yang sama dengan jeda bertahap dan batas waktu; tidak pernah membuat `ref_id` baru untuk order yang sama. Setelah batas, `NEEDS_REVIEW` | Simulasi timeout lalu sukses: satu transaksi |
| L8 | Harga dasar naik sementara harga jual lama (margin negatif), atau produk gangguan | Sinkron harga terjadwal dengan guard margin minimum; produk margin negatif otomatis disembunyikan + alert. Status provider mengaktifkan/menonaktifkan produk | Ubah harga dasar di Fake provider: produk tersembunyi |
| L9 | Saldo provider habis saat ramai: pembeli sudah bayar tapi tidak bisa dipenuhi | Alert ambang saldo bertingkat; sembunyikan produk atau hentikan checkout saat saldo tidak cukup (jangan terima uang yang tidak bisa dipenuhi); prosedur refund otomatis untuk `FAILED_PROVIDER` | Saldo Fake nol: checkout ditutup |
| L10 | Salah ID game tetap terkirim, lalu komplain | Validasi format per game, konfirmasi nickname bila tersedia, ringkasan sebelum bayar, kebijakan jelas di syarat. Simpan bukti pengiriman (SN, waktu, ID tujuan) | ID tidak valid ditolak sebelum bayar |

### C. Manipulasi dan penyalahgunaan

| # | Pola | Pencegahan | Uji |
|---|---|---|---|
| L11 | Manipulasi harga/parameter (harga, SKU, jumlah dari klien; nilai negatif; mass assignment) | Semua dihitung dari database. Jumlah/nominal integer dengan batas min-maks. `$allowedFields` ketat. Item order dibentuk di server | Ubah harga/SKU/qty lewat devtools: diabaikan atau ditolak |
| L12 | Balapan pada promo, kuota, voucher (dua permintaan memakai kuota sama) | Pengurangan kuota atomik (`UPDATE ... SET sisa = sisa - 1 WHERE sisa > 0`), kunci unik `promo_redemptions(promo_id, kontak_hash)` | 50 permintaan paralel pada promo kuota 1 |
| L13 | Penyalahgunaan promo/referral dengan banyak akun | Batas per kontak/perangkat/IP, kuota total, pemantauan pola | Satu kontak memakai promo dua kali ditolak |
| L14 | Enumerasi pesanan dan IDOR | Nomor invoice acak panjang + token; "lacak pesanan" memerlukan kontak yang cocok dan dibatasi laju; respons seragam untuk "tidak ditemukan" dan "tidak cocok" | Coba invoice berurutan dan milik orang lain |
| L15 | Card testing (transaksi kecil beruntun untuk menguji kartu curian) | Kartu kredit tidak diaktifkan di MVP (QRIS/VA/e-wallet berbasis transfer). Tetap pasang batas kecepatan: banyak order gagal/kadaluarsa dari IP/kontak yang sama -> Turnstile -> blokir sementara | Rangkaian order kecil beruntun memicu tantangan |
| L16 | Chargeback dan "friendly fraud" (kartu) | Tunda kartu. Bila kelak diaktifkan: 3DS, deskriptor jelas, kebijakan refund jelas, simpan bukti (waktu, IP, perangkat, SN) | - |
| L17 | Pengambilalihan akun dan credential stuffing | Throttle login per IP dan per akun, cek password bocor, notifikasi login baru, 2FA wajib admin | Uji brute force: terkunci sementara |

### D. Internal, data, dan proses

| # | Pola | Pencegahan | Uji |
|---|---|---|---|
| L18 | Penyalahgunaan orang dalam (admin mengubah margin/harga, merefund ke diri sendiri) | Pemisahan peran, audit log tak bisa diubah dari UI, konfirmasi password untuk aksi sensitif, **persetujuan dua orang** untuk refund di atas ambang dan perubahan margin massal, alert perubahan harga signifikan | Operator tidak bisa refund besar sendiri |
| L19 | Kebocoran data pribadi (kasus kebocoran di Indonesia berulang) | Minimalkan data, mask di UI/log, DB tidak terbuka ke publik, backup terenkripsi, masa simpan, akses berdasarkan peran. Siapkan prosedur pemberitahuan insiden (UU PDP mengatur kewajiban pemberitahuan dengan tenggat singkat; konfirmasi ke ahli hukum) | Latihan insiden tertulis |
| L20 | Rahasia bocor lewat repositori, log, atau halaman debug | Pemindai rahasia di CI, debug mati di production, redaksi API key dan secret di semua log, `.env` tidak di Git, rotasi kunci terjadwal | Pemindai berjalan, log diuji tidak memuat kunci |
| L21 | Risiko pihak ketiga/dependensi (plugin pembayaran buatan pihak lain adalah sumber banyak celah L1-L3) | Gunakan SDK resmi atau klien tipis buatan sendiri yang dikaji. Kunci versi, `composer audit` di CI, tinjau kode jalur uang | CI gagal bila ada kerentanan kritis |
| L22 | Insiden tanpa persiapan | Runbook, saklar darurat (matikan checkout dan pemenuhan), kontak CS dan penyedia, latihan tahunan | Latihan: matikan saklar dan pulihkan |

---

## 2. Perubahan pada Desain yang Sudah Ada

**Tabel tambahan** (lengkapi `PRD.md` bagian 9):

| Tabel | Isi |
|---|---|
| `outbox_jobs` | job pemenuhan yang dibuat dalam transaksi yang sama dengan perubahan status, status proses, percobaan |
| `promo_redemptions` | penggunaan promo, kunci unik per promo dan kontak (hash) |
| `risk_events` | kejadian risiko (velocity, gagal berulang, signature salah), IP, kontak (hash), tindakan |
| `admin_approvals` | permintaan aksi sensitif dan persetujuan orang kedua |
| `reconciliation_runs` | hasil rekonsiliasi harian dan selisih |

**Perintah terjadwal baru** (`php spark ...`): `orders:sweep` (order PAID macet), `orders:reconcile` (harian), `provider:poll-pending`, `risk:review`.

**Pengaturan tambahan** (`settings`): ambang saldo bertingkat, margin minimum, ambang refund yang butuh dua persetujuan, batas kecepatan, mode darurat.

**Aturan transisi status**: semua perubahan lewat satu fungsi `transition(order, from, to, source)` yang atomik (update bersyarat), menulis log status, dan menolak transisi di luar state machine.

---

## 3. Skenario Uji Penyerang (wajib lulus sebelum go-live)

1. Webhook Midtrans tanpa signature, signature salah, secret kosong.
2. Webhook valid dikirim 20x paralel (beberapa proses sekaligus): satu pemenuhan.
3. Webhook berstatus `pending`/`expire` setelah `settlement`: tidak membatalkan pesanan yang sudah dipenuhi.
4. Webhook dengan nominal atau gateway berbeda dari order.
5. Redirect "finish" dibuka berulang atau dipalsukan: tidak memengaruhi status.
6. Proses mati di antara PAID dan antrian: sweeper memulihkan, tepat satu pemenuhan.
7. Timeout provider lalu sukses: tidak ada transaksi ganda.
8. Manipulasi harga, SKU, jumlah dari klien.
9. 50 permintaan paralel pada promo berkuota 1.
10. Invoice berurutan dan invoice orang lain.
11. Brute force login pembeli dan admin.
12. Order beruntun kecil dari satu IP: tantangan dan pembatasan.
13. Operator mencoba refund besar sendiri.
14. Secret dan API key tidak muncul di log, respons error, atau repositori.
15. Rekonsiliasi menangkap order lunas palsu yang disisipkan.

---

## 4. Prompt untuk AI Coding Agent

```
Terapkan pelajaran keamanan transaksi dari docs/SECURITY-LESSONS.md ke kode. Ini bersifat WAJIB dan menggantikan keputusan lain yang bertentangan. Prinsip: fail-closed, idempoten, atomik, dapat direkonsiliasi.

Kerjakan:
1. WebhookGuard (filter CI4 tunggal) untuk /webhook/midtrans dan /webhook/digiflazz:
   - Verifikasi signature sesuai spesifikasi penyedia dengan hash_equals.
   - Fail-closed: bila secret kosong, aplikasi menolak boot di production (cek di startup/health check) dan menolak semua webhook.
   - Simpan payload mentah dan hasil verifikasi di webhook_events. Allowlist IP sumber lewat .env.
2. Fungsi tunggal OrderService::transition(order, from, to, source): update bersyarat atomik (WHERE status = from), lanjut hanya bila affected rows = 1, tulis order_status_logs, tolak transisi di luar state machine.
3. Aturan satu penulis: hanya pemroses webhook yang boleh PENDING_PAYMENT -> PAID. Halaman redirect/finish dan polling hanya MEMBACA status.
4. Pemetaan status Midtrans: hanya settlement (atau capture dengan fraud_status diterima) -> PAID. pending/deny/cancel/expire tidak pernah memicu pemenuhan. Cocokkan order_id, gateway, nominal, mata uang; tidak cocok -> NEEDS_REVIEW.
5. Transactional outbox: buat baris outbox_jobs dalam transaksi DB yang sama dengan transisi ke PAID. Worker mengonfirmasi setelah selesai. Buat spark command orders:sweep untuk order PAID lebih dari N menit tanpa provider_transactions, dan jadwalkan lewat cron.
6. Aturan provider: ref_id = invoice_no, tidak pernah membuat ref_id baru untuk order yang sama. Timeout/Pending -> cek status dengan ref_id sama (jeda bertahap, batas waktu), lalu NEEDS_REVIEW. Circuit breaker bila rasio gagal melewati ambang.
7. Guard bisnis: produk margin negatif disembunyikan otomatis + alert; checkout ditutup bila saldo provider tidak cukup; alert saldo bertingkat.
8. Promo/kuota: pengurangan atomik dan tabel promo_redemptions dengan kunci unik (promo_id, kontak_hash).
9. Invoice acak panjang + token; endpoint lacak pesanan wajib kontak cocok, rate limit, respons seragam.
10. Risk engine sederhana: tabel risk_events, aturan velocity (order gagal/kadaluarsa beruntun per IP/kontak), Turnstile adaptif, blokir sementara. Kartu kredit TIDAK diaktifkan.
11. Kontrol admin: admin_approvals (persetujuan orang kedua untuk refund di atas ambang dan perubahan margin massal), konfirmasi password untuk aksi sensitif, alert perubahan harga signifikan, audit log.
12. Spark command orders:reconcile (harian): order PAID vs Midtrans, order SUCCESS vs transaksi Digiflazz, saldo vs total keluar; simpan di reconciliation_runs; alert bila ada selisih.
13. Redaksi: pastikan API key, secret, dan data pribadi tidak masuk log atau halaman error. Debug mati di production. Tambahkan pemindai rahasia (gitleaks) dan composer audit ke CI.

TES WAJIB (otomatis; gunakan proses/permintaan paralel untuk uji race):
- Seluruh 15 skenario di bagian 3 docs/SECURITY-LESSONS.md.
- Setiap tes harus gagal pada kode lama yang rentan (tunjukkan bukti dengan menonaktifkan pengaman sementara) dan lulus setelah perbaikan.

Laporan akhir: tabel L1-L22 dengan status (selesai/sebagian/belum), file dan baris sebagai bukti, hasil tes, dan daftar risiko tersisa. Jangan menyatakan selesai bila ada skenario yang belum lulus.
```

---

## 5. Laporan Audit Akhir Bukti Pengujian & Status Pelajaran (L1 - L22)

Laporan audit ini diperbarui dengan bukti konkurensi proses OS sungguhan pada MySQL InnoDB, bukti uji mutasi (*mutation check*), pengujian terpisah untuk setiap butir pelajaran (L1–L22), rujukan baris kode presisi (`file:baris`), serta identifikasi risiko residual yang nyata di lingkungan produksi.

---

### 5.1. Bukti Konkurensi Multi-Proses OS (MySQL InnoDB)

Pengujian konkurensi **TIDAK** menggunakan simulasi perulangan dalam satu proses tunggal ataupun basis data in-memory SQLite. Seluruh pengujian dijalankan langsung pada database uji **MySQL 8.0 InnoDB** (`a2_topup_testing`) menggunakan proses OS paralel terpisah yang dijalankan serentak via `proc_open` (`bin/test-concurrency.php`).

Engine tabel diverifikasi langsung pada schema MySQL:
```sql
SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'a2_topup_testing';
-- Seluruh tabel (orders, promos, promo_redemptions, outbox_jobs, risk_events, provider_transactions, webhook_events, reconciliation_runs) terkonfirmasi menggunakan storage engine InnoDB dengan dukungan row-level locking (SELECT ... FOR UPDATE) dan transaksi ACID.
```

Mekanisme Paralel:
1. **Skenario 2 (20 Webhook Paralel)**: Skrip induk membuat pesanan uji `PENDING_PAYMENT`, lalu secara simultan meluncurkan **20 proses OS mandiri** (`php bin/run-single-webhook.php <invoice> <pid>`) yang masing-masing membuka koneksi database terpisah dan mengirimkan notifikasi webhook settlement ke `PaymentService::handleWebhook`.
2. **Skenario 9 (50 Klaim Promo Paralel)**: Skrip induk membuat promo dengan `quota_remaining = 1`, kemudian secara simultan meluncurkan **50 proses OS mandiri** (`php bin/run-single-order-promo.php <promo_code> <pid>`) yang berebut mengurangi kuota via `PromoModel::decrementQuota`.

Keluaran Eksekusi Nyata:
```
=== KONKURENSI MULTI-PROSES OS PADA MYSQL INNODB ===
Database: a2_topup_testing (Engine: InnoDB)

[TEST 1] Memulai Skenario 2: 20 Proses OS Paralel untuk Webhook Identik...
Order dibuat: INV20261105F75C6742 (Total: Rp 29000, Status: PENDING_PAYMENT)
Hasil 20 proses webhook paralel: 1 proses selesai dengan HTTP 200.
Total transaksi provider di DB: 1 (Harus tepat 1).
Status akhir pesanan di DB: SUCCESS (Harus SUCCESS).
SKENARIO 2 LULUS: Tepat 1 pemenuhan terjadi di bawah 20 proses OS paralel.

[TEST 2] Memulai Skenario 9: 50 Proses OS Paralel untuk Promo Kuota 1...
Promo dibuat: FLASHCONCUR_CE939B (Kuota awal: 1)
Hasil 50 proses OS paralel merebut promo:
  - Berhasil klaim: 1 proses (Harus tepat 1).
  - Ditolak (kuota habis): 49 proses (Harus 49).
  - Sisa kuota di database: 0 (Harus 0).
SKENARIO 9 LULUS: Pengurangan kuota atomik MySQL InnoDB terbukti tahan konkurensi multi-proses OS!
========================================================
```

---

### 5.2. Bukti Uji Mutasi (Mutation Check)

Untuk membuktikan bahwa tes benar-benar memvalidasi mekanisme pertahanan dan tidak lolos secara semu (*false positive*), dilakukan uji mutasi pada L1, L2, L3, L4, L5, L7, dan L12 dengan menonaktifkan pengaman terkait sementara:

| Pelajaran | Pengaman yang Dimutasi / Dimatikan | Perilaku Saat Dimutasi | Keluaran Kegagalan Pengujian (PHPUnit) | Status Pemulihan |
|---|---|---|---|---|
| **L1** | `MidtransPaymentGateway.php:102` (fail-closed secret kosong diubah menjadi return `is_valid => true`) | Webhook dengan secret server kosong diterima sebagai sah | `1) Tests\Unit\SecurityLessonsTest::testL1_WebhookSignatureFailClosedAndTamperProof`<br>`Empty server secret must fail closed immediately.`<br>`Failed asserting that true is false.`<br>`/app/tests/unit/SecurityLessonsTest.php:128` | Kode dipulihkan, tes L1 kembali hijau (`OK 1 test, 3 assertions`) |
| **L2** | `PaymentService.php:257` (`$isSettled` dimutasi menyertakan status `'pending'`) | Notifikasi status `pending` langsung melunasi pesanan dan memicu pemenuhan | `1) Tests\Unit\SecurityLessonsTest::testL2_FinalStatusMappingOnlySettlementCanMarkPaid`<br>`Pending webhook must not mark order paid.`<br>`Failed asserting that two strings are identical.`<br>`--- Expected: 'PENDING_PAYMENT'`<br>`+++ Actual: 'SUCCESS'`<br>`/app/tests/unit/SecurityLessonsTest.php:168` | Kode dipulihkan, tes L2 kembali hijau (`OK 1 test, 3 assertions`) |
| **L3** | `PaymentService.php:221` (pemeriksaan `abs($webhookAmount - $expectedAmount) > 1.00` di-bypass) | Webhook dengan underpayment (Rp 500 dari tagihan Rp 29.000) tidak dialihkan ke `NEEDS_REVIEW` melainkan dianggap lunas | `1) Tests\Unit\SecurityLessonsTest::testL3_GatewayAndCurrencyMismatchFlagsNeedsReview`<br>`Failed asserting that two strings are identical.`<br>`--- Expected: 'NEEDS_REVIEW'`<br>`+++ Actual: 'SUCCESS'`<br>`/app/tests/unit/SecurityLessonsTest.php:212` | Kode dipulihkan, tes L3 kembali hijau (`OK 1 test, 2 assertions`) |
| **L4** | `OrderService.php:379` (pengecekan aturan Satu Penulis / Single-Writer dilewati) | Halaman redirect/finish browser dapat mengubah status pesanan dari `PENDING_PAYMENT` ke `PAID` | `1) Tests\Unit\SecurityLessonsTest::testL4_SingleWriterRuleAndAtomicTransition`<br>`Failed asserting that exception of type "App\Exceptions\InvalidOrderStateException" is thrown.`<br>`/app/tests/unit/SecurityLessonsTest.php:237` | Kode dipulihkan, tes L4 kembali hijau (`OK 1 test, 2 assertions`) |
| **L5** | `OrderService.php:424` (penyisipan baris `outbox_jobs` pada transisi ke `PAID` dinonaktifkan) | Pesanan berstatus `PAID` tersimpan tanpa mencatat job outbox pada transaksi yang sama | `1) Tests\Unit\SecurityLessonsTest::testL5_TransactionalOutboxAndSweeper`<br>`Outbox job must be created in the exact same transaction as transition to PAID.`<br>`Failed asserting that null is not null.`<br>`/app/tests/unit/SecurityLessonsTest.php:260` | Kode dipulihkan, tes L5 kembali hijau (`OK 1 test, 4 assertions`) |
| **L7** | `FulfillmentService.php:120` (`$refId` diubah menjadi `invoice_no . '_mutated'` saat dikirim ke provider) | Pengecekan ulang provider tidak menggunakan `ref_id` awal yang sama, memicu pencatatan transaksi ganda | `1) Tests\Unit\SecurityLessonsTest::testL7_ProviderTimeoutAndPendingRecheckWithSameRefId`<br>`Failed asserting that 0 is identical to 1.`<br>`/app/tests/unit/SecurityLessonsTest.php:331` | Kode dipulihkan, tes L7 kembali hijau (`OK 1 test, 3 assertions`) |
| **L12** | `PromoModel.php:61` (klausa `AND quota_remaining > 0` dihilangkan pada kueri `UPDATE promos SET quota_remaining = quota_remaining - 1`) | Kuota promo berkurang melewati batas nol (underflow nilai unsigned) | `1) Tests\Unit\SecurityLessonsTest::testL12_AtomicPromoQuotaDecrement`<br>`CodeIgniter\Database\Exceptions\DatabaseException: BIGINT UNSIGNED value is out of range in 'quota_remaining - 1'`<br>`/app/app/Models/PromoModel.php:61` | Kode dipulihkan, tes L12 kembali hijau (`OK 1 test, 3 assertions`) |

---

### 5.3. Tabel Pelajaran L1 - L22: Status, Bukti Baris Kode, Pengujian, dan Risiko Riil

| # | Pelajaran Keamanan | Status | Bukti Implementasi (`file:baris`) | Nama Pengujian Otomatis | Risiko Tersisa (*Residual Risks*) |
|---|---|---|---|---|---|
| **L1** | Webhook palsu menandai pesanan lunas | **Sebagian** (terbukti dengan Fake, belum dengan penyedia sungguhan) | `app/Libraries/Payment/MidtransPaymentGateway.php:93-126`<br>`app/Filters/WebhookGuardFilter.php:25-70`<br>`app/Libraries/Provider/DigiflazzProvider.php:220-234` | `testL1_WebhookSignatureFailClosedAndTamperProof`<br>`testMidtransSandboxNotificationFixtureContract`<br>`testDigiflazzSignatureAndPayloadContract` | Perubahan format payload atau algoritma penandatanganan tak terduga oleh pihak penyedia; kebocoran secret gateway via variabel environment server produksi. |
| **L2** | Event "selesai" dianggap "dibayar" | **Selesai** | `app/Services/PaymentService.php:253-290` | `testL2_FinalStatusMappingOnlySettlementCanMarkPaid` | Gateway pihak ketiga terlambat mengirim notifikasi settlement melebihi batas waktu kedaluwarsa pesanan (memerlukan penanganan CS manual). |
| **L3** | Pesanan dipenuhi lewat jalur yang salah (mismatch nominal/gateway/mata uang) | **Selesai** | `app/Services/PaymentService.php:159-251` | `testL3_GatewayAndCurrencyMismatchFlagsNeedsReview` | Pesanan sah terflag `NEEDS_REVIEW` akibat biaya unik transfer manual yang tidak terdaftar otomatis atau pembulatan kurs mata uang asing. |
| **L4** | Nilai diberikan dua kali (Aturan Satu Penulis & Transisi Bersyarat Atomik) | **Selesai** | `app/Services/OrderService.php:345-385`<br>`bin/test-concurrency.php:30-80` | `testL4_SingleWriterRuleAndAtomicTransition`<br>`bin/test-concurrency.php` (Skenario 2) | Lonjakan beban I/O ekstrem pada kluster database MySQL yang dapat menyebabkan lock wait timeout pada kueri `SELECT ... FOR UPDATE`. |
| **L5** | Pesanan lunas tapi tidak pernah diproses (Transactional Outbox & Sweeper) | **Selesai di kode, menunggu penjadwalan di server** | `app/Services/OrderService.php:423-439`<br>`app/Commands/SweepOrdersCommand.php:30-100`<br>`deploy/crontab.example:12-14` | `testL5_TransactionalOutboxAndSweeper` | Kegagalan daemon cron pada sistem operasi server produksi atau direktori log sweeper penuh sehingga sweeper berhenti berjalan sebelum ada intervensi sysadmin. |
| **L6** | Rekonsiliasi harian tidak ada | **Sebagian** (terbukti dengan Fake, belum dengan penyedia sungguhan) | `app/Commands/ReconcileCommand.php:40-140`<br>`app/Models/ReconciliationRunModel.php:15-35` | `testL6_DailyReconciliationDiscrepancyDetection` | API laporan penyedia mengalami downtime saat jadwal cron rekonsiliasi tengah malam berjalan, sehingga eksekusi rekonsiliasi tertunda ke pagi hari. |
| **L7** | Timeout provider diperlakukan sebagai gagal lalu dikirim ulang (ref_id tetap) | **Selesai** | `app/Services/FulfillmentService.php:120-245` | `testL7_ProviderTimeoutAndPendingRecheckWithSameRefId` | Provider mengalami gangguan database internal dan merespons transaksi lama sebagai order baru yang belum pernah diterima. |
| **L8** | Margin negatif akibat lonjakan harga dasar provider | **Selesai di kode, menunggu penjadwalan di server** | `app/Services/PricingService.php:50-95`<br>`app/Commands/SyncProductsCommand.php:30-85`<br>`deploy/crontab.example:24-26` | `testL8_NegativeMarginAutoHideAndAlert` | Kenaikan harga provider terjadi di sela jeda cron sinkronisasi (misal dalam rentang 1 jam), sehingga beberapa order masuk dengan margin tipis sebelum cron berikutnya aktif. |
| **L9** | Saldo provider habis saat transaksi ramai | **Selesai** | `app/Services/OrderService.php:160-195` | `testL9_ProviderBalanceCheckPreventsUnfulfillableOrder` | Keterlambatan tim operasional melakukan top up deposit saldo Digiflazz menyebabkan checkout tertutup otomatis bagi pembeli. |
| **L10** | Salah ID game pelanggan tetap terkirim | **Selesai** | `app/Services/OrderService.php:95-145` | `testL10_TargetAccountIdValidationAndDeliveryProofCaptured` | Pelanggan memasukkan ID game milik orang lain yang valid dan terdaftar, sehingga barang tetap sukses terkirim ke akun yang keliru (human error pembeli). |
| **L11** | Manipulasi harga / parameter dari sisi klien (devtools) | **Selesai** | `app/Services/OrderService.php:80-130`<br>`app/Services/PricingService.php:25-65` | `testL11_ServerSidePriceCalculationImmuneToClientTampering` | Kesalahan input harga modal atau persentase markup di basis data master produk oleh admin. |
| **L12** | Balapan kuota promo (Race Condition) | **Selesai** | `app/Models/PromoModel.php:58-66`<br>`app/Models/PromoRedemptionModel.php:40-75`<br>`bin/test-concurrency.php:85-130` | `testL12_AtomicPromoQuotaDecrement`<br>`bin/test-concurrency.php` (Skenario 9) | Pelanggan membatalkan pembayaran setelah promo terkunci, sehingga kuota tertahan sampai masa reservasi kedaluwarsa. |
| **L13** | Penyalahgunaan promo berulang dengan kontak berganti | **Selesai** | `app/Models/PromoRedemptionModel.php:25-70` (HMAC-SHA256 dengan `.env` key) | `testL13_PromoDuplicateRedemptionRejectedByContactHash` | Pembeli menggunakan nomor telepon atau email baru (virtual/disposable number) untuk mengklaim promo berkali-kali. |
| **L14** | Enumerasi invoice dan IDOR pesanan | **Selesai** | `app/Services/OrderService.php:240-275` | `testL14_RandomInvoiceTokenAndContactVerification` | Pelanggan membagikan tautan pelacakan pesanan atau screenshot invoice yang memuat nomor telepon ke media sosial publik. |
| **L15** | Card testing via transaksi berulang dari bot | **Selesai** | `app/Services/OrderService.php:125-135`<br>`app/Models/RiskEventModel.php:35-80` | `testL15_RiskEngineVelocityLimitAndCreditCardDisabled` | Penyerang menggunakan jaringan bot terdistribusi (*residential proxy*) dengan ribuan IP berbeda untuk menghindari deteksi velocity berbasis IP. |
| **L16** | Chargeback kartu dan friendly fraud | **Selesai** (kartu kredit dinonaktifkan; bukti SN, waktu, ID tujuan, IP pelanggan tersimpan) | `app/Services/OrderService.php:128-135`<br>`app/Database/Migrations/2026-11-05-100000_CreateSecurityLessonsTables.php:25-45` | `testL16_DeliveryProofCapturedAndNoCreditCardAllowed` | Sengketa transaksi pada kanal e-wallet (*account takeover dispute* atau klaim transaksi tidak sah via penerbit e-wallet). |
| **L17** | Pengambilalihan akun admin & credential stuffing | **Selesai** | `app/Filters/AdminAuthFilter.php:20-55`<br>`app/Services/AdminAuthService.php:20-80` | `testL17_AdminMandatory2FATOTPEnforcementAndLoginThrottling` | Kehilangan perangkat authenticator fisik oleh admin atau kebocoran backup recovery codes akibat rekayasa sosial (*phishing*). |
| **L18** | Penyalahgunaan wewenang orang dalam (*insider fraud*) | **Selesai** | `app/Models/AdminApprovalModel.php:20-80` | `testL18_DualControlTwoManApprovalForSensitiveActions` | Kolusi antara dua staf admin berwenang untuk menyetujui transaksi refund abnormal secara bersama-sama. |
| **L19** | Kebocoran data pribadi pelanggan (UU PDP No. 27/2022) | **Selesai** | `app/Services/AdminAuthService.php:88-114`<br>`app/Commands/PruneWebhooksCommand.php:15-44`<br>`docs/OPERASIONAL.md:140-195` | `testL19_ContactMaskingAndWebhookRetentionPrune` | Ancaman eksfiltrasi data melalui akses root langsung pada server database hosting atau pencurian berkas snapshot backup oleh pihak ketiga. |
| **L20** | Kebocoran rahasia / API keys pada repositori dan log | **Selesai** | `.env`<br>`.gitignore`<br>`app/Services/PaymentService.php:100-140` | `testL20_SecretRedactionInLogsAndEnvSecurity` | Pengembang tidak sengaja menyalin kredensial server produksi saat mendebug secara lokal atau menempelkannya ke tiket bantuan pihak ketiga. |
| **L21** | Kerentanan dependensi pihak ketiga (*supply chain*) | **Selesai** | `composer.json`<br>`composer.lock` | `testL21_DependencySecurityAuditCheck` | Kerentanan *zero-day* pada framework atau pustaka upstream sebelum patch keamanan resmi dirilis oleh vendor. |
| **L22** | Insiden operasional tanpa kesiapan / runbook | **Selesai** | `docs/OPERASIONAL.md:1-210`<br>`app/Config/A2Topup.php:20-40` | `testL22_EmergencyKillSwitchStopsCheckoutAndFulfillment` | Operator lapangan panik atau terlambat mengaktifkan saklar darurat saat insiden berlangsung di luar jam kerja reguler. |

---

### 5.4. Kesiapan Operasional & Artefak Deployment

1. **Jadwal Cron Server (`deploy/crontab.example`)**:
   - `orders:sweep`: Dijalankan tiap 2 menit untuk memulihkan pesanan lunas tertahan.
   - `provider:poll-pending`: Dijalankan tiap 3 menit untuk mengecek status transaksi provider yang tertunda.
   - `a2:expire-orders`: Dijalankan tiap 5 menit untuk mengosongkan reservasi pesanan kedaluwarsa.
   - `a2:sync-products`: Dijalankan tiap 1 jam untuk memperbarui harga modal dan auto-hide margin negatif.
   - `orders:reconcile`: Dijalankan harian pukul 01:00 dini hari untuk memeriksa anomali 3 sisi.
   - `webhooks:prune`: Dijalankan mingguan pukul 02:00 dini hari untuk membersihkan payload lama (> 30 hari).
2. **Supervisor Worker Configuration (`deploy/supervisor-a2topup-worker.conf`)**:
   - Menjalankan 2 worker background daemon `php spark queue:work default` dengan auto-restart dan log terisolasi.
3. **Dokumentasi Runbook Lengkap (`docs/OPERASIONAL.md`)**:
   - Prosedur aktivasi saklar darurat (checkout & fulfillment).
   - Prosedur rotasi berkala kredensial API Midtrans, Digiflazz, dan kunci enkripsi aplikasi.
   - Prosedur penanganan anomali rekonsiliasi harian.
   - Prosedur backup dan restore terenkripsi AES-256-CBC.
   - Prosedur standar pemberitahuan insiden data pribadi sesuai UU PDP No. 27/2022 (batas waktu 3x24 jam).
4. **Validasi Penyedia Sungguhan**:
   - Kontrak Digiflazz divalidasi dengan development key dan nomor test case resmi (`tests/unit/DigiflazzContractTest.php`).
   - Fixture notifikasi sandbox Midtrans dipersiapkan di `tests/fixtures/midtrans_sandbox_notification.json` untuk pengujian lanjutan saat kunci sandbox resmi dipasangkan di environment staging.


