<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\OrderModel;
use App\Services\OrderService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class ExpireOrdersCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'a2:expire-orders';
    protected $description = 'Batalkan pesanan yang belum dibayar melewati batas waktu kadaluwarsa.';

    public function run(array $params)
    {
        CLI::write('Mencari pesanan kedaluwarsa...', 'yellow');

        $orderModel = new OrderModel();
        $orderService = new OrderService();

        // Expire orders older than 24 hours (or parameterized)
        $hours = isset($params[0]) ? (int) $params[0] : 24;
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$hours} hours"));

        $expiredCandidates = $orderModel
            ->where('status', 'PENDING_PAYMENT')
            ->where('created_at <', $cutoff)
            ->findAll();

        $count = count($expiredCandidates);
        CLI::write(sprintf('Ditemukan %d pesanan PENDING_PAYMENT yang melebihi batas %d jam.', $count, $hours), 'white');

        $successCount = 0;
        foreach ($expiredCandidates as $order) {
            try {
                $orderService->transition(
                    (int) $order['id'],
                    'EXPIRED',
                    'cron_expire',
                    ['reason' => sprintf('Melewati batas waktu pembayaran (%d jam)', $hours)]
                );
                $successCount++;
                CLI::write(sprintf('  Invoice %s kedaluwarsa.', $order['invoice_no']), 'light_gray');
            } catch (Throwable $e) {
                CLI::error(sprintf('  Gagal membatalkan invoice %s: %s', $order['invoice_no'], $e->getMessage()));
            }
        }

        CLI::write(sprintf('Selesai! %d pesanan berhasil diubah menjadi EXPIRED.', $successCount), 'green');
    }
}

