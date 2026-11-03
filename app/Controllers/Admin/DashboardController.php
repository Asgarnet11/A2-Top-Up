<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Services\AdminAuthService;
use App\Services\AuditLogService;
use Config\A2Topup;

class DashboardController extends BaseController
{
    protected string $adminPath;
    protected OrderModel $orderModel;
    protected ProductModel $productModel;
    protected AuditLogService $auditLogService;
    protected AdminAuthService $adminAuthService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
        $this->auditLogService = new AuditLogService();
        $this->adminAuthService = new AdminAuthService();
    }

    public function index()
    {
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd = date('Y-m-d 23:59:59');

        $db = \Config\Database::connect();

        // 1. Today's Successful Revenue and Margin
        $revenueRow = $db->table('orders')
            ->select('COALESCE(SUM(sell_price), 0) as omzet, COALESCE(SUM(sell_price - base_price), 0) as margin, COUNT(id) as success_count')
            ->where('status', 'SUCCESS')
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->get()
            ->getRowArray();

        $todayOmzet = (float) ($revenueRow['omzet'] ?? 0);
        $todayMargin = (float) ($revenueRow['margin'] ?? 0);
        $todaySuccessCount = (int) ($revenueRow['success_count'] ?? 0);

        // 2. Pending orders count (awaiting payment or fulfillment)
        $pendingCount = $db->table('orders')
            ->whereIn('status', ['PENDING_PAYMENT', 'PAID', 'PROCESSING'])
            ->countAllResults();

        // 3. Needs Review count
        $needsReviewCount = $db->table('orders')
            ->where('status', 'NEEDS_REVIEW')
            ->countAllResults();

        // 4. Failed provider count
        $failedProviderCount = $db->table('orders')
            ->where('status', 'FAILED_PROVIDER')
            ->countAllResults();

        // 5. Negative margin products check (auto-hidden)
        $negativeMarginProducts = $db->table('products')
            ->where('sell_price < base_price')
            ->get()
            ->getResultArray();

        // 6. Recent 10 orders
        $recentOrders = $db->table('orders')
            ->select('orders.*, games.name as game_name, products.name as product_name')
            ->join('games', 'games.id = orders.game_id', 'left')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->orderBy('orders.id', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        // Mask contacts for list display
        foreach ($recentOrders as &$order) {
            $contactVal = $order['contact'] ?? $order['customer_contact'] ?? '';
            $order['masked_contact'] = $this->adminAuthService->maskContact($contactVal);
        }
        unset($order);

        // 7. Recent 6 audit logs
        $recentLogs = $this->auditLogService->getLogs(6);

        // 8. Emergency switch status
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $emergencyCheckout = $config->emergencyCheckoutDisabled;
        $emergencyFulfillment = $config->emergencyFulfillmentDisabled;

        // 9. 14-day transaction trend for Victory Statistics chart
        $chartDays = [];
        for ($i = 13; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $chartDays[$dateKey] = [
                'date'    => $dateKey,
                'label'   => date('d M', strtotime($dateKey)),
                'orders'  => 0,
                'revenue' => 0.0,
            ];
        }

        $dailyOrders = $db->table('orders')
            ->select("DATE(created_at) as order_date, COUNT(id) as total_orders, SUM(CASE WHEN status='SUCCESS' THEN sell_price ELSE 0 END) as daily_revenue")
            ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-14 days')))
            ->groupBy('DATE(created_at)')
            ->get()
            ->getResultArray();

        foreach ($dailyOrders as $row) {
            if (isset($chartDays[$row['order_date']])) {
                $chartDays[$row['order_date']]['orders']  = (int) $row['total_orders'];
                $chartDays[$row['order_date']]['revenue'] = (float) $row['daily_revenue'];
            }
        }
        $chartData = array_values($chartDays);

        // 10. Top performing games and product
        $topGames = $db->table('orders')
            ->select('games.id, games.name, games.image, games.slug, games.publisher, COUNT(orders.id) as order_count, SUM(orders.sell_price) as total_revenue')
            ->join('games', 'games.id = orders.game_id', 'inner')
            ->groupBy('orders.game_id')
            ->orderBy('total_revenue', 'DESC')
            ->limit(4)
            ->get()
            ->getResultArray();

        $existingGameIds = array_filter(array_column($topGames, 'id'));
        if (count($topGames) < 4) {
            $remaining = 4 - count($topGames);
            $builder = $db->table('games')
                ->select('id, name, image, slug, publisher, 0 as order_count, 0 as total_revenue')
                ->where('status', 'active');
            if (! empty($existingGameIds)) {
                $builder->whereNotIn('id', $existingGameIds);
            }
            $fillGames = $builder->orderBy('sort_order', 'ASC')->limit($remaining)->get()->getResultArray();
            $topGames = array_merge($topGames, $fillGames);
        }

        $topGame = $topGames[0] ?? null;

        $topProduct = $db->table('orders')
            ->select('product_name, COUNT(id) as order_count, SUM(sell_price) as total_revenue')
            ->groupBy('product_name')
            ->orderBy('order_count', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return view('admin/dashboard/index', [
            'adminPath'              => $this->adminPath,
            'todayOmzet'             => $todayOmzet,
            'todayMargin'            => $todayMargin,
            'todaySuccessCount'      => $todaySuccessCount,
            'pendingCount'           => $pendingCount,
            'needsReviewCount'       => $needsReviewCount,
            'failedProviderCount'    => $failedProviderCount,
            'negativeMarginProducts' => $negativeMarginProducts,
            'recentOrders'           => $recentOrders,
            'recentLogs'             => $recentLogs,
            'emergencyCheckout'      => $emergencyCheckout,
            'emergencyFulfillment'   => $emergencyFulfillment,
            'chartData'              => $chartData,
            'topGames'               => $topGames,
            'topGame'                => $topGame,
            'topProduct'             => $topProduct,
            'user'                   => auth()->user(),
        ]);
    }
}
