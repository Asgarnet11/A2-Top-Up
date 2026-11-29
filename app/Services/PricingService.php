<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ProductModel;
use RuntimeException;

class PricingService
{
    protected ProductModel $productModel;

    public function __construct(?ProductModel $productModel = null)
    {
        $this->productModel = $productModel ?? new ProductModel();
    }

    /**
     * Calculate price and produce a secure price snapshot for an order.
     * Always recalculated on the server; client prices are strictly ignored.
     *
     * @param int|string $productId
     * @param string|null $paymentMethod
     * @return array{
     *     product_id: int,
     *     product_name: string,
     *     base_price: float,
     *     margin_type: string,
     *     margin_value: float,
     *     sell_price: float,
     *     fee: float,
     *     total: float,
     *     snapshot: array
     * }
     * @throws RuntimeException
     */
    public function calculate($productId, ?string $paymentMethod = null): array
    {
        $product = $this->productModel->find((int) $productId);

        if ($product === null) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }

        if (($product['status'] ?? 'active') !== 'active') {
            throw new RuntimeException('Produk saat ini sedang tidak aktif atau stok kosong.');
        }

        $basePrice = (float) $product['base_price'];
        $marginType = (string) ($product['margin_type'] ?? 'percentage');
        $marginValue = (float) ($product['margin_value'] ?? 0);

        // Recalculate sell price based on margin
        if ($marginType === 'percentage') {
            $marginAmount = round(($basePrice * $marginValue) / 100);
            $calculatedSellPrice = $basePrice + $marginAmount;
        } else {
            $calculatedSellPrice = $basePrice + $marginValue;
        }

        // Use the higher of calculated price or current sell_price if valid
        $sellPrice = max($calculatedSellPrice, (float) ($product['sell_price'] ?? 0));

        // Security Guard: Prevent negative margin (L8: produk margin negatif otomatis disembunyikan + alert)
        if ($sellPrice < $basePrice) {
            $this->productModel->update($product['id'], [
                'status'     => 'inactive',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            log_message('critical', sprintf(
                '[PricingService] ALERT: Negative margin detected on product [%s] (ID %s). Base: Rp %s, Sell: Rp %s. Product automatically hidden.',
                $product['name'],
                $product['id'],
                $basePrice,
                $sellPrice
            ));
            throw new RuntimeException('Terjadi anomali margin harga. Produk dinonaktifkan otomatis demi keamanan.');
        }

        // Payment method fee calculation (0 for standard methods, can be adjusted)
        $fee = $this->calculateFee($paymentMethod, $sellPrice);
        $total = $sellPrice + $fee;

        $snapshot = [
            'product_id'   => (int) $product['id'],
            'product_name' => (string) $product['name'],
            'base_price'   => $basePrice,
            'margin_type'  => $marginType,
            'margin_value' => $marginValue,
            'sell_price'   => $sellPrice,
            'fee'          => $fee,
            'total'        => $total,
            'calculated_at'=> date('Y-m-d H:i:s'),
        ];

        return [
            'product_id'   => (int) $product['id'],
            'product_name' => (string) $product['name'],
            'base_price'   => $basePrice,
            'margin_type'  => $marginType,
            'margin_value' => $marginValue,
            'sell_price'   => $sellPrice,
            'fee'          => $fee,
            'total'        => $total,
            'snapshot'     => $snapshot,
        ];
    }

    /**
     * Calculate payment method transaction fee matching CatalogService::getAvailablePaymentMethods().
     */
    protected function calculateFee(?string $paymentMethod, float $amount): float
    {
        if (empty($paymentMethod) || $amount <= 0) {
            return 0.0;
        }

        $code = strtolower(trim($paymentMethod));

        // Match frontend fee rates in CatalogService::getAvailablePaymentMethods()
        if ($code === 'qris') {
            return (float) round($amount * 0.007);
        }

        if (in_array($code, ['dana', 'gopay', 'ovo', 'shopeepay'], true)) {
            return (float) max(round($amount * 0.015), 1000);
        }

        if (in_array($code, ['bca_va', 'mandiri_va', 'bni_va', 'bri_va', 'permata_va'], true)) {
            return 2500.0;
        }

        return 0.0;
    }
}

