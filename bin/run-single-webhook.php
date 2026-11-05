<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/codeigniter4/framework/system/Test/bootstrap.php';

use App\Libraries\Payment\FakePaymentGateway;
use App\Services\PaymentService;

$invoiceNo = $argv[1] ?? '';
$total     = $argv[2] ?? '0';

if ($invoiceNo === '') {
    echo "ERROR_EMPTY_INVOICE\n";
    exit(1);
}

$paymentService = new PaymentService(gateway: new FakePaymentGateway());
$payload = [
    'order_id'           => $invoiceNo,
    'status_code'        => '200',
    'gross_amount'       => $total,
    'transaction_status' => 'settlement',
    'signature_key'      => 'valid-signature',
];

$res = $paymentService->handleWebhook($payload);
if (($res['status'] ?? 0) === 200) {
    echo "HTTP_200: " . ($res['body']['message'] ?? '') . "\n";
    exit(0);
}

echo "HTTP_FAILED: " . ($res['status'] ?? 500) . "\n";
exit(1);

