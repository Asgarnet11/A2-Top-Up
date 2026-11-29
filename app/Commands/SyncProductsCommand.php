<?php

declare(strict_types=1);

namespace App\Commands;

use App\Libraries\Provider\ProviderFactory;
use App\Models\ProductModel;
use App\Models\ProductPriceHistoryModel;
use App\Services\CatalogService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class SyncProductsCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'a2:sync-products';
    protected $description = 'Sinkronisasi harga dasar dan status produk dari katalog Digiflazz.';

    public function run(array $params)
    {
        CLI::write('Memulai sinkronisasi produk dari provider...', 'yellow');

        try {
            $provider = ProviderFactory::create();
            $res = $provider->getPriceList();

            if (!$res['success']) {
                CLI::error('Gagal mengambil daftar harga: ' . ($res['message'] ?? 'Provider error'));
                return;
            }

            $providerProducts = $res['products'] ?? [];
            CLI::write(sprintf('Ditemukan %d produk di katalog provider.', count($providerProducts)), 'green');

            $productModel = new ProductModel();
            $historyModel = new ProductPriceHistoryModel();
            $updatedCount = 0;
            $hiddenCount = 0;

            // Map provider products by SKU
            $providerBySku = [];
            foreach ($providerProducts as $p) {
                $sku = (string) ($p['buyer_sku_code'] ?? '');
                if ($sku !== '') {
                    $providerBySku[$sku] = $p;
                }
            }

            $localProducts = $productModel->findAll();

            foreach ($localProducts as $product) {
                $sku = (string) ($product['provider_sku'] ?? '');
                if ($sku === '' || !isset($providerBySku[$sku])) {
                    continue;
                }

                $providerItem = $providerBySku[$sku];
                $newBasePrice = (float) ($providerItem['price'] ?? 0);
                $oldBasePrice = (float) $product['base_price'];
                $oldSellPrice = (float) $product['sell_price'];

                // Calculate new sell price
                $marginType = (string) ($product['margin_type'] ?? 'percentage');
                $marginValue = (float) ($product['margin_value'] ?? 0);

                if ($marginType === 'percentage') {
                    $newSellPrice = $newBasePrice + round(($newBasePrice * $marginValue) / 100);
                } else {
                    $newSellPrice = $newBasePrice + $marginValue;
                }

                $status = (string) ($product['status'] ?? 'active');

                // Guard: Auto-hide product if margin is negative or provider item disabled
                $buyerStatus = (bool) ($providerItem['buyer_product_status'] ?? true);
                $sellerStatus = (bool) ($providerItem['seller_product_status'] ?? true);

                if ($newSellPrice < $newBasePrice || !$buyerStatus || !$sellerStatus) {
                    $status = 'inactive';
                    $hiddenCount++;
                    CLI::write(sprintf('  [GUARD] Produk SKU %s dinonaktifkan (margin negatif atau stok provider nonaktif).', $sku), 'red');
                }

                // If base price, sell price, or status changed, update
                if (abs($newBasePrice - $oldBasePrice) > 0.01 || abs($newSellPrice - $oldSellPrice) > 0.01 || $status !== (string) $product['status']) {
                    $productModel->update($product['id'], [
                        'base_price' => $newBasePrice,
                        'sell_price' => $newSellPrice,
                        'status'     => $status,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                    $historyModel->insert([
                        'product_id'     => (int) $product['id'],
                        'old_base_price' => $oldBasePrice,
                        'new_base_price' => $newBasePrice,
                        'old_sell_price' => $oldSellPrice,
                        'new_sell_price' => $newSellPrice,
                        'change_reason'  => 'Otomatis sinkron provider Digiflazz',
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);

                    $updatedCount++;
                }
            }

            // Invalidate redis catalog cache
            $catalogService = new CatalogService();
            $catalogService->purgeCache();

            CLI::write(sprintf('Sinkronisasi selesai! Diperbarui: %d, Disembunyikan karena guard: %d.', $updatedCount, $hiddenCount), 'green');
        } catch (Throwable $e) {
            CLI::error('Terjadi kesalahan sinkronisasi: ' . $e->getMessage());
        }
    }
}
