<?php

declare(strict_types=1);

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        $games = $db->table('games')
            ->where('status', 'active')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        return view('home', [
            'title' => 'Top Up Game & Voucher Digital Otomatis 24 Jam',
            'games' => $games,
        ]);
    }
}
