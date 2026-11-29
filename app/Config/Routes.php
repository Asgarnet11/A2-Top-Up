<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Landing & Home
$routes->get('/', 'Home::index');

// Games Catalog & Product Detail
$routes->get('game', 'Game::index');
$routes->get('game/(:segment)', 'Game::show/$1');

// Content & Support Pages
$routes->get('cara-order', 'Content::caraOrder');
$routes->get('faq', 'Content::faq');
$routes->get('syarat', 'Content::syarat');
$routes->get('privasi', 'Content::privasi');
$routes->get('kontak', 'Content::kontak');

// SEO & Sitemap
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('robots.txt', 'Sitemap::robots');

// Public Lookup APIs (Nickname & Promo Code)
$routes->post('api/check-nickname', 'Api\LookupController::checkNickname', ['filter' => 'ratelimit:30,60']);
$routes->post('api/promo/validate', 'Api\LookupController::validatePromo', ['filter' => 'ratelimit:30,60']);

// Order & Checkout
$routes->post('order', 'Order::create', ['filter' => 'ratelimit:10,60']);
$routes->get('order/check', 'Order::check');
$routes->post('order/check', 'Order::check');
$routes->get('order/(:segment)', 'Order::show/$1');
$routes->post('order/(:segment)', 'Order::show/$1');

// Local Sandbox Payment Simulator
$routes->get('fake-payment/(:segment)', 'PaymentSimulator::show/$1');
$routes->post('fake-payment/(:segment)/pay', 'PaymentSimulator::process/$1');
$routes->post('fake-payment/(:segment)/cancel', 'PaymentSimulator::cancel/$1');

// Payment & Provider Webhooks (CSRF exempt, rate limited)
$routes->get('webhook/midtrans', 'Webhook::info');
$routes->post('webhook/midtrans', 'Webhook::midtrans', ['filter' => 'ratelimit:60,60']);
$routes->get('webhook/digiflazz', 'Webhook::info');
$routes->post('webhook/digiflazz', 'Webhook::digiflazz', ['filter' => 'ratelimit:60,60']);

// Customer Protected Dashboard Routes (Shield Session Auth Filter)
$routes->group('dashboard', ['filter' => 'session'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('games', 'Dashboard::games');
    $routes->get('transaksi', 'Dashboard::transactions');
    $routes->get('transaksi/(:segment)', 'Dashboard::transactionDetail/$1');
    $routes->get('pembayaran', 'Dashboard::payments');
    $routes->get('notifikasi', 'Dashboard::notifications');
    $routes->get('favorit', 'Dashboard::favorites');
    $routes->post('favorit', 'Dashboard::addFavorite');
    $routes->post('favorit/delete/(:num)', 'Dashboard::deleteFavorite/$1');
});

// Admin Portal Routes (Configurable path via .env ADMIN_PATH)
/** @var \Config\A2Topup $a2Config */
$a2Config = config('A2Topup');
$adminPath = $a2Config->adminPath ?? 'admin-cp';

// Public Admin Auth & 2FA Routes
$routes->group($adminPath, static function ($routes) {
    $routes->get('login', 'Admin\AuthController::login');
    $routes->post('login', 'Admin\AuthController::login', ['filter' => 'ratelimit:5,60']);
    $routes->get('2fa', 'Admin\AuthController::twoFactor');
    $routes->post('2fa', 'Admin\AuthController::twoFactor', ['filter' => 'ratelimit:5,60']);
    $routes->get('logout', 'Admin\AuthController::logout');
});

// Protected Admin Operational Routes (Owner & Operator)
$routes->group($adminPath, ['filter' => 'admin_auth'], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');

    // Transactions / Orders
    $routes->get('transaksi', 'Admin\OrderController::index');
    $routes->get('transaksi/(:segment)', 'Admin\OrderController::show/$1');
    $routes->post('transaksi/(:segment)/recheck', 'Admin\OrderController::recheck/$1');
    $routes->post('transaksi/(:segment)/retry', 'Admin\OrderController::retry/$1');
    $routes->post('transaksi/(:segment)/refund', 'Admin\OrderController::refund/$1');

    // Two-Person Rule Approvals (L18)
    $routes->get('persetujuan', 'Admin\ApprovalController::index');
    $routes->post('persetujuan/(:num)/approve', 'Admin\ApprovalController::approve/$1');
    $routes->post('persetujuan/(:num)/reject', 'Admin\ApprovalController::reject/$1');

    // Catalog: Games & Denominations
    $routes->get('katalog/game', 'Admin\CatalogController::games');
    $routes->get('katalog/game/tambah', 'Admin\CatalogController::createGame');
    $routes->post('katalog/game/tambah', 'Admin\CatalogController::storeGame');
    $routes->get('katalog/game/(:num)/edit', 'Admin\CatalogController::editGame/$1');
    $routes->post('katalog/game/(:num)/edit', 'Admin\CatalogController::updateGame/$1');

    $routes->get('katalog/game/(:num)/nominal', 'Admin\CatalogController::products/$1');
    $routes->get('katalog/game/(:num)/nominal/tambah', 'Admin\CatalogController::createProduct/$1');
    $routes->post('katalog/game/(:num)/nominal/tambah', 'Admin\CatalogController::storeProduct/$1');
    $routes->get('katalog/nominal/(:num)/edit', 'Admin\CatalogController::editProduct/$1');
    $routes->post('katalog/nominal/(:num)/edit', 'Admin\CatalogController::updateProduct/$1');

    // Content: Banners & FAQs
    $routes->get('konten/banner', 'Admin\ContentController::banners');
    $routes->get('konten/banner/tambah', 'Admin\ContentController::createBanner');
    $routes->post('konten/banner/tambah', 'Admin\ContentController::storeBanner');
    $routes->get('konten/banner/(:num)/edit', 'Admin\ContentController::editBanner/$1');
    $routes->post('konten/banner/(:num)/edit', 'Admin\ContentController::updateBanner/$1');
    $routes->post('konten/banner/(:num)/delete', 'Admin\ContentController::deleteBanner/$1');

    $routes->get('konten/faq', 'Admin\ContentController::faqs');
    $routes->get('konten/faq/tambah', 'Admin\ContentController::createFaq');
    $routes->post('konten/faq/tambah', 'Admin\ContentController::storeFaq');
    $routes->get('konten/faq/(:num)/edit', 'Admin\ContentController::editFaq/$1');
    $routes->post('konten/faq/(:num)/edit', 'Admin\ContentController::updateFaq/$1');
    $routes->post('konten/faq/(:num)/delete', 'Admin\ContentController::deleteFaq/$1');

    // Content: Promotional Pop-up Modal (PRD 4.5)
    $routes->get('konten/popup', 'Admin\ContentController::popups');
    $routes->get('konten/popup/tambah', 'Admin\ContentController::createPopup');
    $routes->post('konten/popup/tambah', 'Admin\ContentController::storePopup');
    $routes->get('konten/popup/(:num)/edit', 'Admin\ContentController::editPopup/$1');
    $routes->post('konten/popup/(:num)/edit', 'Admin\ContentController::updatePopup/$1');
    $routes->post('konten/popup/(:num)/delete', 'Admin\ContentController::deletePopup/$1');
    $routes->post('konten/popup/(:num)/toggle', 'Admin\ContentController::togglePopup/$1');
});

// Owner-Only Protected Admin Routes
$routes->group($adminPath, ['filter' => 'admin_auth:owner'], static function ($routes) {
    // Reports
    $routes->get('laporan', 'Admin\ReportController::index');
    $routes->get('laporan/export-csv', 'Admin\ReportController::exportCsv');

    // System Settings & Emergency Controls
    $routes->get('pengaturan', 'Admin\SettingController::index');
    $routes->post('pengaturan', 'Admin\SettingController::update');

    // Audit Logs
    $routes->get('audit-log', 'Admin\AuditLogController::index');
});

// CodeIgniter Shield Authentication Routes
service('auth')->routes($routes);
