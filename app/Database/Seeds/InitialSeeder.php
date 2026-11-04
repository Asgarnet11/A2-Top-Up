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
        $now = date('Y-m-d H:i:s');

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
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 2. SEED GAMES & PRODUCTS (18 Blockbuster Titles across Mobile, PC, Voucher & Console)
        $games = [
            // --- MOBILE GAMES (category: game) ---
            [
                'name'          => 'Mobile Legends: Bang Bang',
                'slug'          => 'mobile-legends',
                'category'      => 'game',
                'publisher'     => 'Moonton',
                'image'         => '/assets/img/games/mobile-legends.webp',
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
                    ['name' => 'Twilight Pass', 'sku' => 'ML_TWILIGHT', 'base' => 130000, 'margin_val' => 15000, 'sell' => 145000, 'badge' => 'Spesial', 'promo' => 0],
                    ['name' => 'Starlight Member', 'sku' => 'ML_STARLIGHT', 'base' => 135000, 'margin_val' => 15000, 'sell' => 150000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '1412 Diamonds', 'sku' => 'ML_1412', 'base' => 305000, 'margin_val' => 30000, 'sell' => 335000, 'badge' => null, 'promo' => 0],
                    ['name' => '2195 Diamonds', 'sku' => 'ML_2195', 'base' => 465000, 'margin_val' => 45000, 'sell' => 510000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Free Fire',
                'slug'          => 'free-fire',
                'category'      => 'game',
                'publisher'     => 'Garena',
                'image'         => '/assets/img/games/free-fire.webp',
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
                    ['name' => '2180 Diamonds', 'sku' => 'FF_2180', 'base' => 260000, 'margin_val' => 25000, 'sell' => 285000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Membership Mingguan', 'sku' => 'FF_MEM_W', 'base' => 27000, 'margin_val' => 3000, 'sell' => 30000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => 'Membership Bulanan', 'sku' => 'FF_MEM_M', 'base' => 85000, 'margin_val' => 10000, 'sell' => 95000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => 'Level Up Pass', 'sku' => 'FF_LVL_UP', 'base' => 22000, 'margin_val' => 3000, 'sell' => 25000, 'badge' => 'Spesial', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'PUBG Mobile',
                'slug'          => 'pubg-mobile',
                'category'      => 'game',
                'publisher'     => 'Level Infinite',
                'image'         => '/assets/img/games/pubg-mobile.webp',
                'rules_regex'   => '^[0-9]{7,12}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player ID',
                'instructions'  => 'Masukkan Character ID (angka) PUBG Mobile Anda.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 3,
                'products'      => [
                    ['name' => '60 UC', 'sku' => 'PUBG_60', 'base' => 13500, 'margin_val' => 1500, 'sell' => 15000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '325 UC', 'sku' => 'PUBG_325', 'base' => 69000, 'margin_val' => 6000, 'sell' => 75000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '660 UC', 'sku' => 'PUBG_660', 'base' => 139000, 'margin_val' => 11000, 'sell' => 150000, 'badge' => 'Royale Pass', 'promo' => 0],
                    ['name' => '1800 UC', 'sku' => 'PUBG_1800', 'base' => 345000, 'margin_val' => 25000, 'sell' => 370000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '3850 UC', 'sku' => 'PUBG_3850', 'base' => 690000, 'margin_val' => 50000, 'sell' => 740000, 'badge' => null, 'promo' => 0],
                    ['name' => '8100 UC', 'sku' => 'PUBG_8100', 'base' => 1380000, 'margin_val' => 100000, 'sell' => 1480000, 'badge' => 'Sultan', 'promo' => 0],
                    ['name' => 'Royale Pass Upgrade', 'sku' => 'PUBG_RP', 'base' => 145000, 'margin_val' => 15000, 'sell' => 160000, 'badge' => 'Terlaris', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Honor of Kings',
                'slug'          => 'honor-of-kings',
                'category'      => 'game',
                'publisher'     => 'Level Infinite',
                'image'         => '/assets/img/games/honor-of-kings.webp',
                'rules_regex'   => '^[0-9]{8,15}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player ID',
                'instructions'  => 'Masukkan Player ID Honor of Kings yang tertera di menu profil.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 4,
                'products'      => [
                    ['name' => '80 Tokens', 'sku' => 'HOK_80', 'base' => 13500, 'margin_val' => 1500, 'sell' => 15000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '240+17 Tokens', 'sku' => 'HOK_257', 'base' => 41000, 'margin_val' => 4000, 'sell' => 45000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '400+32 Tokens', 'sku' => 'HOK_432', 'base' => 69000, 'margin_val' => 6000, 'sell' => 75000, 'badge' => null, 'promo' => 0],
                    ['name' => '800+75 Tokens', 'sku' => 'HOK_875', 'base' => 136000, 'margin_val' => 12000, 'sell' => 148000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '1200+125 Tokens', 'sku' => 'HOK_1325', 'base' => 202000, 'margin_val' => 18000, 'sell' => 220000, 'badge' => null, 'promo' => 0],
                    ['name' => '2400+270 Tokens', 'sku' => 'HOK_2670', 'base' => 400000, 'margin_val' => 35000, 'sell' => 435000, 'badge' => 'Sultan', 'promo' => 0],
                    ['name' => 'Weekly Card Plus', 'sku' => 'HOK_WEEKLY', 'base' => 27000, 'margin_val' => 3000, 'sell' => 30000, 'badge' => 'Terlaris', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Genshin Impact',
                'slug'          => 'genshin-impact',
                'category'      => 'game',
                'publisher'     => 'HoYoverse',
                'image'         => '/assets/img/games/genshin-impact.webp',
                'rules_regex'   => '^[0-9]{9}$',
                'has_zone'      => 1,
                'zone_label'    => 'Server (Asia / America / Europe / TW)',
                'user_id_label' => 'UID',
                'instructions'  => 'Masukkan 9 digit UID yang berada di pojok kanan bawah layar game.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 5,
                'products'      => [
                    ['name' => 'Blessing of the Welkin Moon', 'sku' => 'GI_WELKIN', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '60 Genesis Crystals', 'sku' => 'GI_60', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '300+30 Genesis Crystals', 'sku' => 'GI_330', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => null, 'promo' => 0],
                    ['name' => '980+110 Genesis Crystals', 'sku' => 'GI_1090', 'base' => 215000, 'margin_val' => 18000, 'sell' => 233000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1980+260 Genesis Crystals', 'sku' => 'GI_2240', 'base' => 435000, 'margin_val' => 35000, 'sell' => 470000, 'badge' => null, 'promo' => 0],
                    ['name' => '3280+600 Genesis Crystals', 'sku' => 'GI_3880', 'base' => 699000, 'margin_val' => 50000, 'sell' => 749000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '6480+1600 Genesis Crystals', 'sku' => 'GI_8080', 'base' => 1350000, 'margin_val' => 100000, 'sell' => 1450000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Call of Duty: Mobile',
                'slug'          => 'codm',
                'category'      => 'game',
                'publisher'     => 'Garena',
                'image'         => '/assets/img/games/codm.webp',
                'rules_regex'   => '^[0-9]{15,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'OpenID',
                'instructions'  => 'Masukkan OpenID akun CODM Anda dari menu Pengaturan Akun game.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 6,
                'products'      => [
                    ['name' => '53 CP', 'sku' => 'CODM_53', 'base' => 9000, 'margin_val' => 1000, 'sell' => 10000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '106 CP', 'sku' => 'CODM_106', 'base' => 18000, 'margin_val' => 2000, 'sell' => 20000, 'badge' => null, 'promo' => 0],
                    ['name' => '265 CP', 'sku' => 'CODM_265', 'base' => 45000, 'margin_val' => 5000, 'sell' => 50000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '528 CP', 'sku' => 'CODM_528', 'base' => 90000, 'margin_val' => 9000, 'sell' => 99000, 'badge' => 'Battle Pass', 'promo' => 0],
                    ['name' => '1060 CP', 'sku' => 'CODM_1060', 'base' => 178000, 'margin_val' => 17000, 'sell' => 195000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '1600 CP', 'sku' => 'CODM_1600', 'base' => 265000, 'margin_val' => 25000, 'sell' => 290000, 'badge' => null, 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Roblox',
                'slug'          => 'roblox',
                'category'      => 'game',
                'publisher'     => 'Roblox Corporation',
                'image'         => '/assets/img/games/roblox.webp',
                'rules_regex'   => '^[a-zA-Z0-9_]{3,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Username Roblox',
                'instructions'  => 'Masukkan username akun Roblox Anda dengan benar (bukan display name).',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 7,
                'products'      => [
                    ['name' => '80 Robux', 'sku' => 'RBLX_80', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '400 Robux', 'sku' => 'RBLX_400', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '800 Robux', 'sku' => 'RBLX_800', 'base' => 135000, 'margin_val' => 14000, 'sell' => 149000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '1700 Robux', 'sku' => 'RBLX_1700', 'base' => 270000, 'margin_val' => 29000, 'sell' => 299000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '4500 Robux', 'sku' => 'RBLX_4500', 'base' => 680000, 'margin_val' => 65000, 'sell' => 745000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Brawl Stars',
                'slug'          => 'brawl-stars',
                'category'      => 'game',
                'publisher'     => 'Supercell',
                'image'         => '/assets/img/games/brawl-stars.webp',
                'rules_regex'   => '^#[a-zA-Z0-9]{6,12}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player Tag (contoh: #2Y9PQ8)',
                'instructions'  => 'Masukkan Player Tag game Brawl Stars Anda lengkap dengan simbol #.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 8,
                'products'      => [
                    ['name' => '30 Gems', 'sku' => 'BS_30', 'base' => 29000, 'margin_val' => 3000, 'sell' => 32000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '80 Gems', 'sku' => 'BS_80', 'base' => 72000, 'margin_val' => 7000, 'sell' => 79000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '170 Gems', 'sku' => 'BS_170', 'base' => 145000, 'margin_val' => 14000, 'sell' => 159000, 'badge' => 'Brawl Pass', 'promo' => 0],
                    ['name' => '360 Gems', 'sku' => 'BS_360', 'base' => 290000, 'margin_val' => 29000, 'sell' => 319000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '950 Gems', 'sku' => 'BS_950', 'base' => 730000, 'margin_val' => 69000, 'sell' => 799000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Clash of Clans',
                'slug'          => 'clash-of-clans',
                'category'      => 'game',
                'publisher'     => 'Supercell',
                'image'         => '/assets/img/games/clash-of-clans.webp',
                'rules_regex'   => '^#[a-zA-Z0-9]{6,12}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Player Tag (contoh: #9QP28R)',
                'instructions'  => 'Masukkan Player Tag profil akun Clash of Clans Anda.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 9,
                'products'      => [
                    ['name' => '80 Gems', 'sku' => 'COC_80', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '500 Gems', 'sku' => 'COC_500', 'base' => 72000, 'margin_val' => 7000, 'sell' => 79000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1200 Gems', 'sku' => 'COC_1200', 'base' => 145000, 'margin_val' => 14000, 'sell' => 159000, 'badge' => null, 'promo' => 0],
                    ['name' => '2500 Gems', 'sku' => 'COC_2500', 'base' => 290000, 'margin_val' => 29000, 'sell' => 319000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => 'Gold Pass Bulanan', 'sku' => 'COC_GOLD_PASS', 'base' => 99000, 'margin_val' => 10000, 'sell' => 109000, 'badge' => 'Terlaris', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'EA Sports FC Mobile',
                'slug'          => 'fc-mobile',
                'category'      => 'game',
                'publisher'     => 'EA Sports',
                'image'         => '/assets/img/games/fc-mobile.webp',
                'rules_regex'   => '^[0-9a-zA-Z]{5,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'UID Akun',
                'instructions'  => 'Masukkan UID akun FC Mobile Anda pada menu pengaturan game.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 10,
                'products'      => [
                    ['name' => '100 FC Points', 'sku' => 'FCM_100', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '500 FC Points', 'sku' => 'FCM_500', 'base' => 69000, 'margin_val' => 6000, 'sell' => 75000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1050 FC Points', 'sku' => 'FCM_1050', 'base' => 139000, 'margin_val' => 11000, 'sell' => 150000, 'badge' => null, 'promo' => 0],
                    ['name' => '2200 FC Points', 'sku' => 'FCM_2200', 'base' => 279000, 'margin_val' => 21000, 'sell' => 300000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '5700 FC Points', 'sku' => 'FCM_5700', 'base' => 690000, 'margin_val' => 60000, 'sell' => 750000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Honkai: Star Rail',
                'slug'          => 'honkai-star-rail',
                'category'      => 'game',
                'publisher'     => 'HoYoverse',
                'image'         => '/assets/img/games/honkai-star-rail.webp',
                'rules_regex'   => '^[0-9]{9}$',
                'has_zone'      => 1,
                'zone_label'    => 'Server (Asia / America / Europe / TW)',
                'user_id_label' => 'UID',
                'instructions'  => 'Masukkan 9 digit UID Honkai: Star Rail Anda.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 11,
                'products'      => [
                    ['name' => 'Express Supply Pass', 'sku' => 'HSR_PASS', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => '60 Oneiric Shards', 'sku' => 'HSR_60', 'base' => 14000, 'margin_val' => 2000, 'sell' => 16000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '300+30 Oneiric Shards', 'sku' => 'HSR_330', 'base' => 68000, 'margin_val' => 7000, 'sell' => 75000, 'badge' => null, 'promo' => 0],
                    ['name' => '980+110 Oneiric Shards', 'sku' => 'HSR_1090', 'base' => 215000, 'margin_val' => 18000, 'sell' => 233000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '1980+260 Oneiric Shards', 'sku' => 'HSR_2240', 'base' => 435000, 'margin_val' => 35000, 'sell' => 470000, 'badge' => null, 'promo' => 0],
                    ['name' => '3280+600 Oneiric Shards', 'sku' => 'HSR_3880', 'base' => 699000, 'margin_val' => 50000, 'sell' => 749000, 'badge' => 'Promo', 'promo' => 1],
                ],
            ],
            [
                'name'          => 'Arena of Valor',
                'slug'          => 'arena-of-valor',
                'category'      => 'game',
                'publisher'     => 'Garena',
                'image'         => '/assets/img/games/arena-of-valor.webp',
                'rules_regex'   => '^[0-9]{10,20}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'OpenID',
                'instructions'  => 'Masukkan OpenID akun Arena of Valor Anda dari menu Pengaturan game.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 12,
                'products'      => [
                    ['name' => '40 Vouchers', 'sku' => 'AOV_40', 'base' => 9000, 'margin_val' => 1500, 'sell' => 10500, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '90 Vouchers', 'sku' => 'AOV_90', 'base' => 18000, 'margin_val' => 2500, 'sell' => 20500, 'badge' => null, 'promo' => 0],
                    ['name' => '230 Vouchers', 'sku' => 'AOV_230', 'base' => 45000, 'margin_val' => 5000, 'sell' => 50000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '470 Vouchers', 'sku' => 'AOV_470', 'base' => 90000, 'margin_val' => 9000, 'sell' => 99000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '950 Vouchers', 'sku' => 'AOV_950', 'base' => 178000, 'margin_val' => 17000, 'sell' => 195000, 'badge' => null, 'promo' => 0],
                ],
            ],

            // --- PC & STEAM GAMES (category: pc) ---
            [
                'name'          => 'Valorant',
                'slug'          => 'valorant',
                'category'      => 'pc',
                'publisher'     => 'Riot Games',
                'image'         => '/assets/img/games/valorant.webp',
                'rules_regex'   => '^.{3,16}#[a-zA-Z0-9]{3,5}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Riot ID (Format: Name#Tag)',
                'instructions'  => 'Masukkan Riot ID lengkap beserta tagline, contoh: Player#ID1.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 13,
                'products'      => [
                    ['name' => '475 Valorant Points', 'sku' => 'VAL_475', 'base' => 50000, 'margin_val' => 5000, 'sell' => 55000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '1000 Valorant Points', 'sku' => 'VAL_1000', 'base' => 100000, 'margin_val' => 9000, 'sell' => 109000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '2050 Valorant Points', 'sku' => 'VAL_2050', 'base' => 200000, 'margin_val' => 17000, 'sell' => 217000, 'badge' => null, 'promo' => 0],
                    ['name' => '3650 Valorant Points', 'sku' => 'VAL_3650', 'base' => 350000, 'margin_val' => 28000, 'sell' => 378000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '5350 Valorant Points', 'sku' => 'VAL_5350', 'base' => 500000, 'margin_val' => 40000, 'sell' => 540000, 'badge' => null, 'promo' => 0],
                    ['name' => '11000 Valorant Points', 'sku' => 'VAL_11000', 'base' => 980000, 'margin_val' => 70000, 'sell' => 1050000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Point Blank',
                'slug'          => 'point-blank',
                'category'      => 'pc',
                'publisher'     => 'Zepetto',
                'image'         => '/assets/img/games/point-blank.webp',
                'rules_regex'   => '^[a-zA-Z0-9_]{4,16}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'PB User ID',
                'instructions'  => 'Masukkan User ID akun Point Blank Zepetto Anda.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 14,
                'products'      => [
                    ['name' => '1.200 PB Cash', 'sku' => 'PB_1200', 'base' => 10000, 'margin_val' => 1500, 'sell' => 11500, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => '2.400 PB Cash', 'sku' => 'PB_2400', 'base' => 20000, 'margin_val' => 2500, 'sell' => 22500, 'badge' => null, 'promo' => 0],
                    ['name' => '6.000 PB Cash', 'sku' => 'PB_6000', 'base' => 48000, 'margin_val' => 6000, 'sell' => 54000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => '12.000 PB Cash', 'sku' => 'PB_12000', 'base' => 95000, 'margin_val' => 10000, 'sell' => 105000, 'badge' => null, 'promo' => 0],
                    ['name' => '24.000 PB Cash', 'sku' => 'PB_24000', 'base' => 185000, 'margin_val' => 20000, 'sell' => 205000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => '36.000 PB Cash', 'sku' => 'PB_36000', 'base' => 275000, 'margin_val' => 30000, 'sell' => 305000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Steam Wallet Code IDR',
                'slug'          => 'steam-wallet-idr',
                'category'      => 'pc',
                'publisher'     => 'Valve',
                'image'         => '/assets/img/games/steam-wallet-idr.webp',
                'rules_regex'   => '^[0-9a-zA-Z]{4,25}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Nomor HP WhatsApp Penerima',
                'instructions'  => 'Kode voucher Steam Wallet akan langsung dikirimkan via WhatsApp dan tertera pada halaman rincian invoice.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 15,
                'products'      => [
                    ['name' => 'Steam Wallet IDR 12.000', 'sku' => 'STEAM_12K', 'base' => 13000, 'margin_val' => 1500, 'sell' => 14500, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 45.000', 'sku' => 'STEAM_45K', 'base' => 47000, 'margin_val' => 5000, 'sell' => 52000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 60.000', 'sku' => 'STEAM_60K', 'base' => 62000, 'margin_val' => 6000, 'sell' => 68000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 90.000', 'sku' => 'STEAM_90K', 'base' => 93000, 'margin_val' => 9000, 'sell' => 102000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 120.000', 'sku' => 'STEAM_120K', 'base' => 123000, 'margin_val' => 11000, 'sell' => 134000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 250.000', 'sku' => 'STEAM_250K', 'base' => 255000, 'margin_val' => 20000, 'sell' => 275000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => 'Steam Wallet IDR 400.000', 'sku' => 'STEAM_400K', 'base' => 408000, 'margin_val' => 30000, 'sell' => 438000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Steam Wallet IDR 600.000', 'sku' => 'STEAM_600K', 'base' => 610000, 'margin_val' => 45000, 'sell' => 655000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],

            // --- VOUCHERS DIGITAL (category: voucher) ---
            [
                'name'          => 'Google Play Voucher IDR',
                'slug'          => 'google-play-idr',
                'category'      => 'voucher',
                'publisher'     => 'Google',
                'image'         => '/assets/img/games/google-play-idr.webp',
                'rules_regex'   => '^[0-9a-zA-Z]{4,25}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Nomor HP WhatsApp Penerima',
                'instructions'  => 'Kode saldo Google Play resmi Indonesia akan dikirimkan otomatis setelah pembayaran sukses.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 16,
                'products'      => [
                    ['name' => 'Google Play IDR 20.000', 'sku' => 'GP_20K', 'base' => 20500, 'margin_val' => 2000, 'sell' => 22500, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => 'Google Play IDR 50.000', 'sku' => 'GP_50K', 'base' => 50500, 'margin_val' => 4000, 'sell' => 54500, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => 'Google Play IDR 100.000', 'sku' => 'GP_100K', 'base' => 100000, 'margin_val' => 7000, 'sell' => 107000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => 'Google Play IDR 150.000', 'sku' => 'GP_150K', 'base' => 150000, 'margin_val' => 9000, 'sell' => 159000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => 'Google Play IDR 300.000', 'sku' => 'GP_300K', 'base' => 300000, 'margin_val' => 18000, 'sell' => 318000, 'badge' => null, 'promo' => 0],
                    ['name' => 'Google Play IDR 500.000', 'sku' => 'GP_500K', 'base' => 500000, 'margin_val' => 28000, 'sell' => 528000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
            [
                'name'          => 'Spotify Premium',
                'slug'          => 'spotify-premium',
                'category'      => 'voucher',
                'publisher'     => 'Spotify',
                'image'         => '/assets/img/games/spotify-premium.webp',
                'rules_regex'   => '^[0-9a-zA-Z@._-]{4,50}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Email Akun Spotify',
                'instructions'  => 'Masukkan alamat email akun Spotify Indonesia Anda.',
                'status'        => 'active',
                'is_popular'    => 0,
                'sort_order'    => 17,
                'products'      => [
                    ['name' => 'Spotify Individual 1 Bulan', 'sku' => 'SPOTIFY_1M', 'base' => 54000, 'margin_val' => 5000, 'sell' => 59000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => 'Spotify Individual 3 Bulan', 'sku' => 'SPOTIFY_3M', 'base' => 160000, 'margin_val' => 15000, 'sell' => 175000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => 'Spotify Duo 1 Bulan', 'sku' => 'SPOTIFY_DUO_1M', 'base' => 72000, 'margin_val' => 7000, 'sell' => 79000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => 'Spotify Family 1 Bulan', 'sku' => 'SPOTIFY_FAM_1M', 'base' => 86000, 'margin_val' => 9000, 'sell' => 95000, 'badge' => null, 'promo' => 0],
                ],
            ],

            // --- CONSOLE (category: console) ---
            [
                'name'          => 'PlayStation Network (PSN) Card IDR',
                'slug'          => 'psn-card-idr',
                'category'      => 'console',
                'publisher'     => 'Sony Interactive Entertainment',
                'image'         => '/assets/img/games/psn-card-idr.webp',
                'rules_regex'   => '^[0-9a-zA-Z]{4,25}$',
                'has_zone'      => 0,
                'zone_label'    => null,
                'user_id_label' => 'Nomor HP WhatsApp Penerima',
                'instructions'  => 'Kode digital voucher PSN region Indonesia akan dikirimkan otomatis setelah transaksi terverifikasi.',
                'status'        => 'active',
                'is_popular'    => 1,
                'sort_order'    => 18,
                'products'      => [
                    ['name' => 'PSN Card IDR 100.000', 'sku' => 'PSN_100K', 'base' => 105000, 'margin_val' => 7000, 'sell' => 112000, 'badge' => 'Hemat', 'promo' => 0],
                    ['name' => 'PSN Card IDR 200.000', 'sku' => 'PSN_200K', 'base' => 205000, 'margin_val' => 14000, 'sell' => 219000, 'badge' => 'Populer', 'promo' => 0],
                    ['name' => 'PSN Card IDR 400.000', 'sku' => 'PSN_400K', 'base' => 410000, 'margin_val' => 25000, 'sell' => 435000, 'badge' => 'Terlaris', 'promo' => 0],
                    ['name' => 'PSN Card IDR 600.000', 'sku' => 'PSN_600K', 'base' => 610000, 'margin_val' => 38000, 'sell' => 648000, 'badge' => 'Promo', 'promo' => 1],
                    ['name' => 'PSN Card IDR 1.000.000', 'sku' => 'PSN_1000K', 'base' => 1010000, 'margin_val' => 65000, 'sell' => 1075000, 'badge' => 'Sultan', 'promo' => 0],
                ],
            ],
        ];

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
                $db->table('games')->where('id', $gameId)->update([
                    'name'          => $game['name'],
                    'category'      => $game['category'],
                    'publisher'     => $game['publisher'],
                    'image'         => $game['image'],
                    'rules_regex'   => $game['rules_regex'],
                    'has_zone'      => $game['has_zone'],
                    'zone_label'    => $game['zone_label'],
                    'user_id_label' => $game['user_id_label'],
                    'instructions'  => $game['instructions'],
                    'status'        => $game['status'],
                    'is_popular'    => $game['is_popular'],
                    'sort_order'    => $game['sort_order'],
                    'updated_at'    => $now,
                ]);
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
                } else {
                    $db->table('products')->where('id', $existingProduct->id)->update([
                        'game_id'      => $gameId,
                        'name'         => $p['name'],
                        'base_price'   => $p['base'],
                        'margin_type'  => 'fixed',
                        'margin_value' => $p['margin_val'],
                        'sell_price'   => $p['sell'],
                        'status'       => 'active',
                        'is_promo'     => $p['promo'],
                        'badge'        => $p['badge'],
                        'sort_order'   => $idx + 1,
                        'updated_at'   => $now,
                    ]);
                }
            }
        }

        // 3. SEED DIVERSE TRANSACTIONS (Sukses & Tidak Sukses)
        $this->seedRealisticTransactions($db);

        // 4. SEED BANNERS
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
            [
                'title'      => 'Promo Eksklusif Game Konsol & PC',
                'subtitle'   => 'Voucher PlayStation Network, Steam Wallet, dan game favorit diskon hingga 20%.',
                'image'      => '/assets/img/banners/banner-4.webp',
                'target_url' => '/game/psn-card-idr',
                'position'   => 'hero',
                'badge'      => 'Spesial Konsol',
                'is_active'  => 1,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'Blockbuster Games & Steam Wallet',
                'subtitle'   => 'Dapatkan saldo game PC & AAA titles terbaru dengan harga termurah dan proses kilat.',
                'image'      => '/assets/img/banners/banner-5.webp',
                'target_url' => '/game/steam-wallet-idr',
                'position'   => 'hero',
                'badge'      => 'Trending 2026',
                'is_active'  => 1,
                'sort_order' => 5,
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

        // 5. SEED FAQS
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

        // 6. SEED SAMPLE PROMO POPUP (NON-PRODUCTION ONLY, LABELED "[Contoh]")
        if (ENVIRONMENT !== 'production') {
            $hasSamplePopup = $db->table('popups')->like('title', '[Contoh]')->countAllResults();
            if ($hasSamplePopup === 0) {
                $db->table('popups')->insert([
                    'title'         => '[Contoh] Promo Kilat Mobile Legends Weekend Cash',
                    'image_desktop' => '/assets/img/banners/banner-1.webp',
                    'image_mobile'  => '/assets/img/banners/banner-1.webp',
                    'alt_text'      => 'Promo Kilat Mobile Legends Weekend Cash Diskon Spesial',
                    'target_url'    => '/game/mobile-legends',
                    'button_text'   => 'Klaim Promo',
                    'start_at'      => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'end_at'        => date('Y-m-d H:i:s', strtotime('+30 days')),
                    'is_active'     => 1,
                    'priority'      => 10,
                    'show_on'       => json_encode(['/', '/game']),
                    'frequency'     => 'once_per_session',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    /**
     * Seed a realistic dataset of Successful and Unsuccessful Transactions.
     */
    protected function seedRealisticTransactions($db): void
    {
        // Check if we already seeded transactions
        $existingCount = $db->table('orders')->where('idempotency_key LIKE', 'SEED-%')->countAllResults();
        if ($existingCount >= 40) {
            return;
        }

        // Fetch sample products with game info
        $products = $db->table('products')
            ->select('products.id, products.name as product_name, products.base_price, products.sell_price, products.provider_sku, games.id as game_id, games.name as game_name, games.has_zone')
            ->join('games', 'games.id = products.game_id')
            ->where('products.status', 'active')
            ->get()->getResultArray();

        if (empty($products)) {
            return;
        }

        $paymentMethods = ['qris', 'bca_va', 'mandiri_va', 'bni_va', 'bri_va', 'gopay', 'dana', 'ovo', 'shopeepay'];
        $contacts = [
            '081289123456', '081398765432', '085712348765', '082198761234',
            '087812983476', '089612345678', '085298127634', '081234567890'
        ];

        // Seed 25 SUCCESSFUL Orders
        for ($i = 1; $i <= 25; $i++) {
            $p = $products[array_rand($products)];
            $hoursAgo = rand(1, 120);
            $createdAt = date('Y-m-d H:i:s', strtotime("-{$hoursAgo} hours"));
            $paidAt = date('Y-m-d H:i:s', strtotime($createdAt . ' +2 minutes'));
            $completedAt = date('Y-m-d H:i:s', strtotime($paidAt . ' +15 seconds'));
            $invoiceNo = 'INV202611' . str_pad((string) (1000 + $i), 4, '0', STR_PAD_LEFT) . strtoupper(bin2hex(random_bytes(3)));
            $custNo = (string) rand(10000000, 99999999);
            $zoneId = !empty($p['has_zone']) ? (string) rand(1000, 9999) : null;
            $payMethod = $paymentMethods[array_rand($paymentMethods)];

            $orderData = [
                'invoice_no'      => $invoiceNo,
                'user_id'         => ($i % 3 === 0) ? 3 : null,
                'contact'         => $contacts[array_rand($contacts)],
                'contact_type'    => 'whatsapp',
                'game_id'         => (int) $p['game_id'],
                'product_id'      => (int) $p['id'],
                'customer_no'     => $custNo,
                'zone_id'         => $zoneId,
                'game_name'       => $p['game_name'],
                'product_name'    => $p['product_name'],
                'base_price'      => $p['base_price'],
                'sell_price'      => $p['sell_price'],
                'fee'             => 0.00,
                'total'           => $p['sell_price'],
                'price_snapshot'  => json_encode(['base' => $p['base_price'], 'sell' => $p['sell_price'], 'fee' => 0]),
                'payment_method'  => $payMethod,
                'status'          => 'SUCCESS',
                'idempotency_key' => 'SEED-SUC-' . $invoiceNo,
                'access_token'    => bin2hex(random_bytes(16)),
                'paid_at'         => $paidAt,
                'completed_at'    => $completedAt,
                'created_at'      => $createdAt,
                'updated_at'      => $completedAt,
            ];

            $db->table('orders')->insert($orderData);
            $orderId = (int) $db->insertID();

            // Link Payment
            $db->table('payments')->insert([
                'order_id'          => $orderId,
                'gateway'           => 'midtrans',
                'gateway_ref'       => 'MID-' . $invoiceNo,
                'method'            => $payMethod,
                'status'            => 'settlement',
                'amount'            => $p['sell_price'],
                'fee'               => 0.00,
                'snap_token'        => 'snap_' . bin2hex(random_bytes(8)),
                'snap_redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . bin2hex(random_bytes(8)),
                'payload'           => json_encode(['transaction_status' => 'settlement', 'payment_type' => $payMethod]),
                'created_at'        => $createdAt,
                'updated_at'        => $paidAt,
            ]);

            // Status logs
            $db->table('order_status_logs')->insertBatch([
                [
                    'order_id'        => $orderId,
                    'previous_status' => 'PENDING_PAYMENT',
                    'new_status'      => 'PAID',
                    'source'          => 'webhook.midtrans',
                    'payload'         => json_encode(['method' => $payMethod, 'status' => 'settlement']),
                    'ip_address'      => '127.0.0.1',
                    'created_at'      => $paidAt,
                ],
                [
                    'order_id'        => $orderId,
                    'previous_status' => 'PAID',
                    'new_status'      => 'PROCESSING',
                    'source'          => 'fulfillment.worker',
                    'payload'         => json_encode(['action' => 'dispatch_provider']),
                    'ip_address'      => '127.0.0.1',
                    'created_at'      => date('Y-m-d H:i:s', strtotime($paidAt . ' +5 seconds')),
                ],
                [
                    'order_id'        => $orderId,
                    'previous_status' => 'PROCESSING',
                    'new_status'      => 'SUCCESS',
                    'source'          => 'provider.digiflazz',
                    'payload'         => json_encode(['rc' => '00', 'sn' => 'SN' . rand(10000000, 99999999)]),
                    'ip_address'      => '127.0.0.1',
                    'created_at'      => $completedAt,
                ],
            ]);

            // Provider transaction
            $db->table('provider_transactions')->insert([
                'order_id'          => $orderId,
                'provider'          => 'digiflazz',
                'ref_id'            => 'DF-' . $invoiceNo,
                'buyer_sku_code'    => $p['provider_sku'],
                'customer_no'       => $custNo . ($zoneId ? $zoneId : ''),
                'request_payload'   => json_encode(['sku' => $p['provider_sku'], 'target' => $custNo]),
                'response_payload'  => json_encode(['rc' => '00', 'status' => 'Sukses', 'sn' => 'SN' . rand(10000000, 99999999)]),
                'rc'                => '00',
                'status'            => 'SUCCESS',
                'sn'                => 'SN' . rand(10000000, 99999999),
                'price'             => $p['base_price'],
                'message'           => 'Topup Berhasil Terkirim',
                'created_at'        => $paidAt,
                'updated_at'        => $completedAt,
            ]);
        }

        // Seed UNSUCCESSFUL Orders (EXPIRED, FAILED_PROVIDER, REFUNDED, CANCELED, NEEDS_REVIEW)
        $unsuccessfulSpecs = [
            ['type' => 'EXPIRED', 'count' => 6, 'pay_status' => 'expire', 'reason' => 'Kedaluwarsa Pembayaran (Batas Waktu Habis)'],
            ['type' => 'FAILED_PROVIDER', 'count' => 6, 'pay_status' => 'settlement', 'reason' => 'User ID / Akun Tidak Ditemukan oleh Provider'],
            ['type' => 'REFUNDED', 'count' => 3, 'pay_status' => 'settlement', 'reason' => 'Dana Dikembalikan ke Pembeli via CS'],
            ['type' => 'CANCELED', 'count' => 3, 'pay_status' => 'cancel', 'reason' => 'Dibatalkan oleh Pengguna'],
            ['type' => 'NEEDS_REVIEW', 'count' => 2, 'pay_status' => 'settlement', 'reason' => 'Ditahan Sistem untuk Verifikasi Keamanan'],
        ];

        $idxFail = 1;
        foreach ($unsuccessfulSpecs as $spec) {
            for ($k = 0; $k < $spec['count']; $k++) {
                $idxFail++;
                $p = $products[array_rand($products)];
                $hoursAgo = rand(2, 96);
                $createdAt = date('Y-m-d H:i:s', strtotime("-{$hoursAgo} hours"));
                $invoiceNo = 'INV202611' . str_pad((string) (3000 + $idxFail), 4, '0', STR_PAD_LEFT) . strtoupper(bin2hex(random_bytes(3)));
                $custNo = (string) rand(10000000, 99999999);
                $zoneId = !empty($p['has_zone']) ? (string) rand(1000, 9999) : null;
                $payMethod = $paymentMethods[array_rand($paymentMethods)];
                $isPaid = in_array($spec['type'], ['FAILED_PROVIDER', 'REFUNDED', 'NEEDS_REVIEW'], true);
                $paidAt = $isPaid ? date('Y-m-d H:i:s', strtotime($createdAt . ' +3 minutes')) : null;

                $orderData = [
                    'invoice_no'      => $invoiceNo,
                    'user_id'         => null,
                    'contact'         => $contacts[array_rand($contacts)],
                    'contact_type'    => 'whatsapp',
                    'game_id'         => (int) $p['game_id'],
                    'product_id'      => (int) $p['id'],
                    'customer_no'     => $custNo,
                    'zone_id'         => $zoneId,
                    'game_name'       => $p['game_name'],
                    'product_name'    => $p['product_name'],
                    'base_price'      => $p['base_price'],
                    'sell_price'      => $p['sell_price'],
                    'fee'             => 0.00,
                    'total'           => $p['sell_price'],
                    'price_snapshot'  => json_encode(['base' => $p['base_price'], 'sell' => $p['sell_price'], 'fee' => 0]),
                    'payment_method'  => $payMethod,
                    'status'          => $spec['type'],
                    'idempotency_key' => 'SEED-FAIL-' . $invoiceNo,
                    'access_token'    => bin2hex(random_bytes(16)),
                    'notes'           => $spec['reason'],
                    'paid_at'         => $paidAt,
                    'completed_at'    => null,
                    'created_at'      => $createdAt,
                    'updated_at'      => date('Y-m-d H:i:s', strtotime($createdAt . ' +30 minutes')),
                ];

                $db->table('orders')->insert($orderData);
                $orderId = (int) $db->insertID();

                // Payment
                $db->table('payments')->insert([
                    'order_id'          => $orderId,
                    'gateway'           => 'midtrans',
                    'gateway_ref'       => 'MID-' . $invoiceNo,
                    'method'            => $payMethod,
                    'status'            => $spec['pay_status'],
                    'amount'            => $p['sell_price'],
                    'fee'               => 0.00,
                    'snap_token'        => 'snap_' . bin2hex(random_bytes(8)),
                    'snap_redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . bin2hex(random_bytes(8)),
                    'payload'           => json_encode(['transaction_status' => $spec['pay_status'], 'reason' => $spec['reason']]),
                    'created_at'        => $createdAt,
                    'updated_at'        => date('Y-m-d H:i:s', strtotime($createdAt . ' +10 minutes')),
                ]);

                // Logs
                if ($spec['type'] === 'EXPIRED') {
                    $db->table('order_status_logs')->insert([
                        'order_id'        => $orderId,
                        'previous_status' => 'PENDING_PAYMENT',
                        'new_status'      => 'EXPIRED',
                        'source'          => 'system.expiry_watcher',
                        'payload'         => json_encode(['reason' => 'Waktu pembayaran 24 jam telah habis']),
                        'ip_address'      => '127.0.0.1',
                        'created_at'      => date('Y-m-d H:i:s', strtotime($createdAt . ' +24 hours')),
                    ]);
                } elseif ($spec['type'] === 'FAILED_PROVIDER') {
                    $db->table('order_status_logs')->insertBatch([
                        [
                            'order_id'        => $orderId,
                            'previous_status' => 'PENDING_PAYMENT',
                            'new_status'      => 'PAID',
                            'source'          => 'webhook.midtrans',
                            'payload'         => json_encode(['status' => 'settlement']),
                            'ip_address'      => '127.0.0.1',
                            'created_at'      => $paidAt,
                        ],
                        [
                            'order_id'        => $orderId,
                            'previous_status' => 'PAID',
                            'new_status'      => 'PROCESSING',
                            'source'          => 'fulfillment.worker',
                            'payload'         => json_encode(['action' => 'dispatch_provider']),
                            'ip_address'      => '127.0.0.1',
                            'created_at'      => date('Y-m-d H:i:s', strtotime($paidAt . ' +5 seconds')),
                        ],
                        [
                            'order_id'        => $orderId,
                            'previous_status' => 'PROCESSING',
                            'new_status'      => 'FAILED_PROVIDER',
                            'source'          => 'provider.digiflazz',
                            'payload'         => json_encode(['rc' => '41', 'message' => 'Nomor ID Akun Game Tidak Ditemukan']),
                            'ip_address'      => '127.0.0.1',
                            'created_at'      => date('Y-m-d H:i:s', strtotime($paidAt . ' +30 seconds')),
                        ],
                    ]);

                    $db->table('provider_transactions')->insert([
                        'order_id'          => $orderId,
                        'provider'          => 'digiflazz',
                        'ref_id'            => 'DF-' . $invoiceNo,
                        'buyer_sku_code'    => $p['provider_sku'],
                        'customer_no'       => $custNo . ($zoneId ? $zoneId : ''),
                        'request_payload'   => json_encode(['sku' => $p['provider_sku'], 'target' => $custNo]),
                        'response_payload'  => json_encode(['rc' => '41', 'status' => 'Gagal', 'message' => 'Nomor ID Akun Game Tidak Ditemukan']),
                        'rc'                => '41',
                        'status'            => 'FAILED',
                        'sn'                => null,
                        'price'             => $p['base_price'],
                        'message'           => 'Nomor ID Akun Game Tidak Ditemukan',
                        'created_at'        => $paidAt,
                        'updated_at'        => date('Y-m-d H:i:s', strtotime($paidAt . ' +30 seconds')),
                    ]);
                } elseif ($spec['type'] === 'REFUNDED') {
                    $db->table('order_status_logs')->insertBatch([
                        [
                            'order_id'        => $orderId,
                            'previous_status' => 'FAILED_PROVIDER',
                            'new_status'      => 'REFUNDED',
                            'source'          => 'admin.refund',
                            'payload'         => json_encode(['notes' => 'Pengembalian dana 100% diproses']),
                            'ip_address'      => '127.0.0.1',
                            'created_at'      => date('Y-m-d H:i:s', strtotime($paidAt . ' +2 hours')),
                        ],
                    ]);
                } elseif ($spec['type'] === 'CANCELED') {
                    $db->table('order_status_logs')->insert([
                        'order_id'        => $orderId,
                        'previous_status' => 'PENDING_PAYMENT',
                        'new_status'      => 'CANCELED',
                        'source'          => 'user.cancel',
                        'payload'         => json_encode(['reason' => 'Pengguna membatalkan pembayaran']),
                        'ip_address'      => '127.0.0.1',
                        'created_at'      => date('Y-m-d H:i:s', strtotime($createdAt . ' +15 minutes')),
                    ]);
                } elseif ($spec['type'] === 'NEEDS_REVIEW') {
                    $db->table('order_status_logs')->insert([
                        'order_id'        => $orderId,
                        'previous_status' => 'PAID',
                        'new_status'      => 'NEEDS_REVIEW',
                        'source'          => 'fraud.guard',
                        'payload'         => json_encode(['alert' => 'Pola pesanan cepat, butuh konfirmasi']),
                        'ip_address'      => '127.0.0.1',
                        'created_at'      => date('Y-m-d H:i:s', strtotime($paidAt . ' +1 minute')),
                    ]);
                }
            }
        }
    }
}
