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

// Order & Checkout
$routes->post('order', 'Order::create');
$routes->get('order/check', 'Order::check');
$routes->post('order/check', 'Order::check');
$routes->get('order/(:segment)', 'Order::show/$1');
$routes->post('order/(:segment)', 'Order::show/$1');

// Payment & Provider Webhooks (CSRF exempt)
$routes->post('webhook/midtrans', 'Webhook::midtrans');
$routes->post('webhook/digiflazz', 'Webhook::digiflazz');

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

// CodeIgniter Shield Authentication Routes
service('auth')->routes($routes);
