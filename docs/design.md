# design.md - Panduan Desain Website Top Up

Brand: [NAMA_BRAND] (placeholder)
Stack tampilan: CodeIgniter 4 views + Tailwind CSS 4 (+ Alpine.js untuk interaksi kecil)

Dokumen ini ditulis agar bisa dipakai tanpa melihat gambar, tetapi gambar referensi tetap menjadi acuan utama suasana visual:

- `landing_page.png` : arah desain landing page
- `dashboard.png` : arah desain dashboard pengguna

Kedua gambar adalah **arahan gaya**. Jangan menyalin karakter, logo, nama, atau artwork di dalamnya (milik pihak lain). Gunakan aset resmi/berlisensi atau ilustrasi sendiri.

---

## 1. Karakter Visual

| Aspek | Landing page | Dashboard |
|---|---|---|
| Suasana | Gelap, agresif, sinematik, kesan "esports" | Gelap hangat, halus, modern, kesan "game launcher" |
| Latar | Hitam pekat dengan goresan/tekstur merah dan sudut miring | Gradien plum/maroon gelap |
| Permukaan | Panel hitam bergaris tipis merah, sudut dipotong | Panel kaca (glass) transparan dengan blur, sudut membulat besar |
| Bentuk | Sudut miring (skew/clip-path), garis siku di pojok kartu, tombol bersudut potong | Rounded 20-28px, pill untuk tag, tombol dengan sudut miring ringan |
| Aksen | Merah menyala | Crimson/merah muda-merah |
| Tipografi | Judul kondensed tebal huruf kapital, jarak huruf rapat | Sans geometris bersih, judul besar semi-bold |

Benang merah (agar terasa satu brand): **satu warna aksen crimson**, tombol utama bersudut miring, gambar game sebagai pahlawan visual, dan nuansa gelap.

Prinsip:
1. Gambar game adalah bintang. UI tidak bersaing dengan gambar.
2. Kontras tinggi untuk teks dan harga (ini halaman transaksi, keterbacaan nomor harus jelas).
3. Cepat lebih penting daripada efek. Setiap efek visual harus lolos anggaran performa (bagian 10).
4. Hindari kesan template generik: jangan gradien ungu-biru bawaan, jangan kartu putih datar, jangan ikon stok yang seragam.
5. Tanpa emoji di antarmuka dan dokumen. Gunakan ikon SVG.

---

## 2. Design Token (Tailwind CSS 4)

Tailwind 4 memakai konfigurasi berbasis CSS. Letakkan di `resources/css/app.css` (atau file input CSS Anda).

```css
@import "tailwindcss";

@theme {
  /* Warna dasar landing (hitam) */
  --color-ink-950: #07070a;
  --color-ink-900: #0d0d12;
  --color-ink-800: #15151c;
  --color-ink-700: #1f1f29;

  /* Warna dasar dashboard (plum/maroon) */
  --color-plum-950: #1a0612;
  --color-plum-900: #2b0b1f;
  --color-plum-800: #3d1029;
  --color-plum-700: #521636;
  --color-plum-600: #6b1d45;

  /* Aksen utama (crimson) */
  --color-brand-400: #f2476a;
  --color-brand-500: #e2203c;
  --color-brand-600: #c4162f;
  --color-brand-700: #9e1126;

  /* Teks */
  --color-text-strong: #f6f2f4;
  --color-text-body: #d8cdd2;
  --color-text-muted: #a8979f;

  /* Status */
  --color-ok: #22c55e;
  --color-warn: #f59e0b;
  --color-danger: #ef4444;
  --color-info: #38bdf8;

  /* Garis */
  --color-line: rgb(255 255 255 / 0.08);
  --color-line-strong: rgb(255 255 255 / 0.16);
  --color-line-brand: rgb(226 32 60 / 0.45);

  /* Font */
  --font-display: "Barlow Condensed", "Arial Narrow", sans-serif;
  --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;

  /* Radius */
  --radius-card: 1.5rem;     /* 24px dashboard */
  --radius-pill: 999px;
  --radius-tag: 0.5rem;

  /* Bayangan */
  --shadow-glow-brand: 0 0 32px rgb(226 32 60 / 0.35);
  --shadow-card: 0 12px 40px rgb(0 0 0 / 0.45);
}

/* Latar dashboard */
.bg-dashboard {
  background:
    radial-gradient(1200px 600px at 20% -10%, rgb(107 29 69 / 0.55), transparent 60%),
    linear-gradient(160deg, var(--color-plum-900), var(--color-plum-950));
}

/* Panel kaca */
.glass {
  background: rgb(255 255 255 / 0.05);
  border: 1px solid var(--color-line);
  backdrop-filter: blur(14px);
}

/* Sudut potong bergaya referensi (tombol, kartu, tab) */
.cut-corner {
  clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 14px, 100% 100%, 14px 100%, 0 calc(100% - 14px));
}
.skew-card {
  clip-path: polygon(14% 0, 100% 0, 86% 100%, 0 100%);
}
```

Catatan: nilai heks di atas adalah titik awal yang mendekati referensi. Setelah gambar dipakai langsung di project, ambil sampel warna aktual (eyedropper) dan sesuaikan token.

### Tipografi

| Peran | Font | Gaya |
|---|---|---|
| Judul hero landing | Barlow Condensed (700-800) | Kapital, tracking rapat, ukuran sangat besar (clamp 3rem-7rem) |
| Judul seksi | Barlow Condensed (600-700) | Kapital |
| Judul dashboard | Plus Jakarta Sans (600-700) | Sentence case |
| Body dan UI | Plus Jakarta Sans (400-600) | 14-16px |
| Angka harga | Plus Jakarta Sans tabular-nums (700) | `font-variant-numeric: tabular-nums` |

Aturan: self-host font (woff2, subset Latin), `font-display: swap`, maksimal 2 keluarga dan 4 bobot total. Preload hanya font judul hero.

Skala teks: 11/12 (tag, meta), 13/14 (UI), 16 (body), 20/24 (judul kartu), 32/48 (judul seksi), clamp hero.

---

## 3. Layout Landing Page (`landing_page.png`)

Urutan seksi dari atas ke bawah:

1. **Navbar** (tinggi ~56px, hitam, garis bawah tipis): logo kiri, menu tengah (Beranda, Game, Promo, Cara Order, Bantuan), kanan: ikon bahasa/tema (opsional), tombol Masuk, dan **tombol CTA merah bersudut miring** ("Top Up Sekarang") menempel di ujung kanan.
2. **Hero** (tinggi 70-85vh): gambar game besar sebagai latar dengan goresan diagonal merah di sisi kiri. Kiri: logo/judul besar kapital, subjudul tegas (tagline brand), paragraf pendek, dua tombol: CTA merah solid dan tombol sekunder outline gelap ("Cara Order"). Kanan bawah: kartu info kecil (promo musim/event) dengan border merah dan CTA kecil.
3. **Strip kategori/platform** (garis merah di atas dan bawah): label kiri ("Tersedia untuk"), lalu deretan ikon platform atau kategori (Mobile, PC, Konsol, Voucher, E-Wallet).
4. **Empat kartu keunggulan** (grid 4 kolom, 1 kolom di mobile): kartu hitam dengan sudut dipotong dan siku merah di pojok. Isi: ikon garis tipis di atas, judul kapital, deskripsi 2 baris, tautan "Selengkapnya" merah. Isi usulan: **Proses Instan**, **Harga Jujur**, **Pembayaran Lengkap** (QRIS/VA/e-wallet), **Dukungan Cepat**.
5. **Game Populer** (pengganti "Choose Your Legend"): judul seksi kiri, "Lihat Semua" kanan merah. Deretan kartu **miring (skew-card)** tinggi ~220px dengan gambar game, nama di bawah dan kategori kecil. Di mobile: scroll horizontal dengan scroll-snap.
6. **Promo dan Berita** (pengganti "Latest News"): empat kartu gambar dengan tag judul, tanggal, dan label ("Event", "Promo", "Update").
7. **Newsletter/Notifikasi promo**: bar lebar dengan ikon, teks ajakan, input email gelap, tombol "Berlangganan" merah.
8. **Footer**: logo, kolom tautan (Game, Bantuan, Komunitas, Legal), ikon sosial kanan, baris hak cipta dan kredensial pembayaran (logo QRIS/bank).
9. **Tombol bantuan mengambang** (kanan bawah): WhatsApp/CS.

Interaksi: hover kartu menaikkan 2-4px dan menyalakan border merah. Scroll-reveal halus (opsional, CSS saja).

---

## 4. Layout Dashboard (`dashboard.png`)

Struktur tiga area dalam kanvas gradien plum:

1. **Sidebar kiri** (lebar ~220-240px, panel kaca, radius besar, mengambang dengan jarak 12px dari tepi):
   - Item aktif: latar crimson gradien dengan sudut miring/rounded, ikon + teks putih.
   - Menu: Dashboard, Daftar Game, Jelajahi, Riwayat Pembelian, Pembayaran, Notifikasi.
   - Bagian bawah menu: tombol **Keluar** dalam panel kaca.
   - (Referensi punya bagian "Online Players". Tidak dibuat. Boleh diganti blok "Terakhir Dibeli" dengan avatar game kecil.)
2. **Topbar** (panel kaca tinggi ~52px): kolom pencarian lebar ("Cari game..."), kanan: tombol lonceng notifikasi bulat, kartu profil (avatar, nama, handle, chevron), tombol pengaturan bulat.
3. **Konten utama**, grid dua kolom (kira-kira 70/30):
   - **Banner utama (carousel)**: kartu besar radius 24px dengan gambar game sebagai latar, gradien gelap dari kiri untuk keterbacaan teks. Isi: chip "Populer", judul besar, deskripsi 2-3 baris, tombol crimson bersudut miring ("Top Up Sekarang"). Kontrol: tombol panah bulat kiri-kanan, indikator "1/5" di kanan bawah.
   - **Panel kanan "Terakhir Dibeli"/"Di Pustaka"**: kartu kaca berisi daftar vertikal 4 item: thumbnail 56px rounded, nama game, 2 tag pill, ikon aksi di kanan (ulangi pembelian). Item pertama bisa berstatus aktif (ikon crimson).
4. **Seksi "Mungkin Anda Suka"** di bawah: judul kiri, tombol panah bulat kanan (kanan bercorak crimson). Grid 4 kartu poster portrait (rasio ~3:4), gambar penuh, chip di pojok kanan atas (mis. jumlah pembeli/popularitas), overlay gradien gelap bawah, judul putih tebal, dan 2 tag pill.

Halaman dashboard lain (Riwayat, Pembayaran, Notifikasi) memakai kerangka yang sama: kartu kaca, tabel/daftar dengan baris radius, status pill berwarna.

---

## 5. Komponen

### Tombol

| Varian | Spesifikasi |
|---|---|
| Primer | Latar crimson (`brand-500`), hover `brand-600`, teks putih semi-bold, tinggi 44px, sudut miring/potong (`cut-corner`), glow tipis saat hover |
| Sekunder | Outline `line-strong`, latar transparan gelap, hover latar `white/5` |
| Ghost/ikon | Bulat 40px, panel kaca, hover garis crimson |
| Disabled | Opasitas 40%, tanpa glow, kursor tidak diizinkan |

Fokus: ring 2px `brand-400` dengan offset. Jangan hilangkan outline fokus.

### Kartu game

- Poster (dashboard): rasio 3:4, `rounded-3xl`, overlay gradien `from-black/80 to-transparent`, judul 18-20px tebal.
- Skew (landing): `skew-card`, gambar `object-cover`, label nama kapital kecil di kiri bawah.
- Selalu ada `width`/`height` atau `aspect-ratio` agar tidak ada layout shift.

### Tag dan chip

Pill `rounded-full`, latar `white/8`, teks 11-12px, padding 4x10px. Chip popularitas: ikon kecil + angka.

### Form top up (halaman produk, komponen terpenting)

Struktur satu halaman, bernomor:
1. Masukkan ID game (+ server/zone). Input besar, label jelas, contoh format di bawah, pesan galat inline.
2. Pilih nominal: grid kartu (2 kolom mobile, 3-4 desktop). Tiap kartu: nama nominal, harga tebal, harga coret bila promo, badge "Populer"/"Promo". Kartu terpilih: border crimson + glow.
3. Pilih pembayaran: daftar metode dengan logo, biaya (bila ada), harga akhir.
4. Kontak: WhatsApp atau email untuk bukti dan notifikasi.
5. Ringkasan sticky (desktop: kolom kanan; mobile: bar bawah) berisi total dan tombol **Bayar**.

Harga selalu tampil format Rupiah (`Rp 15.000`). Tampilan harga hanya informasi, nilai final dihitung server.

### Status pesanan

Pill berwarna + ikon + teks (jangan hanya warna): Menunggu Bayar (kuning), Diproses (biru), Berhasil (hijau), Gagal (merah), Kedaluwarsa (abu). Halaman status menampilkan timeline vertikal dan tombol "Hubungi CS" bila gagal.

### Tabel dan daftar (dashboard)

Baris radius 16px dalam kartu kaca, zebra halus, kolom penting (invoice, game, nominal, status, waktu). Di mobile berubah menjadi kartu bertumpuk.

### Notifikasi, modal, toast

Kartu kaca dengan penanda warna di sisi kiri. Toast muncul kanan atas desktop, atas tengah di mobile, hilang otomatis 5 detik, dapat ditutup.

---

## 6. Ikonografi dan Ilustrasi

- Ikon SVG garis tipis (stroke 1.5px) konsisten, inline atau sprite. Tanpa emoji, tanpa pustaka ikon besar.
- Ikon kartu keunggulan: ukuran 40px, stroke putih di atas lingkaran/segi gelap bergaris merah.
- Logo metode pembayaran dari aset resmi masing-masing.

---

## 7. Motion

| Elemen | Efek | Durasi |
|---|---|---|
| Hover kartu | translateY(-3px) + border crimson | 160 ms |
| Tombol primer | Glow naik | 160 ms |
| Carousel banner | Fade/slide | 400 ms |
| Reveal saat scroll | Opacity + translate 12px (CSS `animation-timeline` atau IntersectionObserver ringan) | 400 ms |
| Skeleton loading | Shimmer halus pada daftar/dasbor | loop |

Hormati `prefers-reduced-motion`: matikan carousel otomatis, reveal, dan glow animasi.

---

## 8. Responsif

| Breakpoint | Perilaku |
|---|---|
| < 640px (mobile, **desain utama**) | Satu kolom. Navbar ringkas + menu hamburger. Sidebar dashboard menjadi bottom navigation 5 ikon. Carousel dan game populer menggulir horizontal. Ringkasan checkout sebagai bar bawah |
| 640-1024px | Dua kolom untuk grid kartu. Sidebar dashboard ikon-saja |
| > 1024px | Layout penuh sesuai referensi. Konten maksimum 1280px, terpusat |

Mayoritas pembeli memakai ponsel: rancang dan uji mobile lebih dulu, desktop menyusul.

---

## 9. Aksesibilitas

- Kontras teks minimal WCAG AA (4,5:1 teks biasa). Teks di atas gambar wajib lewat overlay gradien.
- Semua gambar punya `alt` bermakna (dekoratif: `alt=""`).
- Navigasi keyboard penuh, urutan fokus logis, tautan lompat ke konten.
- Elemen interaktif minimal 44x44px di mobile.
- Label form eksplisit, galat dibacakan (`aria-live`), jangan hanya mengandalkan warna.
- Carousel dapat dijeda dan punya kontrol tombol.

---

## 10. Anggaran Performa Desain

| Aturan | Batas |
|---|---|
| Gambar | WebP/AVIF, `srcset` + `sizes`, `loading="lazy"` kecuali hero. Hero: preload, maksimal ~150 KB per ukuran |
| Poster kartu | Maksimal ~40 KB per gambar |
| Font | Self-host woff2 subset, maksimal 2 keluarga |
| CSS | Satu file hasil Tailwind (purge otomatis), minify, target < 40 KB terkompresi |
| JS landing | < 100 KB terkompresi. Hindari pustaka carousel berat, pakai CSS scroll-snap |
| `backdrop-filter` | Hanya pada sidebar, topbar, dan panel utama dashboard. Bukan pada puluhan kartu sekaligus (mahal di perangkat murah) |
| Bayangan dan glow | Hemat. Glow hanya pada elemen terpilih/hover |
| Layout shift | CLS < 0,1. Semua media punya dimensi |
| Fallback | Perangkat tanpa dukungan `backdrop-filter`: latar solid `plum-800/90` |

---

## 11. Aset dan Lisensi

- Artwork game: pakai press kit/aset resmi publisher sesuai ketentuannya, atau ilustrasi sendiri. Cek aturan penggunaan merek dagang tiap game sebelum tayang.
- Nama dan logo game hanya untuk mengidentifikasi produk (penggunaan nominatif), jangan menyiratkan afiliasi resmi. Tambahkan pernyataan "bukan afiliasi resmi" di footer bila berlaku.
- Gambar referensi `landing_page.png` dan `dashboard.png` dipakai untuk pengembangan saja, bukan di produksi.

---

## 12. Struktur Berkas Tampilan (usulan CI4)

```
app/Views/
  layouts/
    public.php        (navbar, footer, slot konten)
    dashboard.php     (sidebar, topbar, slot konten)
  landing/
    index.php
    sections/ hero.php  platforms.php  features.php  popular.php  news.php  newsletter.php
  game/
    index.php  show.php  (form top up)
  order/
    status.php
  dashboard/
    index.php  history.php  payments.php  notifications.php
  components/
    button.php  game_card_poster.php  game_card_skew.php  tag.php  status_pill.php  toast.php
public/
  assets/
    css/app.css   fonts/   img/
```

Gunakan `view_cell`/partial untuk komponen berulang, dan cache fragmen untuk bagian yang jarang berubah (daftar game populer, banner).

---

## 13. Checklist Penerimaan Desain

- [ ] Landing page memuat 9 seksi sesuai bagian 3 dan terasa sebanding dengan `landing_page.png`.
- [ ] Dashboard memuat sidebar, topbar, banner carousel, panel samping, dan grid rekomendasi sesuai `dashboard.png`.
- [ ] Satu warna aksen crimson konsisten di kedua area.
- [ ] Form top up dapat diselesaikan di mobile tanpa zoom, dengan satu tangan.
- [ ] Lighthouse mobile: Performa >= 90, Aksesibilitas >= 95 pada landing dan halaman produk.
- [ ] Tidak ada emoji dan tidak ada aset yang melanggar lisensi.
