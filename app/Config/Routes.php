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

// Order Status Tracking
$routes->get('order/check', 'Order::check');

// CodeIgniter Shield Authentication Routes
service('auth')->routes($routes);
