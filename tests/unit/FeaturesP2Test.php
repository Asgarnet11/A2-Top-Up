<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\PromoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class FeaturesP2Test extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testSitemapXmlOutput(): void
    {
        $result = $this->get('sitemap.xml');
        $result->assertStatus(200);
        $result->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        
        $body = $result->response()->getBody();
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $body);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $body);
        $this->assertStringContainsString('/game', $body);
        $this->assertStringContainsString('/cara-order', $body);
    }

    public function testCheckNicknameApi(): void
    {
        $gameModel = new GameModel();
        $game = $gameModel->where('status', 'active')->first();
        $this->assertNotNull($game);

        $params = [
            'game_id'     => $game['id'],
            'customer_no' => '12345678',
            'zone_id'     => !empty($game['has_zone']) ? '1234' : '',
        ];

        $result = $this->post('api/check-nickname', $params);
        $result->assertStatus(200);

        $data = json_decode($result->response()->getBody(), true);
        $this->assertTrue($data['success']);
        $this->assertNotEmpty($data['nickname']);
    }

    public function testValidatePromoApi(): void
    {
        $promoModel = new PromoModel();
        $code = 'TEST_P2_' . bin2hex(random_bytes(3));
        $promoId = (int) $promoModel->insert([
            'code'             => $code,
            'title'            => 'Diskon P2 Test',
            'discount_type'    => 'fixed',
            'discount_value'   => 5000.00,
            'min_order_amount' => 10000.00,
            'quota_total'      => 10,
            'quota_remaining'  => 10,
            'is_active'        => 1,
        ]);

        $productModel = new ProductModel();
        $product = $productModel->where('sell_price >=', 15000)->first();
        $this->assertNotNull($product);

        $params = [
            'code'       => $code,
            'product_id' => $product['id'],
            'contact'    => '081234567890',
        ];

        $result = $this->post('api/promo/validate', $params);
        $result->assertStatus(200);

        $data = json_decode($result->response()->getBody(), true);
        $this->assertTrue($data['success']);
        $this->assertSame(5000.0, (float) $data['discount_amount']);
        $this->assertSame('Rp 5.000', $data['discount_formatted']);
    }

    public function testGuestOrderLinkingToAccount(): void
    {
        $orderModel = new OrderModel();
        $testEmail = 'user_' . bin2hex(random_bytes(4)) . '@example.com';

        // Insert guest order (user_id = null)
        $invoice = 'INV' . date('Ymd') . strtoupper(bin2hex(random_bytes(4)));
        $orderModel->insert([
            'invoice_no'      => $invoice,
            'user_id'         => null,
            'contact'         => $testEmail,
            'contact_type'    => 'email',
            'game_id'         => 1,
            'product_id'      => 1,
            'customer_no'     => '123456',
            'game_name'       => 'Mobile Legends',
            'product_name'    => 'Diamonds',
            'base_price'      => 10000,
            'sell_price'      => 15000,
            'fee'             => 0,
            'total'           => 15000,
            'status'          => 'SUCCESS',
            'idempotency_key' => 'IDEM-TEST-' . bin2hex(random_bytes(4)),
            'access_token'    => bin2hex(random_bytes(16)),
        ]);

        $targetUserId = 999;
        $linked = $orderModel->linkGuestOrders($targetUserId, $testEmail);
        $this->assertGreaterThanOrEqual(1, $linked);

        $order = $orderModel->findByInvoice($invoice);
        $this->assertSame($targetUserId, (int) $order['user_id']);
    }
}

