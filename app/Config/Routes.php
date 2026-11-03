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

// CodeIgniter Shield Authentication Routes
service('auth')->routes($routes);
