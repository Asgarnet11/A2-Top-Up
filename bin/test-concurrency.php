<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/codeigniter4/framework/system/Test/bootstrap.php';

use App\Libraries\Payment\FakePaymentGateway;
use App\Libraries\Provider\FakeProvider;
use App\Models\OrderModel;
use App\Models\PromoModel;
use App\Models\ProviderTransactionModel;
use App\Services\OrderService;
use App\Services\PaymentService;

$db = \Config\Database::connect('tests');

echo "=== KONKURENSI MULTI-PROSES OS PADA MYSQL INNODB ===\n";
echo "Database: " . $db->getDatabase() . " (Engine: InnoDB)\n\n";

// -----------------------------------------------------------------------------
// 1. SKENARIO 2: WEBHOOK 20x PARALEL PROSES OS SUNGGUHAN
// -----------------------------------------------------------------------------
echo "[TEST 1] Memulai Skenario 2: 20 Proses OS Paralel untuk Webhook Identik...\n";

// Setup provider & order
$fakeProvider = new FakeProvider();
$fakeProvider->setBalance(15_000_000.00);
$fakeProvider->setSimulationMode('auto');

$orderService = new OrderService();
$paymentService = new PaymentService(gateway: new FakePaymentGateway());
$orderModel = new OrderModel();
$providerTxModel = new ProviderTransactionModel();

$game = (new \App\Models\GameModel())->first();
$product = (new \App\Models\ProductModel())->where('game_id', $game['id'])->first();

$order = $orderService->createOrder([
    'game_id'         => $game['id'],
    'product_id'      => $product['id'],
    'customer_no'     => '12345678',
    'zone_id'         => !empty($game['has_zone']) ? '1234' : null,
    'contact'         => '081234567890',
    'payment_method'  => 'qris',
    'idempotency_key' => 'IDEM-CONCUR-WH-' . bin2hex(random_bytes(6)),
]);

$paymentService->initiatePayment($order);
$invoiceNo = $order['invoice_no'];
$total = (string) $order['total'];

echo "Order dibuat: {$invoiceNo} (Total: Rp {$total}, Status: PENDING_PAYMENT)\n";

// Spawn 20 separate OS child processes
$processes = [];
$pipes = [];
$phpBin = PHP_BINARY;
$subScript = __DIR__ . '/run-single-webhook.php';

for ($i = 0; $i < 20; $i++) {
    $cmd = sprintf(
        '%s %s %s %s',
        escapeshellarg($phpBin),
        escapeshellarg($subScript),
        escapeshellarg($invoiceNo),
        escapeshellarg($total)
    );

    $proc = proc_open($cmd, [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes[$i]);

    if (is_resource($proc)) {
        $processes[$i] = $proc;
    }
}

// Collect outputs from all 20 OS processes
$webhookResponses = [];
foreach ($processes as $i => $proc) {
    $stdout = stream_get_contents($pipes[$i][1]);
    $stderr = stream_get_contents($pipes[$i][2]);
    fclose($pipes[$i][0]);
    fclose($pipes[$i][1]);
    fclose($pipes[$i][2]);
    $exitCode = proc_close($proc);
    $webhookResponses[] = trim($stdout);
}

$successCount = 0;
foreach ($webhookResponses as $resp) {
    if (str_contains($resp, 'HTTP_200')) {
        $successCount++;
    }
}

// Verify database outcome
$txCount = $providerTxModel->where('ref_id', $invoiceNo)->countAllResults();
$finalOrder = $orderModel->find($order['id']);

echo "Hasil 20 proses webhook paralel: {$successCount} proses selesai dengan HTTP 200.\n";
echo "Total transaksi provider di DB: {$txCount} (Harus tepat 1).\n";
echo "Status akhir pesanan di DB: {$finalOrder['status']} (Harus SUCCESS).\n";

if ($txCount === 1 && $finalOrder['status'] === 'SUCCESS') {
    echo "SKENARIO 2 LULUS: Tepat 1 pemenuhan terjadi di bawah 20 proses OS paralel.\n\n";
} else {
    echo "SKENARIO 2 GAGAL: Terjadi duplikasi atau anomali status!\n\n";
    exit(1);
}

// -----------------------------------------------------------------------------
// 2. SKENARIO 9: PROMO KUOTA 1 DENGAN 50 PROSES OS PARALEL
// -----------------------------------------------------------------------------
echo "[TEST 2] Memulai Skenario 9: 50 Proses OS Paralel untuk Promo Kuota 1...\n";

$promoModel = new PromoModel();
$promoCode = 'FLASHCONCUR_' . strtoupper(bin2hex(random_bytes(3)));

$promoId = (int) $promoModel->insert([
    'code'             => $promoCode,
    'title'            => 'Promo Kilat 1 Kuota Multi-Process',
    'discount_type'    => 'fixed',
    'discount_value'   => 5000.00,
    'min_order_amount' => 10000.00,
    'quota_total'      => 1,
    'quota_remaining'  => 1,
    'is_active'        => 1,
]);

echo "Promo dibuat: {$promoCode} (Kuota awal: 1)\n";

$promoProcesses = [];
$promoPipes = [];
$promoSubScript = __DIR__ . '/run-single-order-promo.php';

// Launch 50 parallel OS processes
for ($i = 1; $i <= 50; $i++) {
    $contact = sprintf('0819%08d', $i);
    $cmd = sprintf(
        '%s %s %s %s %d %d',
        escapeshellarg($phpBin),
        escapeshellarg($promoSubScript),
        escapeshellarg($promoCode),
        escapeshellarg($contact),
        $game['id'],
        $product['id']
    );

    $proc = proc_open($cmd, [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $promoPipes[$i]);

    if (is_resource($proc)) {
        $promoProcesses[$i] = $proc;
    }
}

$promoSuccess = 0;
$promoRejected = 0;

foreach ($promoProcesses as $i => $proc) {
    $stdout = stream_get_contents($promoPipes[$i][1]);
    $stderr = stream_get_contents($promoPipes[$i][2]);
    fclose($promoPipes[$i][0]);
    fclose($promoPipes[$i][1]);
    fclose($promoPipes[$i][2]);
    proc_close($proc);

    if (str_contains($stdout, 'SUCCESS_CLAIMED')) {
        $promoSuccess++;
    } elseif (str_contains($stdout, 'QUOTA_EXHAUSTED') || str_contains($stdout, 'ALREADY_USED') || str_contains($stderr, 'habis')) {
        $promoRejected++;
    }
}

$finalPromo = $promoModel->find($promoId);
$remainingQuota = (int) $finalPromo['quota_remaining'];

echo "Hasil 50 proses OS paralel merebut promo:\n";
echo "  - Berhasil klaim: {$promoSuccess} proses (Harus tepat 1).\n";
echo "  - Ditolak (kuota habis): {$promoRejected} proses (Harus 49).\n";
echo "  - Sisa kuota di database: {$remainingQuota} (Harus 0).\n";

if ($promoSuccess === 1 && $promoRejected === 49 && $remainingQuota === 0) {
    echo "SKENARIO 9 LULUS: Pengurangan kuota atomik MySQL InnoDB terbukti tahan konkurensi multi-proses OS!\n";
    echo "========================================================\n";
    exit(0);
} else {
    echo "SKENARIO 9 GAGAL: Terjadi overselling promo!\n";
    exit(1);
}

