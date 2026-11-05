<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Filters\MaintenanceFilter;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use Config\App;

/**
 * @internal
 */
final class LoadingAndErrorSystemTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();
        setting('A2Topup.maintenanceMode', false);
    }

    public function testMaintenanceFilterWhenDisabledReturnsNull(): void
    {
        setting('A2Topup.maintenanceMode', false);

        $filter = new MaintenanceFilter();
        $uri = new URI('http://a2-topup.test/');
        $request = new IncomingRequest(new App(), $uri, null, new UserAgent());

        $response = $filter->before($request);
        $this->assertNull($response);
    }

    public function testMaintenanceFilterWhenActiveInterceptsPublicTraffic(): void
    {
        setting('A2Topup.maintenanceMode', true);

        $filter = new MaintenanceFilter();
        $uri = new URI('http://a2-topup.test/game');
        $request = new IncomingRequest(new App(), $uri, null, new UserAgent());

        $response = $filter->before($request);
        $this->assertNotNull($response);
        $this->assertSame(503, $response->getStatusCode());
        $this->assertSame('300', $response->getHeaderLine('Retry-After'));
        $this->assertStringContainsString('Pemeliharaan', $response->getBody());
    }

    public function testMaintenanceFilterAllowsAdminAndWebhookWhitelistedPaths(): void
    {
        setting('A2Topup.maintenanceMode', true);

        $filter = new MaintenanceFilter();

        // 1. Admin login
        $adminUri = new URI('http://a2-topup.test/admin-cp/login');
        $adminRequest = new IncomingRequest(new App(), $adminUri, null, new UserAgent());
        $this->assertNull($filter->before($adminRequest));

        // 2. Webhook
        $webhookUri = new URI('http://a2-topup.test/webhook/midtrans');
        $webhookRequest = new IncomingRequest(new App(), $webhookUri, null, new UserAgent());
        $this->assertNull($filter->before($webhookRequest));
    }

    public function testSpinnerComponentVariantsAndSizes(): void
    {
        // Eclipse SM
        $htmlEclipseSm = view('components/spinner', ['variant' => 'eclipse', 'size' => 'sm']);
        $this->assertStringContainsString('animate-spin-eclipse', $htmlEclipseSm);
        $this->assertStringContainsString('w-4 h-4', $htmlEclipseSm);
        $this->assertStringContainsString('role="status"', $htmlEclipseSm);
        $this->assertStringContainsString('Memuat...', $htmlEclipseSm);

        // Dots LG
        $htmlDotsLg = view('components/spinner', ['variant' => 'dots', 'size' => 'lg']);
        $this->assertStringContainsString('animate-spin-dots', $htmlDotsLg);
        $this->assertStringContainsString('w-12 h-12', $htmlDotsLg);
        $this->assertStringContainsString('fill="currentColor"', $htmlDotsLg);
    }

    public function testButtonLoadingComponentStructure(): void
    {
        $html = view('components/button_loading', [
            'text'        => 'Kirim Pesanan',
            'loadingText' => 'Memproses...',
            'type'        => 'submit',
        ]);

        $this->assertStringContainsString('btnLoading', $html);
        $this->assertStringContainsString('spinnerVisible', $html);
        $this->assertStringContainsString('300', $html); // 300ms delay
        $this->assertStringContainsString('Memproses...', $html);
        $this->assertStringContainsString('Kirim Pesanan', $html);
        $this->assertStringContainsString(':aria-busy="btnLoading"', $html);
    }

    public function testLoadingOverlayComponentStructure(): void
    {
        $html = view('components/loading_overlay', [
            'binding' => 'isSubmitting',
            'title'   => 'Menyiapkan Pembayaran...',
        ]);

        $this->assertStringContainsString('role="dialog"', $html);
        $this->assertStringContainsString('aria-modal="true"', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringContainsString('300', $html); // 300ms delay
        $this->assertStringContainsString('@keydown.tab.prevent', $html); // Focus lock
        $this->assertStringContainsString('Menyiapkan Pembayaran...', $html);
        $this->assertStringContainsString('animate-spin-dots', $html);
    }

    public function testSkeletonComponentVariants(): void
    {
        foreach (['game_card', 'denomination', 'table_row', 'promo_card'] as $var) {
            $html = view('components/skeleton', ['variant' => $var, 'count' => 2]);
            $this->assertStringContainsString('skeleton-shimmer', $html);
            $this->assertStringContainsString('aria-hidden="true"', $html);
        }
    }

    public function testEmptyStateComponentTypes(): void
    {
        // Transaction empty state
        $htmlTx = view('components/empty_state', ['type' => 'transaction'], ['saveData' => false]);
        $this->assertStringContainsString('Belum Ada Transaksi', $htmlTx);
        $this->assertStringContainsString('Mulai Top Up Sekarang', $htmlTx);

        // Search empty state
        $htmlSearch = view('components/empty_state', [
            'type'        => 'search',
            'title'       => 'Game Tidak Ditemukan',
            'description' => 'Coba gunakan kata kunci lain.',
        ], ['saveData' => false]);
        $this->assertStringContainsString('Game Tidak Ditemukan', $htmlSearch);
        $this->assertStringContainsString('Reset Pencarian', $htmlSearch);

        // Notification empty state
        $htmlNotif = view('components/empty_state', ['type' => 'notification'], ['saveData' => false]);
        $this->assertStringContainsString('Belum Ada Notifikasi', $htmlNotif);
    }

    public function testErrorPagesRenderCorrectly(): void
    {
        $html404 = view('errors/error_404');
        $this->assertStringContainsString('Halaman Tidak Ditemukan', $html404);
        $this->assertStringContainsString('Kembali ke Beranda', $html404);
        $this->assertStringContainsString('Cari nama game', $html404);

        $html500 = view('errors/error_500');
        $this->assertStringContainsString('Terjadi Kendala Sistem', $html500);
        $this->assertStringContainsString('Coba Muat Ulang', $html500);
        $this->assertStringContainsString('Hubungi Customer Service', $html500);

        $html503 = view('errors/maintenance');
        $this->assertStringContainsString('Sistem Sedang Ditingkatkan', $html503);
        $this->assertStringContainsString('HTTP 503', $html503);
        $this->assertStringContainsString('Muat Ulang Halaman', $html503);
    }
}
