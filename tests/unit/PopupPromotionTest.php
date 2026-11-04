<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\PopupModel;
use App\Services\ImageService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class PopupPromotionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    protected PopupModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new PopupModel();

        // Ensure baseline active popup exists in test DB
        $db = \Config\Database::connect();
        $count = $db->table('popups')->where('title', 'Baseline Test Promo')->countAllResults();
        if ($count === 0) {
            $db->table('popups')->insert([
                'title'         => 'Baseline Test Promo',
                'image_desktop' => '/assets/img/banners/banner-1.webp',
                'image_mobile'  => '/assets/img/banners/banner-1.webp',
                'alt_text'      => 'Baseline Banner Promo',
                'target_url'    => '/game/mobile-legends',
                'button_text'   => 'Klaim Sekarang',
                'start_at'      => date('Y-m-d H:i:s', strtotime('-1 day')),
                'end_at'        => date('Y-m-d H:i:s', strtotime('+30 days')),
                'is_active'     => 1,
                'priority'      => 10,
                'show_on'       => json_encode(['/', '/game']),
                'frequency'     => 'once_per_session',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function testActivePopupReturnedForAllowedRoute(): void
    {
        $popup = $this->model->getActivePopupForRoute('/');
        $this->assertNotNull($popup);
        $this->assertArrayHasKey('title', $popup);
        $this->assertArrayHasKey('priority', $popup);

        $gamePopup = $this->model->getActivePopupForRoute('/game');
        $this->assertNotNull($gamePopup);
    }

    public function testPopupBlockedOnDisallowedRoutes(): void
    {
        $this->assertNull($this->model->getActivePopupForRoute('/checkout'));
        $this->assertNull($this->model->getActivePopupForRoute('/checkout/123'));
        $this->assertNull($this->model->getActivePopupForRoute('/order'));
        $this->assertNull($this->model->getActivePopupForRoute('/order/check'));
        $this->assertNull($this->model->getActivePopupForRoute('/dashboard'));
        $this->assertNull($this->model->getActivePopupForRoute('/dashboard/transaksi'));
        $this->assertNull($this->model->getActivePopupForRoute('/admin-cp'));
        $this->assertNull($this->model->getActivePopupForRoute('/login'));
    }

    public function testPriorityOrderingSelectsHighestPriorityPopup(): void
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->table('popups')->insert([
            'title'         => 'High Priority Promo Test',
            'image_desktop' => '/assets/img/banners/banner-2.webp',
            'image_mobile'  => '/assets/img/banners/banner-2.webp',
            'alt_text'      => 'High Priority Banner',
            'target_url'    => '/game/free-fire',
            'button_text'   => 'Klaim Sekarang',
            'start_at'      => date('Y-m-d H:i:s', strtotime('-1 day')),
            'end_at'        => date('Y-m-d H:i:s', strtotime('+30 days')),
            'is_active'     => 1,
            'priority'      => 999,
            'show_on'       => json_encode(['/']),
            'frequency'     => 'once_per_day',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $active = $this->model->getActivePopupForRoute('/');
        $this->assertNotNull($active);
        $this->assertSame('High Priority Promo Test', $active['title']);
        $this->assertSame(999, (int) $active['priority']);

        // Clean up
        $db->table('popups')->where('priority', 999)->delete();
    }

    public function testInactiveOrExpiredPopupIgnored(): void
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // Insert inactive high priority
        $db->table('popups')->insert([
            'title'         => 'Inactive Promo Test',
            'image_desktop' => '/assets/img/banners/banner-3.webp',
            'image_mobile'  => null,
            'alt_text'      => 'Inactive Banner',
            'target_url'    => '/promo',
            'start_at'      => date('Y-m-d H:i:s', strtotime('-5 days')),
            'end_at'        => date('Y-m-d H:i:s', strtotime('+5 days')),
            'is_active'     => 0,
            'priority'      => 888,
            'show_on'       => json_encode(['/']),
            'frequency'     => 'once_per_session',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        // Insert expired high priority
        $db->table('popups')->insert([
            'title'         => 'Expired Promo Test',
            'image_desktop' => '/assets/img/banners/banner-4.webp',
            'image_mobile'  => null,
            'alt_text'      => 'Expired Banner',
            'target_url'    => '/promo',
            'start_at'      => date('Y-m-d H:i:s', strtotime('-10 days')),
            'end_at'        => date('Y-m-d H:i:s', strtotime('-1 day')),
            'is_active'     => 1,
            'priority'      => 777,
            'show_on'       => json_encode(['/']),
            'frequency'     => 'once_per_session',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $active = $this->model->getActivePopupForRoute('/');
        $this->assertNotNull($active);
        $this->assertNotSame('Inactive Promo Test', $active['title']);
        $this->assertNotSame('Expired Promo Test', $active['title']);

        // Clean up
        $db->table('popups')->whereIn('priority', [777, 888])->delete();
    }

    public function testImageServiceValidationRejectsFakeMime(): void
    {
        $imageService = new ImageService();

        // Create temporary test file with fake content
        $tmpFake = tempnam(sys_get_temp_dir(), 'test_fake_');
        file_put_contents($tmpFake, 'This is plain text disguised as an image.');

        // Fake CodeIgniter UploadedFile
        $mockFile = $this->createMock(\CodeIgniter\HTTP\Files\UploadedFile::class);
        $mockFile->method('isValid')->willReturn(true);
        $mockFile->method('getTempName')->willReturn($tmpFake);
        $mockFile->method('getSize')->willReturn(1024);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Format berkas tidak valid');

        try {
            $imageService->processUploadToWebp($mockFile, 'popups');
        } finally {
            if (file_exists($tmpFake)) {
                unlink($tmpFake);
            }
        }
    }
}
