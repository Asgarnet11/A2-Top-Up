<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $db = $this->db;

        // 1. SEED SHIELD USERS (Owner, Operator, Customer)
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');

        $usersData = [
            [
                'username' => 'owner',
                'email'    => 'owner@a2topup.com',
                'password' => 'OwnerPassword123!',
                'group'    => 'owner',
            ],
            [
                'username' => 'operator',
                'email'    => 'operator@a2topup.com',
                'password' => 'OperatorPassword123!',
                'group'    => 'operator',
            ],
            [
                'username' => 'customer',
                'email'    => 'customer@example.com',
                'password' => 'CustomerPassword123!',
                'group'    => 'user',
            ],
        ];

        foreach ($usersData as $userData) {
            $existing = $userModel->findByCredentials(['email' => $userData['email']]);
            if ($existing === null) {
                $user = new User([
                    'username' => $userData['username'],
                    'email'    => $userData['email'],
                    'password' => $userData['password'],
                ]);
                $userModel->save($user);

                /** @var User $savedUser */
                $savedUser = $userModel->findById($userModel->getInsertID());
                $savedUser->addGroup($userData['group']);
                $savedUser->activate();
            }
        }

        // 1b. Seed default TOTP 2FA secret for admin users
        $totpSecrets = [
            1 => 'JBSWY3DPEHPK3PXP', // owner
            2 => 'JBSWY3DPEHPK3PXQ', // operator
        ];
        foreach ($totpSecrets as $uid => $sec) {
            $hasTotp = $db->table('auth_identities')->where('user_id', $uid)->where('type', 'totp')->countAllResults();
            if ($hasTotp === 0) {
                $db->table('auth_identities')->insert([
                    'user_id'    => $uid,
                    'type'       => 'totp',
                    'name'       => 'totp_secret',
                    'secret'     => $sec,
                    'secret2'    => null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // 2. SEED GAMES & PRODUCTS
        $games = [
            [
                'name'          => 'Mobile Legends: Bang Bang',
                'slug'          => 'mobile-legends',
                'category'      => 'game',
                'publisher'     => 'Moonton',
                'rules_regex'   => '^[0-9]{4,10}$',
                'has_zone'      => 1,
                'zone_label'    => 'Zone ID (4-5 digit)',
                'user_id_label' => 'User ID',
                'instructions'  => 'Masukkan User ID dan Zone ID yang tertera pada profil game Anda. Contoh: 12345678 (1234).',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 1,
                'products'      => [
                    ['name' => 'Weekly Diamond Pass', 'sku' => 'ML_WDP', 'base' => 26000, 'margin_val' => 3000, 'sell' => 29000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '86 Diamonds', 'sku' => 'ML_86', 'base' => 19500, 'margin_val' => 2500, 'sell' => 22000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '172 Diamonds', 'sku' => 'ML_172', 'base' => 38500, 'margin_val' => 4500, 'sell' => 43000, 'badge' => null, 'promo' => 0],
                    ['name' => '257 Diamonds', 'sku' => 'ML_257', 'base' => 57500, 'margin_val' => 6500, 'sell' => 64000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '344 Diamonds', 'sku' => 'ML_344', 'base' => 77000, 'margin_val' => 8000, 'sell' => 85000, 'badge' => null, 'promo' => 0],
                    ['name' => '429 Diamonds', 'sku' => 'ML_429', 'base' => 96000, 'margin_val' => 10000, 'sell' => 106000, 'badge' => null, 'promo' => 0],
                    ['name' => '514 Diamonds', 'sku' => 'ML_514', 'base' => 115000, 'margin_val' => 11000, 'sell' => 126000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '706 Diamonds', 'sku' => 'ML_706', 'base' => 153000, 'margin_val' => 16000, 'sell' => 169000, 'badge' => null, 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Free Fire',
                'slug'          => 'free-fire',
                'category'      => 'game',
                'publisher'     => 'Garena',
                'rules_regex'   => '^[0-9]{8,12}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player ID',
                'instructions'  => 'Masukkan Player ID akun Free Fire Anda yang tertera di menu profil utama.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 2,
                'products'      => [
                    ['name' => '70 Diamonds', 'sku' => 'FF_70', 'base' => 8800, 'margin_val' => 1200, 'sell' => 10000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '140 Diamonds', 'sku' => 'FF_140', 'base' => 17500, 'margin_val' => 2500, 'sell' => 20000, 'badge' => null, 'promo' => 0],
                    ['name' => '355 Diamonds', 'sku' => 'FF_355', 'base' => 44000, 'margin_val' => 5000, 'sell' => 49000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '720 Diamonds', 'sku' => 'FF_720', 'base' => 88000, 'margin_val' => 9000, 'sell' => 97000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '1440 Diamonds', 'sku' => 'FF_1440', 'base' => 175000, 'margin_val' => 18000, 'sell' => 193000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Membership Mingguan', 'sku' => 'FF_MEM_W', 'base' => 27000, 'margin_val' => 3000, 'sell' => 30000, 'badge' => 'Terlaris', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'PUBG Mobile',
                'slug'          => 'pubg-mobile',
                'category'      => 'game',
                'publisher'     => 'Level Infinite',
                'rules_regex'   => '^[0-9]{7,12}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player ID',
                'instructions'  => 'Masukkan Character ID (angka) PUBG Mobile Anda.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 3,
                'products'      => [
                    ['name' => '60 UC', 'sku' => 'PUBG_60', 'base' => 13500, 'margin_val' => 1500, 'sell' => 15000, 'badge' => null, 'promo' => 0],
                    ['name' => '325 UC', 'sku' => 'PUBG_325', 'base' => 69000, 'margin_val' => 6000, 'sell' => 75000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '660 UC', 'sku' => 'PUBG_660', 'base' => 139000, 'margin_val' => 11000, 'sell' => 150000, 'badge' => 'Royale Pass', 'promo' => 0],
                    ['name' => '1800 UC', 'sku' => 'PUBG_1800', 'base' => 345000, 'margin_val' => 25000, 'sell' => 370000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '3850 UC', 'sku' => 'PUBG_3850', 'base' => 690000, 'margin_val' => 50000, 'sell' => 740000, 'badge' => null, 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Genshin Impact',
                'slug'          => 'genshin-impact',
                'category'      => 'game',
                'publisher'     => 'HoYoverse',
                'rules_regex'   => '^[0-9]{9}$',
                'has_zone'      => 1,
                'zone_label'    => 'Server (Asia / America / Europe / TW)',
                'user_id_label' => 'UID',
                'instructions'  => 'Masukkan 9 digit UID yang berada di pojok kanan bawah layar game.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 4,
                'products'      => [
                    ['name' => 'Blessing of the Welkin Moon', 'sku' => 'GI_WELKIN', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '60 Genesis Crystals', 'sku' => 'GI_60', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => null, 'promo' => 0],
                    ['name' => '300+30 Genesis Crystals', 'sku' => 'GI_330', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => null, 'promo' => 0],
                    ['name' => '980+110 Genesis Crystals', 'sku' => 'GI_1090', 'base' => 215000, 'margin_val' => 18000, 'sell' => 233000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1980+260 Genesis Crystals', 'sku' => 'GI_2240', 'base' => 435000, 'margin_val' => 35000, 'sell' => 470000, 'badge' => null, 'promo' => 0],
                    ['name' => '3280+600 Genesis Crystals', 'sku' => 'GI_3880', 'base' => 699000, 'margin_val' => 50000, 'sell' => 749000, 'badge' => 'Promo', 'promo' => 1],
                ],
            ],
            [
                'name'          => 'Valorant',
                'slug'          => 'valorant',
                'category'      => 'game',
                'publisher'     => 'Riot Games',
                'rules_regex'   => '^.{3,16}#[a-zA-Z0-9]{3,5}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Riot ID (Format: Name#Tag)',
                'instructions'  => 'Masukkan Riot ID lengkap beserta tagline, contoh: Player#ID1.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 5,
                'products'      => [
                    ['name' => '475 Valorant Points', 'sku' => 'VAL_475', 'base' => 50000, 'margin_val' => 5000, 'sell' => 55000, 'badge' => null, 'promo' => 0],
                    ['name' => '1000 Valorant Points', 'sku' => 'VAL_1000', 'base' => 100000, 'margin_val' => 9000, 'sell' => 109000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '2050 Valorant Points', 'sku' => 'VAL_2050', 'base' => 200000, 'margin_val' => 17000, 'sell' => 217000, 'badge' => null, 'promo' => 0],
                    ['name' => '3650 Valorant Points', 'sku' => 'VAL_3650', 'base' => 350000, 'margin_val' => 28000, 'sell' => 378000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '5350 Valorant Points', 'sku' => 'VAL_5350', 'base' => 500000, 'margin_val' => 40000, 'sell' => 540000, 'badge' => null, 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Honkai: Star Rail',
                'slug'          => 'honkai-star-rail',
                'category'      => 'game',
                'publisher'     => 'HoYoverse',
                'rules_regex'   => '^[0-9]{9}$',
                'has_zone'      => 1,
                'zone_label'    => 'Server (Asia / America / Europe / TW)',
                'user_id_label' => 'UID',
                'instructions'  => 'Masukkan 9 digit UID Honkai: Star Rail Anda.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 6,
                'products'      => [
                    ['name' => 'Express Supply Pass', 'sku' => 'HSR_PASS', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '60 Oneiric Shards', 'sku' => 'HSR_60', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => null, 'promo' => 0],
                    ['name' => '300+30 Oneiric Shards', 'sku' => 'HSR_330', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => null, 'promo' => 0],
                    ['name' => '980+110 Oneiric Shards', 'sku' => 'HSR_1090', 'base' => 215000, 'margin_val' => 18000, 'sell' => 233000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1980+260 Oneiric Shards', 'sku' => 'HSR_2240', 'base' => 435000, 'margin_val' => 35000, 'sell' => 470000, 'badge' => null, 'promo' => 0],
                ],
            ],
            [
                'name'          => 'EA Sports FC Mobile',
                'slug'          => 'fc-mobile',
                'category'      => 'game',
                'publisher'     => 'EA Sports',
                'rules_regex'   => '^[0-9a-zA-Z]{5,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'UID Akun',
                'instructions'  => 'Masukkan UID akun FC Mobile Anda pada menu pengaturan game.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 7,
                'products'      => [
                    ['name' => '100 FC Points', 'sku' => 'FCM_100', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => null, 'promo' => 0],
                    ['name' => '500 FC Points', 'sku' => 'FCM_500', 'base' => 69000, 'margin_val' => 6000, 'sell' => 75000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1050 FC Points', 'sku' => 'FCM_1050', 'base' => 139000, 'margin_val' => 11000, 'sell' => 150000, 'badge' => null, 'promo' => 0],
                    ['name' => '2200 FC Points', 'sku' => 'FCM_2200', 'base' => 279000, 'margin_val' => 21000, 'sell' => 300000, 'badge' => 'Promo', 'promo' => 1],
                ],
            ],
            [
                'name'          => 'Arena of Valor',
                'slug'          => 'arena-of-valor',
                'category'      => 'game',
                'publisher'     => 'Garena',
                'rules_regex'   => '^[0-9]{10,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'OpenID',
                'instructions'  => 'Masukkan OpenID akun Arena of Valor Anda dari menu Pengaturan game.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 8,
                'products'      => [
                    ['name' => '40 Vouchers', 'sku' => 'AOV_40', 'base' => 9000, 'margin_val' => 1500, 'sell' => 10500, 'badge' => null, 'promo' => 0],
                    ['name' => '90 Vouchers', 'sku' => 'AOV_90', 'base' => 18000, 'margin_val' => 2500, 'sell' => 20500, 'badge' => null, 'promo' => 0],
                    ['name' => '230 Vouchers', 'sku' => 'AOV_230', 'base' => 45000, 'margin_val' => 5000, 'sell' => 50000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '470 Vouchers', 'sku' => 'AOV_470', 'base' => 90000, 'margin_val' => 9000, 'sell' => 99000, 'badge' => null, 'promo' => 0],
                ],
            ],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($games as $game) {
            $products = $game['products'];
            unset($game['products']);

            $existingGame = $db->table('games')->where('slug', $game['slug'])->get()->getRow();
            if ($existingGame === null) {
                $game['created_at'] = $now;
                $game['updated_at'] = $now;
                $db->table('games')->insert($game);
                $gameId = (int) $db->insertID();
            } else {
                $gameId = (int) $existingGame->id;
            }

            foreach ($products as $idx => $p) {
                $existingProduct = $db->table('products')->where('provider_sku', $p['sku'])->get()->getRow();
                if ($existingProduct === null) {
                    $db->table('products')->insert([
                        'game_id'      => $gameId,
                        'name'         => $p['name'],
                        'provider_sku' => $p['sku'],
                        'base_price'   => $p['base'],
                        'margin_type'  => 'fixed',
                        'margin_value' => $p['margin_val'],
                        'sell_price'   => $p['sell'],
                        'status'       => 'active',
                        'is_promo'     => $p['promo'],
                        'badge'        => $p['badge'],
                        'sort_order'   => $idx + 1,
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }
        }

        // 3. SEED BANNERS
        $banners = [
            [
                'title'      => 'Top Up Kilat 24 Jam Nonstop',
                'subtitle'   => 'Proses otomatis hitungan detik, harga termurah bergaransi dan terpercaya.',
                'image'      => '/assets/img/banners/banner-1.webp',
                'target_url' => '/game/mobile-legends',
                'position'   => 'hero',
                'badge'      => 'Promo Kilat',
                'is_active'  => 1,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'Event Evangelion x PUBG Mobile',
                'subtitle'   => 'Skin eksklusif 4th Angel AUG & bonus UC melimpah untuk akun Anda.',
                'image'      => '/assets/img/banners/banner-2.webp',
                'target_url' => '/game/pubg-mobile',
                'position'   => 'hero',
                'badge'      => 'Event Spesial',
                'is_active'  => 1,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'PUBG Battlegrounds Termurah',
                'subtitle'   => 'Top up UC instan, aman dan legal langsung terkirim ke ID game.',
                'image'      => '/assets/img/banners/banner-3.webp',
                'target_url' => '/game/pubg-mobile',
                'position'   => 'hero',
                'badge'      => 'Terlaris',
                'is_active'  => 1,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($banners as $banner) {
            $existing = $db->table('banners')->where('sort_order', $banner['sort_order'])->get()->getRow();
            if ($existing === null) {
                $db->table('banners')->insert($banner);
            } else {
                $db->table('banners')->where('id', $existing->id)->update([
                    'title'      => $banner['title'],
                    'subtitle'   => $banner['subtitle'],
                    'image'      => $banner['image'],
                    'target_url' => $banner['target_url'],
                    'badge'      => $banner['badge'],
                    'is_active'  => $banner['is_active'],
                    'updated_at' => $now,
                ]);
            }
        }

        // 4. SEED FAQS
        $faqs = [
            [
                'question'   => 'Berapa lama proses top up diproses?',
                'answer'     => 'Top up diproses secara otomatis oleh sistem kami dalam waktu 10 hingga 60 detik setelah pembayaran Anda berhasil terverifikasi oleh payment gateway.',
                'category'   => 'umum',
                'sort_order' => 1,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Bagaimana jika saya salah memasukkan User ID atau Server?',
                'answer'     => 'Mohon pastikan User ID dan Server yang Anda masukkan sudah benar sebelum melakukan konfirmasi pembayaran. Karena pengiriman pesanan diproses secara otomatis oleh provider, kesalahan input data di luar tanggung jawab kami.',
                'category'   => 'transaksi',
                'sort_order' => 2,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Metode pembayaran apa saja yang didukung?',
                'answer'     => 'Kami mendukung pembayaran melalui QRIS (GoPay, OVO, DANA, ShopeePay, LinkAja) serta Virtual Account bank ternama (BCA, Mandiri, BNI, BRI, Permata).',
                'category'   => 'pembayaran',
                'sort_order' => 3,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Bagaimana cara memeriksa status pesanan saya?',
                'answer'     => 'Anda dapat memeriksa status pesanan secara langsung melalui halaman Cek Status Order dengan memasukkan nomor invoice pesanan Anda.',
                'category'   => 'transaksi',
                'sort_order' => 4,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Apakah harus membuat akun untuk melakukan top up?',
                'answer'     => 'Tidak wajib. Anda dapat langsung bertransaksi sebagai tamu (guest) hanya dengan memasukkan ID game dan nomor kontak WhatsApp/email. Namun dengan membuat akun, Anda dapat menyimpan ID favorit dan melihat riwayat belanja.',
                'category'   => 'akun',
                'sort_order' => 5,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Apa yang harus dilakukan jika pembayaran berhasil tetapi item belum masuk?',
                'answer'     => 'Jika status pesanan Anda belum berubah setelah 5 menit, silakan periksa status di menu Lacak Pesanan atau hubungi CS kami dengan menyertakan nomor invoice dan bukti pembayaran untuk percepatan pengecekan.',
                'category'   => 'transaksi',
                'sort_order' => 6,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Apakah tersedia garansi uang kembali (refund)?',
                'answer'     => 'Ya, jika pesanan mengalami kegagalan dari sisi sistem atau provider kami dan item tidak dapat dikirimkan, dana Anda akan dikembalikan 100% sesuai dengan Syarat dan Ketentuan layanan.',
                'category'   => 'kebijakan',
                'sort_order' => 7,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Apakah top up di A2 Topup legal dan aman untuk akun game?',
                'answer'     => 'Seluruh produk dan nominal yang kami sediakan bersumber langsung dari distributor dan provider resmi game. Proses pengiriman legal 100%, tanpa login password akun, dan dijamin aman dari risiko banned.',
                'category'   => 'keamanan',
                'sort_order' => 8,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($faqs as $faq) {
            $existing = $db->table('faqs')->where('question', $faq['question'])->get()->getRow();
            if ($existing === null) {
                $db->table('faqs')->insert($faq);
            }
        }
    }
}

