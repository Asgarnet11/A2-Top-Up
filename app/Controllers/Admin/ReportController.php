<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AuditLogService;
use Config\A2Topup;

class ReportController extends BaseController
{
    protected string $adminPath;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->auditLogService = new AuditLogService();
    }

    /**
     * Financial report: Omzet, Margin, and Sales Volume.
     */
    public function index()
    {
        $startDate = trim((string) $this->request->getGet('start_date')) ?: date('Y-m-01');
        $endDate = trim((string) $this->request->getGet('end_date')) ?: date('Y-m-d');

        $db = \Config\Database::connect();

        // 1. Overall Summary for SUCCESS orders in range
        $summary = $db->table('orders')
            ->select('
                COUNT(id) as total_trx,
                COALESCE(SUM(base_price), 0) as total_modal,
                COALESCE(SUM(sell_price), 0) as total_omzet,
                COALESCE(SUM(sell_price - base_price), 0) as total_margin,
                COALESCE(SUM(fee), 0) as total_fee
            ')
            ->where('status', 'SUCCESS')
            ->where('created_at >=', $startDate . ' 00:00:00')
            ->where('created_at <=', $endDate . ' 23:59:59')
            ->get()
            ->getRowArray();

        // 2. Breakdown per game
        $gameBreakdown = $db->table('orders')
            ->select('
                games.name as game_name,
                COUNT(orders.id) as trx_count,
                COALESCE(SUM(orders.sell_price), 0) as game_omzet,
                COALESCE(SUM(orders.sell_price - orders.base_price), 0) as game_margin
            ')
            ->join('games', 'games.id = orders.game_id', 'left')
            ->where('orders.status', 'SUCCESS')
            ->where('orders.created_at >=', $startDate . ' 00:00:00')
            ->where('orders.created_at <=', $endDate . ' 23:59:59')
            ->groupBy('games.id')
            ->orderBy('game_omzet', 'DESC')
            ->get()
            ->getResultArray();

        // 3. Breakdown per payment method
        $paymentBreakdown = $db->table('orders')
            ->select('
                payment_method,
                COUNT(id) as trx_count,
                COALESCE(SUM(sell_price), 0) as method_omzet
            ')
            ->where('status', 'SUCCESS')
            ->where('created_at >=', $startDate . ' 00:00:00')
            ->where('created_at <=', $endDate . ' 23:59:59')
            ->groupBy('payment_method')
            ->orderBy('method_omzet', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/reports/index', [
            'adminPath'        => $this->adminPath,
            'startDate'        => $startDate,
            'endDate'          => $endDate,
            'summary'          => $summary,
            'gameBreakdown'    => $gameBreakdown,
            'paymentBreakdown' => $paymentBreakdown,
        ]);
    }

    /**
     * Export revenue and margin report to CSV.
     */
    public function exportCsv()
    {
        $startDate = trim((string) $this->request->getGet('start_date')) ?: date('Y-m-01');
        $endDate = trim((string) $this->request->getGet('end_date')) ?: date('Y-m-d');

        $db = \Config\Database::connect();
        $orders = $db->table('orders')
            ->select('orders.*, games.name as game_name, products.name as product_name')
            ->join('games', 'games.id = orders.game_id', 'left')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->where('orders.created_at >=', $startDate . ' 00:00:00')
            ->where('orders.created_at <=', $endDate . ' 23:59:59')
            ->orderBy('orders.id', 'ASC')
            ->get()
            ->getResultArray();

        $this->auditLogService->log(
            'report.export_csv',
            'report',
            null,
            ['start_date' => $startDate, 'end_date' => $endDate, 'row_count' => count($orders)]
        );

        $filename = sprintf('laporan-omzet-%s-sd-%s.csv', $startDate, $endDate);

        // Build CSV in memory
        $output = fopen('php://temp', 'r+');

        // CSV Header
        fputcsv($output, [
            'Tanggal',
            'Invoice',
            'Game',
            'Nominal Produk',
            'Metode Pembayaran',
            'Modal (IDR)',
            'Jual (IDR)',
            'Margin (IDR)',
            'Status',
        ]);

        foreach ($orders as $row) {
            $basePrice = (float) ($row['base_price'] ?? 0);
            $sellPrice = (float) ($row['sell_price'] ?? 0);
            $margin = $sellPrice - $basePrice;

            fputcsv($output, [
                $this->escapeCsv($row['created_at']),
                $this->escapeCsv($row['invoice_no']),
                $this->escapeCsv($row['game_name'] ?? '-'),
                $this->escapeCsv($row['product_name'] ?? '-'),
                $this->escapeCsv($row['payment_method'] ?? '-'),
                number_format($basePrice, 2, '.', ''),
                number_format($sellPrice, 2, '.', ''),
                number_format($margin, 2, '.', ''),
                $this->escapeCsv($row['status']),
            ]);
        }

        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }

    /**
     * Prevent CSV injection attacks (formulas starting with =, +, -, @, \t, \r).
     */
    protected function escapeCsv(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $firstChar = substr($value, 0, 1);
        if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}

