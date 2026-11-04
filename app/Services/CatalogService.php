<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BannerModel;
use App\Models\FaqModel;
use App\Models\GameModel;
use App\Models\ProductModel;

class CatalogService
{
    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected BannerModel $bannerModel;
    protected FaqModel $faqModel;

    public function __construct()
    {
        $this->gameModel    = new GameModel();
        $this->productModel = new ProductModel();
        $this->bannerModel  = new BannerModel();
        $this->faqModel     = new FaqModel();
    }

    /**
     * Get aggregated data for the landing page.
     * Cached in Redis for maximum performance.
     */
    public function getLandingData(): array
    {
        $cache = service('cache');
        $cacheKey = 'landing_page_data_v4';

        $cached = $cache->get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            return $cached;
        }

        $banners = $this->bannerModel->getActiveBanners('hero');
        $popularGames = $this->gameModel->getPopularGames(12);
        $allGames = $this->gameModel->getActiveGames();

        $categories = [
            ['id' => 'all', 'name' => 'Semua Kategori', 'icon' => 'grid'],
            ['id' => 'game', 'name' => 'Mobile Game', 'icon' => 'mobile'],
            ['id' => 'pc', 'name' => 'PC Game', 'icon' => 'pc'],
            ['id' => 'console', 'name' => 'Konsol', 'icon' => 'console'],
            ['id' => 'voucher', 'name' => 'Voucher', 'icon' => 'ticket'],
        ];

        // 4 Value Proposition Features (docs/design.md section 3)
        $features = [
            [
                'title'       => 'PROSES INSTAN',
                'description' => 'Top up otomatis 24 jam nonstop, pesanan terkirim dalam hitungan detik.',
                'link'        => '/cara-order',
                'icon'        => 'bolt',
            ],
            [
                'title'       => 'HARGA JUJUR',
                'description' => 'Harga transparan langsung dari provider resmi tanpa biaya tersembunyi.',
                'link'        => '/game',
                'icon'        => 'tag',
            ],
            [
                'title'       => 'PEMBAYARAN LENGKAP',
                'description' => 'Mendukung QRIS instan, Virtual Account semua bank, dan e-wallet.',
                'link'        => '/faq',
                'icon'        => 'wallet',
            ],
            [
                'title'       => 'DUKUNGAN CEPAT',
                'description' => 'Tim layanan pelanggan responsif siap membantu kendala setiap hari.',
                'link'        => '/kontak',
                'icon'        => 'headset',
            ],
        ];

        // Promo and News items with authentic artwork, highlights, and full terms & conditions
        $gameImagesBySlug = array_column($allGames, 'image', 'slug');
        $currentMonthYear = date('M Y');
        $news = [
            [
                'id'        => 'mlbb-cashback',
                'tag'       => 'EVENT',
                'title'     => 'Mobile Legends Season Reset: Promo Diamond Cashback 10%',
                'date'      => date('d M Y'),
                'period'    => '01 - 15 ' . $currentMonthYear,
                'summary'   => 'Sambut reset season baru Mobile Legends dengan bonus cashback saldo hingga 10% untuk seluruh nominal diamond pilihan di A2 Topup. Berlaku untuk pembayaran via QRIS dan Virtual Account.',
                'terms'     => [
                    'Berlaku untuk semua pengguna A2 Topup tanpa batasan frekuensi transaksi.',
                    'Potongan harga otomatis diterapkan langsung pada nominal produk bertanda promo.',
                    'Proses diamond masuk otomatis ke akun game dalam hitungan detik setelah pembayaran diverifikasi oleh sistem.',
                    'Pastikan User ID dan Zone ID telah dimasukkan dengan benar sebelum menyelesaikan checkout.',
                ],
                'cta_text'  => 'Top Up MLBB Sekarang',
                'link'      => '/game/mobile-legends',
                'image'     => $gameImagesBySlug['mobile-legends'] ?? '/assets/img/banners/banner-1.webp',
                'highlight' => 'Cashback 10%',
            ],
            [
                'id'        => 'ff-membership',
                'tag'       => 'PROMO',
                'title'     => 'Diskon Kilat Free Fire Membership Mingguan Spesial Akhir Pekan',
                'date'      => date('d M Y'),
                'period'    => 'Setiap Jumat - Minggu',
                'summary'   => 'Dapatkan harga termurah untuk Membership Mingguan Free Fire setiap akhir pekan. Klaim diamond harian dan reward eksklusif lebih hemat dengan proses instan 24 jam.',
                'terms'     => [
                    'Harga diskon spesial aktif otomatis setiap hari Jumat pukul 00.00 hingga Minggu 23.59 WIB.',
                    'Pengiriman dilakukan secara instan langsung ke akun game Free Fire Anda.',
                    'Pastikan User ID Free Fire dimasukkan dengan tepat tanpa spasi atau karakter khusus.',
                    'Jumlah pembelian dibatasi sesuai ketentuan akumulasi membership maksimal yang diizinkan publisher game.',
                ],
                'cta_text'  => 'Beli Membership FF',
                'link'      => '/game/free-fire',
                'image'     => $gameImagesBySlug['free-fire'] ?? '/assets/img/banners/banner-2.webp',
                'highlight' => 'Diskon Kilat',
            ],
            [
                'id'        => 'qris-update',
                'tag'       => 'UPDATE',
                'title'     => 'Metode Pembayaran QRIS Dinamis Kini Lebih Cepat Terverifikasi',
                'date'      => date('d M Y'),
                'period'    => 'Pembaruan Sistem',
                'summary'   => 'Sistem verifikasi pembayaran QRIS Dinamis di A2 Topup kini telah ditingkatkan. Waktu verifikasi otomatis berkurang dari 30 detik menjadi rata-rata 5-10 detik di seluruh aplikasi m-banking dan e-wallet resmi.',
                'terms'     => [
                    'Mendukung seluruh m-banking berizin Bank Indonesia (BCA, Mandiri, BRI, BNI) dan e-wallet (GoPay, OVO, DANA, ShopeePay).',
                    'Kode QR dinamis bersifat unik dan hanya berlaku selama 15 menit untuk satu transaksi.',
                    'Pastikan membayar tepat sesuai nominal yang tertera pada invoice agar sistem mendeteksi secara otomatis.',
                    'Jika terdapat kendala keterlambatan verifikasi lebih dari 5 menit, tim CS kami siap membantu via WhatsApp.',
                ],
                'cta_text'  => 'Lihat Panduan Bantuan',
                'link'      => '/faq',
                'image'     => '/assets/img/banners/banner-1.webp',
                'highlight' => 'Sistem Kilat',
            ],
            [
                'id'        => 'genshin-welkin',
                'tag'       => 'PROMO',
                'title'     => 'Bonus Welkin Moon Genshin Impact untuk Seluruh Pengguna Baru',
                'date'      => date('d M Y'),
                'period'    => '01 - 30 ' . $currentMonthYear,
                'summary'   => 'Pembelian Blessing of the Welkin Moon di A2 Topup kini mendapatkan potongan harga langsung. Dapatkan 300 Genesis Crystals instan dan 90 Primogems setiap hari selama 30 hari langsung ke akun Anda.',
                'terms'     => [
                    'Cukup masukkan UID Genshin Impact dan pilih Server yang sesuai.',
                    'Tidak memerlukan email atau password login akun game Anda, transaksi 100% aman dan legal.',
                    'Batas akumulasi durasi Welkin Moon maksimal adalah 180 hari sesuai aturan resmi HoYoverse.',
                    'Item akan langsung aktif dan bertambah di dalam game segera setelah pembayaran berstatus sukses.',
                ],
                'cta_text'  => 'Beli Welkin Moon',
                'link'      => '/game/genshin-impact',
                'image'     => $gameImagesBySlug['genshin-impact'] ?? '/assets/img/banners/banner-3.webp',
                'highlight' => 'Bonus Welkin',
            ],
        ];

        // Fetch active FAQs for landing page (E3)
        $faqs = $this->faqModel->getActiveFaqs();

        // Real order statistics for honest social proof (E4)
        $orderModel = new \App\Models\OrderModel();
        $totalOrders = (int) $orderModel->countAllResults();
        $successOrders = (int) $orderModel->where('status', 'SUCCESS')->countAllResults();

        $stats = [
            'total_orders'    => $totalOrders,
            'success_orders'  => $successOrders,
            'avg_speed'       => '10-60 Detik',
            'uptime'          => '24 Jam Nonstop',
            'is_real_data'    => true,
        ];

        $data = [
            'banners'      => $banners,
            'popularGames' => $popularGames,
            'allGames'     => $allGames,
            'categories'   => $categories,
            'features'     => $features,
            'news'         => $news,
            'faqs'         => $faqs,
            'stats'        => $stats,
        ];

        // Cache for 10 minutes in Redis
        $cache->save($cacheKey, $data, 600);

        return $data;
    }

    /**
     * Get catalog games with category filter and search.
     * Fragments cached in Redis when no custom search is requested.
     */
    public function getCatalog(?string $category = null, ?string $search = null): array
    {
        $cache = service('cache');
        $isSearch = $search !== null && trim($search) !== '';
        $cacheKey = 'catalog_list_' . ($category ?? 'all');

        if (!$isSearch) {
            $cached = $cache->get($cacheKey);
            if ($cached !== null && is_array($cached)) {
                return $cached;
            }
        }

        $games = $this->gameModel->getActiveGames($category, $search);

        if (!$isSearch) {
            $cache->save($cacheKey, $games, 300);
        }

        return $games;
    }

    /**
     * Get game details along with active products.
     * Cached in Redis for fast catalog view response.
     */
    public function getGameDetail(string $slug): ?array
    {
        $cache = service('cache');
        $cacheKey = 'catalog_game_detail_' . $slug;

        $cached = $cache->get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            return $cached;
        }

        $game = $this->gameModel->findBySlug($slug);
        if ($game === null) {
            return null;
        }

        $products = $this->productModel->getActiveByGame((int) $game['id']);

        $data = [
            'game'            => $game,
            'products'        => $products,
            'payment_methods' => $this->getAvailablePaymentMethods(),
        ];

        $cache->save($cacheKey, $data, 300);

        return $data;
    }

    /**
     * Available payment methods and fee structure.
     */
    public function getAvailablePaymentMethods(): array
    {
        return [
            [
                'group'   => 'QRIS & E-Wallet',
                'methods' => [
                    [
                        'code'     => 'qris',
                        'name'     => 'QRIS (Semua E-Wallet & Mobile Banking)',
                        'badge'    => 'Otomatis',
                        'logo'     => '/assets/img/payments/qris.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.007, // 0.7% QRIS standard
                        'min_fee'  => 0,
                    ],
                    [
                        'code'     => 'dana',
                        'name'     => 'DANA',
                        'badge'    => 'Instan',
                        'logo'     => '/assets/img/payments/dana.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.015,
                        'min_fee'  => 1000,
                    ],
                    [
                        'code'     => 'gopay',
                        'name'     => 'GoPay',
                        'badge'    => 'Instan',
                        'logo'     => '/assets/img/payments/gopay.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.015,
                        'min_fee'  => 1000,
                    ],
                    [
                        'code'     => 'ovo',
                        'name'     => 'OVO',
                        'badge'    => 'Instan',
                        'logo'     => '/assets/img/payments/ovo.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.015,
                        'min_fee'  => 1000,
                    ],
                    [
                        'code'     => 'shopeepay',
                        'name'     => 'ShopeePay',
                        'badge'    => 'Instan',
                        'logo'     => '/assets/img/payments/shopeepay.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.015,
                        'min_fee'  => 1000,
                    ],
                ],
            ],
            [
                'group'   => 'Virtual Account Bank (Verifikasi 24 Jam)',
                'methods' => [
                    [
                        'code'     => 'bca_va',
                        'name'     => 'BCA Virtual Account',
                        'badge'    => 'Favorit',
                        'logo'     => '/assets/img/payments/bca.svg',
                        'fee_type' => 'fixed',
                        'fee_rate' => 2500,
                        'min_fee'  => 2500,
                    ],
                    [
                        'code'     => 'mandiri_va',
                        'name'     => 'Mandiri Virtual Account',
                        'badge'    => null,
                        'logo'     => '/assets/img/payments/mandiri.svg',
                        'fee_type' => 'fixed',
                        'fee_rate' => 2500,
                        'min_fee'  => 2500,
                    ],
                    [
                        'code'     => 'bni_va',
                        'name'     => 'BNI Virtual Account',
                        'badge'    => null,
                        'logo'     => '/assets/img/payments/bni.svg',
                        'fee_type' => 'fixed',
                        'fee_rate' => 2500,
                        'min_fee'  => 2500,
                    ],
                    [
                        'code'     => 'bri_va',
                        'name'     => 'BRI Virtual Account',
                        'badge'    => null,
                        'logo'     => '/assets/img/payments/bri.svg',
                        'fee_type' => 'fixed',
                        'fee_rate' => 2500,
                        'min_fee'  => 2500,
                    ],
                    [
                        'code'     => 'permata_va',
                        'name'     => 'Permata Virtual Account',
                        'badge'    => null,
                        'logo'     => '/assets/img/payments/permata.svg',
                        'fee_type' => 'fixed',
                        'fee_rate' => 2500,
                        'min_fee'  => 2500,
                    ],
                ],
            ],
            [
                'group'   => 'Kartu Kredit & Global Payment',
                'methods' => [
                    [
                        'code'     => 'credit_card',
                        'name'     => 'Kartu Kredit (Visa / Mastercard)',
                        'badge'    => '3D Secure',
                        'logo'     => '/assets/img/payments/credit-card.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.029,
                        'min_fee'  => 2000,
                    ],
                    [
                        'code'     => 'paypal',
                        'name'     => 'PayPal Global',
                        'badge'    => 'USD / IDR',
                        'logo'     => '/assets/img/payments/paypal.svg',
                        'fee_type' => 'percentage',
                        'fee_rate' => 0.044,
                        'min_fee'  => 5000,
                    ],
                ],
            ],
        ];
    }

    /**
     * Invalidate catalog, game details, and landing caches.
     * Conforms to purge rules upon admin content changes (docs/SECURITY.md Section 3).
     */
    public function purgeCache(?string $slug = null): void
    {
        $cache = service('cache');
        $cache->delete('landing_page_data_v1');
        $cache->delete('catalog_list_all');
        $cache->delete('catalog_list_game');
        $cache->delete('catalog_list_pc');
        $cache->delete('catalog_list_console');
        $cache->delete('catalog_list_voucher');

        if ($slug !== null && $slug !== '') {
            $cache->delete('catalog_game_detail_' . $slug);
        }
    }
}
