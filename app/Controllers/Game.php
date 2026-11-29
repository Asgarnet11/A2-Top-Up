<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\CatalogService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Game extends BaseController
{
    protected CatalogService $catalogService;

    public function __construct()
    {
        $this->catalogService = new CatalogService();
    }

    /**
     * Catalog game list page (/game) with search and category filters.
     */
    public function index(): string
    {
        $category = $this->request->getGet('category');
        $search   = $this->request->getGet('q');

        $games = $this->catalogService->getCatalog(
            $category !== null ? (string) $category : null,
            $search !== null ? (string) $search : null
        );

        $categories = [
            ['id' => 'all', 'name' => 'Semua Game'],
            ['id' => 'game', 'name' => 'Mobile Games'],
            ['id' => 'pc', 'name' => 'PC & Steam'],
            ['id' => 'console', 'name' => 'Konsol'],
            ['id' => 'voucher', 'name' => 'Voucher'],
        ];

        return view('game/index', [
            'title'            => 'Katalog Game & Voucher Digital',
            'metaDescription'  => 'Jelajahi katalog lengkap game mobile, PC, konsol, dan voucher digital termurah dengan proses otomatis 24 jam di A2 Topup Game.',
            'games'            => $games,
            'selectedCategory' => $category ?? 'all',
            'search'           => $search ?? '',
            'categories'       => $categories,
        ]);
    }

    /**
     * Product detail and 5-step top-up order form (/game/{slug}).
     */
    public function show(string $slug): string
    {
        $detail = $this->catalogService->getGameDetail($slug);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound("Game dengan slug '{$slug}' tidak ditemukan.");
        }

        $game = $detail['game'];
        $gameImage = $game['image'] ?? $game['icon'] ?? base_url('assets/img/icon.svg');
        if (!str_starts_with($gameImage, 'http')) {
            $gameImage = base_url(ltrim($gameImage, '/'));
        }

        return view('game/show', [
            'title'           => 'Top Up ' . $game['name'],
            'metaDescription' => 'Top up ' . $game['name'] . ' murah, cepat, dan terpercaya. Proses otomatis 10-60 detik dengan metode pembayaran QRIS, Virtual Account, dan E-Wallet.',
            'metaImage'       => $gameImage,
            'game'            => $game,
            'products'        => $detail['products'],
            'paymentMethods'  => $detail['payment_methods'],
        ]);
    }
}

