<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controllers\Admin\DashboardController;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class AdminDashboardControllerTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    public function testDashboardRendersCleanOperationalCommandCenter(): void
    {
        $userModel = new UserModel();
        $admin = $userModel->findByCredentials(['email' => 'admin@a2topup.com'])
            ?? $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        if (! $admin) {
            $admin = new User([
                'username' => 'admin_test',
                'email'    => 'admin_test@a2topup.com',
                'password' => 'SecurePass1234!',
                'active'   => 1,
            ]);
            $userModel->save($admin);
            $admin = $userModel->findById($userModel->getInsertID());
            $admin->addGroup('admin');
        }

        auth()->login($admin);

        $controller = new DashboardController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $output = (string) $controller->index();

        // 1. Must NOT contain the old AI slop strings
        $this->assertStringNotContainsString('ONLINE SOON', $output);
        $this->assertStringNotContainsString('BUILD YOUR EMPIRE', $output);
        $this->assertStringNotContainsString('hero-character', $output);
        $this->assertStringNotContainsString('vr-card', $output);
        $this->assertStringNotContainsString('pubg-card', $output);

        // 2. Must contain professional operational elements
        $this->assertStringContainsString('Ringkasan Operasional', $output);
        $this->assertStringContainsString('Omzet Hari Ini', $output);
        $this->assertStringContainsString('Laba Kotor', $output);
        $this->assertStringContainsString('Antrean', $output);
        $this->assertStringContainsString('Performa Game Teratas', $output);
        $this->assertStringContainsString('Tren Transaksi 14 Hari Terakhir', $output);
        $this->assertStringContainsString('Konektivitas &amp; Integrasi', $output);
        $this->assertStringContainsString('Transaksi Terbaru', $output);
    }
}

