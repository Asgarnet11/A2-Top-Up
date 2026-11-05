<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\OrderModel;
use App\Models\OutboxJobModel;
use App\Models\ProviderTransactionModel;
use App\Services\FulfillmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class SweepOrdersCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'orders:sweep';
    protected $description = 'Menyapu pesanan PAID yang belum terpenuhi atau job outbox yang macet.';

    public function run(array $params)
    {
        CLI::write('=== MEMULAI SWEEPER PESANAN & OUTBOX JOBS ===', 'yellow');

        $orderModel = new OrderModel();
        $outboxModel = new OutboxJobModel();
        $providerTxModel = new ProviderTransactionModel();
        $fulfillmentService = new FulfillmentService();

        $recoveredCount = 0;
        $fiveMinutesAgo = date('Y-m-d H:i:s', time() - 300);

        // 1. Process pending outbox jobs
        $pendingJobs = $outboxModel->findPendingJobs(50);
        CLI::write(sprintf('Ditemukan %d job outbox tertunda.', count($pendingJobs)), 'cyan');

        foreach ($pendingJobs as $job) {
            $orderId = (int) $job['order_id'];
            $order = $orderModel->find($orderId);

            if ($order === null) {
                $outboxModel->markFailed((int) $job['id'], 'Order not found');
                continue;
            }

            if ($order['status'] === 'SUCCESS') {
                $outboxModel->markCompleted((int) $job['id']);
                continue;
            }

            if (! in_array($order['status'], ['PAID', 'PROCESSING'], true)) {
                $outboxModel->markFailed((int) $job['id'], 'Order status not eligible: ' . $order['status']);
                continue;
            }

            $outboxModel->markProcessing((int) $job['id']);

            try {
                $result = $fulfillmentService->fulfill($orderId);
                if (($result['status'] ?? '') === 'Sukses' || $result['success']) {
                    $outboxModel->markCompleted((int) $job['id']);
                    $recoveredCount++;
                    CLI::write(sprintf('  [RECOVERED] Outbox job #%d untuk invoice %s berhasil diproses.', $job['id'], $order['invoice_no']), 'green');
                } else {
                    $outboxModel->update($job['id'], ['status' => 'pending']);
                }
            } catch (Throwable $e) {
                $outboxModel->markFailed((int) $job['id'], $e->getMessage());
                CLI::error(sprintf('  [ERROR] Outbox job #%d gagal: %s', $job['id'], $e->getMessage()));
            }
        }

        // 2. Find stuck PAID orders older than 5 minutes without provider transaction
        $stuckOrders = $orderModel->where('status', 'PAID')
            ->where('created_at <=', $fiveMinutesAgo)
            ->findAll(50);

        CLI::write(sprintf('Ditemukan %d pesanan PAID tertunda > 5 menit.', count($stuckOrders)), 'cyan');

        foreach ($stuckOrders as $order) {
            $orderId = (int) $order['id'];
            $existingTx = $providerTxModel->findByRefId((string) $order['invoice_no']);

            if ($existingTx !== null && $existingTx['status'] === 'Sukses') {
                $fulfillmentService->fulfill($orderId);
                $recoveredCount++;
                continue;
            }

            try {
                CLI::write(sprintf('  [DISPATCH] Memproses order tertahan invoice %s...', $order['invoice_no']), 'yellow');
                $result = $fulfillmentService->fulfill($orderId);
                if (($result['status'] ?? '') === 'Sukses' || $result['success']) {
                    $recoveredCount++;
                    CLI::write(sprintf('  [SUKSES] Invoice %s berhasil dipenuhi.', $order['invoice_no']), 'green');
                }
            } catch (Throwable $e) {
                CLI::error(sprintf('  [GAGAL] Invoice %s gagal dipenuhi: %s', $order['invoice_no'], $e->getMessage()));
            }
        }

        CLI::write(sprintf('=== SWEEPER SELESAI: %d pesanan berhasil dipulihkan ===', $recoveredCount), 'green');
        return $recoveredCount;
    }
}

