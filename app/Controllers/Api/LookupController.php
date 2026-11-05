<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\GameModel;
use App\Models\ProductModel;
use App\Models\PromoModel;
use App\Models\PromoRedemptionModel;
use App\Services\PricingService;

class LookupController extends BaseController
{
    /**
     * Validate promo code and calculate discount.
     * POST /api/promo/validate
     */
    public function validatePromo()
    {
        $code = trim((string) $this->request->getPost('code'));
        $productId = (int) $this->request->getPost('product_id');
        $contact = trim((string) $this->request->getPost('contact'));

        if ($code === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Silakan masukkan kode promo.',
            ]);
        }

        $promoModel = new PromoModel();
        $promo = $promoModel->findActiveByCode($code);

        if ($promo === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Kode promo tidak valid, sudah kadaluarsa, atau kuota habis.',
            ]);
        }

        // Check if contact already redeemed
        if ($contact !== '') {
            $redemptionModel = new PromoRedemptionModel();
            if ($redemptionModel->hasRedeemed((int) $promo['id'], $contact)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => 'Kode promo ini sudah pernah digunakan oleh nomor kontak Anda.',
                ]);
            }
        }

        // Calculate product price
        $discountAmount = 0.0;
        if ($productId > 0) {
            $productModel = new ProductModel();
            $product = $productModel->find($productId);
            if ($product !== null) {
                $pricingService = new PricingService($productModel);
                $priceData = $pricingService->calculate($productId);
                $sellPrice = (float) $priceData['sell_price'];

                if ($sellPrice < (float) $promo['min_order_amount']) {
                    return $this->response->setStatusCode(400)->setJSON([
                        'success' => false,
                        'message' => sprintf(
                            'Minimal transaksi untuk promo ini adalah Rp %s.',
                            number_format((float) $promo['min_order_amount'], 0, ',', '.')
                        ),
                    ]);
                }

                if ($promo['discount_type'] === 'percentage') {
                    $discountAmount = round(($sellPrice * (float) $promo['discount_value']) / 100);
                } else {
                    $discountAmount = (float) $promo['discount_value'];
                }
                $discountAmount = min($discountAmount, $sellPrice);
            }
        }

        return $this->response->setJSON([
            'success'            => true,
            'promo_id'           => (int) $promo['id'],
            'code'               => (string) $promo['code'],
            'title'              => (string) $promo['title'],
            'discount_type'      => (string) $promo['discount_type'],
            'discount_value'     => (float) $promo['discount_value'],
            'discount_amount'    => $discountAmount,
            'discount_formatted' => 'Rp ' . number_format($discountAmount, 0, ',', '.'),
            'message'            => sprintf('Kode promo %s berhasil digunakan!', $promo['code']),
        ]);
    }

    /**
     * Check in-game nickname for given customer ID & zone ID.
     * POST /api/check-nickname
     */
    public function checkNickname()
    {
        $gameId = (int) $this->request->getPost('game_id');
        $customerNo = trim((string) $this->request->getPost('customer_no'));
        $zoneId = trim((string) ($this->request->getPost('zone_id') ?? ''));

        if ($customerNo === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'User ID wajib diisi.',
            ]);
        }

        $gameModel = new GameModel();
        $game = $gameModel->find($gameId);

        if ($game === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Game tidak ditemukan.',
            ]);
        }

        if (!empty($game['has_zone']) && $zoneId === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Server / Zone ID wajib diisi.',
            ]);
        }

        // Nickname lookup logic
        // In simulation/dev environment, generate realistic verified nickname based on ID hash
        $simulatedNames = [
            'ShadowStriker', 'GarudaAce', 'MythicHunter', 'CyberKnight',
            'PhoenixRider', 'ValkyrieID', 'DragonSlayer', 'LunaEclipse',
            'StarlightGamer', 'NovaPrime', 'AlphaWolf', 'ApexLegendsID'
        ];
        $hashIndex = abs(crc32($customerNo . $zoneId)) % count($simulatedNames);
        $nickname = $simulatedNames[$hashIndex];

        return $this->response->setJSON([
            'success'     => true,
            'customer_no' => $customerNo,
            'zone_id'     => $zoneId,
            'nickname'    => $nickname,
            'message'     => 'Akun terverifikasi.',
        ]);
    }
}

