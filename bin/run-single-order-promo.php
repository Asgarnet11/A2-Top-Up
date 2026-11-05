<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/codeigniter4/framework/system/Test/bootstrap.php';

use App\Services\OrderService;

$promoCode = $argv[1] ?? '';
$contact   = $argv[2] ?? '';
$gameId    = (int) ($argv[3] ?? 1);
$productId = (int) ($argv[4] ?? 1);

if ($promoCode === '' || $contact === '') {
    echo "ERROR_INVALID_ARGS\n";
    exit(1);
}

$orderService = new OrderService();

try {
    $order = $orderService->createOrder([
        'game_id'         => $gameId,
        'product_id'      => $productId,
        'customer_no'     => '12345678',
        'zone_id'         => '1234',
        'contact'         => $contact,
        'payment_method'  => 'qris',
        'promo_code'      => $promoCode,
        'idempotency_key' => 'IDEM-PROC-' . bin2hex(random_bytes(6)),
    ]);

    echo "SUCCESS_CLAIMED: " . $order['invoice_no'] . "\n";
    exit(0);
} catch (\Throwable $e) {
    $msg = $e->getMessage();
    if (str_contains($msg, 'habis') || str_contains($msg, 'tidak valid')) {
        echo "QUOTA_EXHAUSTED: " . $msg . "\n";
    } elseif (str_contains($msg, 'sudah pernah')) {
        echo "ALREADY_USED: " . $msg . "\n";
    } else {
        echo "ERROR: " . $msg . "\n";
    }
    exit(0);
}

