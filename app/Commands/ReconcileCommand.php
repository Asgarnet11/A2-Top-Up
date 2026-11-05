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
    protected $name        = 'orders:reconcile';
    protected $description = 'Rekonsiliasi harian antara pesanan, pembayaran Midtrans, dan transaksi provider.';

    public function run(array $params)
    {
        $date = $params[0] ?? date('Y-m-d');
        CLI::write(sprintf('=== LAPORAN REKONSILIASI HARIAN: %s ===', $date), 'yellow');

        $orderModel = new OrderModel();
        $paymentModel = new PaymentModel();
        $providerTxModel = new ProviderTransactionModel();
        $reconciliationModel = new \App\Models\ReconciliationRunModel();

        // 1. Orders on date
        $orders = $orderModel
            ->like('created_at', $date, 'after')
            ->findAll();

        $totalOrders = count($orders);
        $totalRevenue = 0.0;
        $statusCounts = [];
        $discrepancies = [];

        foreach ($orders as $o) {
            $st = $o['status'];
            $statusCounts[$st] = ($statusCounts[$st] ?? 0) + 1;
            if (in_array($st, ['PAID', 'PROCESSING', 'SUCCESS'], true)) {
                $totalRevenue += (float) $o['total'];

                // Verification 1: Order marked PAID/SUCCESS must have a valid settlement payment
                $payment = $paymentModel->findByOrderId((int) $o['id']);
                if ($payment === null || $payment['status'] !== 'settlement') {
                    $discrepancies[] = [
                        'type'       => 'fake_paid_order',
                        'order_id'   => $o['id'],
                        'invoice_no' => $o['invoice_no'],
                        'amount'     => $o['total'],
                        'message'    => 'Order berstatus lunas tetapi tidak memiliki pembayaran settlement di gateway!',
                    ];
                }
            }

            // Verification 2: Order marked SUCCESS must have a valid Sukses provider transaction with SN
            if ($st === 'SUCCESS') {
                $pTx = $providerTxModel->findByRefId((string) $o['invoice_no']);
                if ($pTx === null || $pTx['status'] !== 'Sukses' || empty($pTx['sn'])) {
                    $discrepancies[] = [
                        'type'       => 'unfulfilled_success_order',
                        'order_id'   => $o['id'],
                        'invoice_no' => $o['invoice_no'],
                        'message'    => 'Order berstatus SUCCESS tetapi tidak memiliki bukti SN dari provider!',
                    ];
                }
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

        // Check amount anomaly
        $amountDiscrepancy = abs($totalRevenue - $totalSettledAmount);
        if ($amountDiscrepancy > 1.0) {
            $discrepancies[] = [
                'type'           => 'amount_mismatch',
                'revenue'        => $totalRevenue,
                'gateway_amount' => $totalSettledAmount,
                'difference'     => $amountDiscrepancy,
                'message'        => 'Selisih antara omzet order dan mutasi gateway terdeteksi.',
            ];
        }

        $discrepancyCount = count($discrepancies);
        $status = $discrepancyCount === 0 ? 'balanced' : 'discrepancy_found';

        // Record into reconciliation_runs
        $reconciliationModel->recordRun(
            $date,
            $status,
            $totalOrders,
            $totalRevenue,
            $totalSettledAmount,
            $totalCost,
            $discrepancyCount,
            $discrepancies
        );

        if ($discrepancyCount > 0) {
            CLI::newLine();
            CLI::error(sprintf('[SELISIH DITEMUKAN] Terdapat %d anomali rekonsiliasi!', $discrepancyCount));
            foreach ($discrepancies as $d) {
                CLI::error(sprintf('  - [%s] %s (%s)', $d['type'], $d['message'], $d['invoice_no'] ?? ''));
            }
            log_message('critical', sprintf('[ReconcileCommand] ALERT: Daily reconciliation found %d discrepancies on %s.', $discrepancyCount, $date));
        } else {
            CLI::newLine();
            CLI::write('[REKONSILIASI COCOK] Semua transaksi, gateway, dan provider terverifikasi sinkron.', 'green');
        }

        CLI::write('==============================================', 'yellow');
        return $discrepancyCount;
    }
}

