<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProviderTransactionModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ReconcileCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'a2:reconcile';
    protected $description = 'Rekonsiliasi harian antara pesanan, pembayaran, dan transaksi provider.';

    public function run(array $params)
    {
        $date = $params[0] ?? date('Y-m-d');
        CLI::write(sprintf('=== LAPORAN REKONSILIASI HARIAN: %s ===', $date), 'yellow');

        $orderModel = new OrderModel();
        $paymentModel = new PaymentModel();
        $providerTxModel = new ProviderTransactionModel();

        // 1. Orders on date
        $orders = $orderModel
            ->like('created_at', $date, 'after')
            ->findAll();

        $totalOrders = count($orders);
        $totalRevenue = 0.0;
        $statusCounts = [];

        foreach ($orders as $o) {
            $st = $o['status'];
            $statusCounts[$st] = ($statusCounts[$st] ?? 0) + 1;
            if (in_array($st, ['PAID', 'PROCESSING', 'SUCCESS'], true)) {
                $totalRevenue += (float) $o['total'];
            }
        }

        // 2. Payments settled on date
        $payments = $paymentModel
            ->where('status', 'settlement')
            ->like('created_at', $date, 'after')
            ->findAll();

        $totalSettledAmount = 0.0;
        foreach ($payments as $p) {
            $totalSettledAmount += (float) $p['amount'];
        }

        // 3. Provider expenses on date
        $providerTxs = $providerTxModel
            ->where('status', 'Sukses')
            ->like('created_at', $date, 'after')
            ->findAll();

        $totalCost = 0.0;
        foreach ($providerTxs as $tx) {
            $totalCost += (float) $tx['price'];
        }

        $grossProfit = $totalRevenue - $totalCost;

        CLI::write(sprintf('Total Pesanan Masuk      : %d', $totalOrders));
        foreach ($statusCounts as $st => $cnt) {
            CLI::write(sprintf('  - Status %-15s: %d', $st, $cnt));
        }

        CLI::newLine();
        CLI::write(sprintf('Total Pembayaran Berhasil : Rp %s (%d transaksi)', number_format($totalSettledAmount, 0, ',', '.'), count($payments)), 'green');
        CLI::write(sprintf('Total Beban Modal Provider : Rp %s (%d transaksi sukses)', number_format($totalCost, 0, ',', '.'), count($providerTxs)), 'cyan');
        CLI::write(sprintf('Estimasi Margin Kotor      : Rp %s', number_format($grossProfit, 0, ',', '.')), 'yellow');

        // Check anomaly
        $discrepancy = abs($totalRevenue - $totalSettledAmount);
        if ($discrepancy > 1.0) {
            CLI::error(sprintf('[SELISIH DITEMUKAN] Terdapat perbedaan antara omzet order (Rp %s) dan dana gateway (Rp %s) sebesar Rp %s!',
                number_format($totalRevenue, 0, ',', '.'),
                number_format($totalSettledAmount, 0, ',', '.'),
                number_format($discrepancy, 0, ',', '.')
            ));
        } else {
            CLI::write('[REKONSILIASI COCOK] Tidak ada selisih antara order dan payment gateway.', 'green');
        }

        CLI::write('==============================================', 'yellow');
    }
}

