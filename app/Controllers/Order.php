<?php

declare(strict_types=1);

namespace App\Controllers;

class Order extends BaseController
{
    /**
     * Order status lookup page (/order/check)
     */
    public function check(): string
    {
        return view('order/check', [
            'title' => 'Lacak Status Pesanan',
        ]);
    }
}
