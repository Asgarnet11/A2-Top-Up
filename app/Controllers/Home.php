<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\CatalogService;

class Home extends BaseController
{
    protected CatalogService $catalogService;

    public function __construct()
    {
        $this->catalogService = new CatalogService();
    }

    public function index(): string
    {
        $data = $this->catalogService->getLandingData();
        $data['title'] = 'Top Up Game & Voucher Digital Cepat, Aman, dan Otomatis';

        return view('landing/index', $data);
    }
}
