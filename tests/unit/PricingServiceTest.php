<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\ProductModel;
use App\Services\PricingService;
use CodeIgniter\Test\CIUnitTestCase;
use RuntimeException;

/**
 * @internal
 */
final class PricingServiceTest extends CIUnitTestCase
{
    public function testCalculateServerSidePriceWithPercentageMargin(): void
    {
        $productModel = $this->createMock(ProductModel::class);
        $productModel->method('find')->willReturn([
            'id'           => 10,
            'name'         => '100 Diamonds',
            'base_price'   => '20000.00',
            'margin_type'  => 'percentage',
            'margin_value' => '10.00', // 10% of 20000 = 2000 => sell_price 22000
            'sell_price'   => '22000.00',
            'status'       => 'active',
        ]);

        $service = new PricingService($productModel);
        $result = $service->calculate(10);

        $this->assertSame(20000.0, $result['base_price']);
        $this->assertSame(22000.0, $result['sell_price']);
        $this->assertSame(22000.0, $result['total']);
        $this->assertArrayHasKey('snapshot', $result);
        $this->assertSame(22000.0, $result['snapshot']['sell_price']);
    }

    public function testCalculateServerSidePriceWithFixedMargin(): void
    {
        $productModel = $this->createMock(ProductModel::class);
        $productModel->method('find')->willReturn([
            'id'           => 11,
            'name'         => '300 UC',
            'base_price'   => '50000.00',
            'margin_type'  => 'fixed',
            'margin_value' => '3500.00', // fixed 3500 => sell_price 53500
            'sell_price'   => '53500.00',
            'status'       => 'active',
        ]);

        $service = new PricingService($productModel);
        $result = $service->calculate(11);

        $this->assertSame(50000.0, $result['base_price']);
        $this->assertSame(53500.0, $result['sell_price']);
        $this->assertSame(53500.0, $result['total']);
    }

    public function testNegativeMarginThrowsSecurityException(): void
    {
        $productModel = $this->createMock(ProductModel::class);
        $productModel->method('find')->willReturn([
            'id'           => 12,
            'name'         => 'Anomalous Item',
            'base_price'   => '100000.00',
            'margin_type'  => 'fixed',
            'margin_value' => '-5000.00',
            'sell_price'   => '90000.00', // Lower than base price!
            'status'       => 'active',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Terjadi anomali margin harga');

        $service = new PricingService($productModel);
        $service->calculate(12);
    }

    public function testInactiveProductThrowsException(): void
    {
        $productModel = $this->createMock(ProductModel::class);
        $productModel->method('find')->willReturn([
            'id'           => 13,
            'name'         => 'Out of Stock Product',
            'base_price'   => '25000.00',
            'margin_type'  => 'percentage',
            'margin_value' => '5.00',
            'sell_price'   => '26250.00',
            'status'       => 'inactive',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Produk saat ini sedang tidak aktif');

        $service = new PricingService($productModel);
        $service->calculate(13);
    }
}

