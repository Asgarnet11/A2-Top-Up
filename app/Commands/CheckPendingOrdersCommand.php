<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\OrderModel;
use App\Services\FulfillmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class CheckPendingOrdersCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'a2:check-pending';
    protected $description = 'Cek ulang status pesanan pemenuhan yang masih berstatus PROCESSING ke provider.';

    public function run(array $params)
    {
        CLI::write('Mencari pesanan berstatus PROCESSING...', 'yellow');

        $orderModel = new OrderModel();
        $fulfillmentService = new FulfillmentService();

        // Check orders in PROCESSING older than 2 minutes
        $cutoff = date('Y-m-d H:i:s', strtotime('-2 minutes'));

        $pendingOrders = $orderModel
            ->where('status', 'PROCESSING')
            ->where('updated_at <', $cutoff)
            ->findAll();

        $count = count($pendingOrders);
        CLI::write(sprintf('Ditemukan %d pesanan PROCESSING untuk dicek ulang.', $count), 'white');

        foreach ($pendingOrders as $order) {
            try {
                CLI::write(sprintf('  Memeriksa ref_id / invoice %s...', $order['invoice_no']), 'light_gray');
                $result = $fulfillmentService->recheckStatus((string) $order['invoice_no']);
                CLI::write(sprintf('    Hasil: %s - %s', $result['status'] ?? 'N/A', $result['message'] ?? ''), 'green');
            } catch (Throwable $e) {
                CLI::error(sprintf('    Gagal cek invoice %s: %s', $order['invoice_no'], $e->getMessage()));
            }
        }

        CLI::write('Pemeriksaan status pending selesai.', 'green');
    }
}

