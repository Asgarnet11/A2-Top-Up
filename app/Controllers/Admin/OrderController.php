<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Provider\ProviderFactory;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ProviderTransactionModel;
use App\Services\AdminAuthService;
use App\Services\AuditLogService;
use App\Services\FulfillmentService;
use App\Services\OrderService;
use Config\A2Topup;

class OrderController extends BaseController
{
    protected string $adminPath;
    protected OrderModel $orderModel;
    protected OrderStatusLogModel $statusLogModel;
    protected PaymentModel $paymentModel;
    protected ProviderTransactionModel $providerTrxModel;
    protected AdminAuthService $adminAuthService;
    protected AuditLogService $auditLogService;
    protected FulfillmentService $fulfillmentService;
    protected OrderService $orderService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->orderModel = new OrderModel();
        $this->statusLogModel = new OrderStatusLogModel();
        $this->paymentModel = new PaymentModel();
        $this->providerTrxModel = new ProviderTransactionModel();
        $this->adminAuthService = new AdminAuthService();
        $this->auditLogService = new AuditLogService();
        $this->fulfillmentService = new FulfillmentService();
        $this->orderService = new OrderService();
    }

    /**
     * List all transactions with filters and masked customer contact.
     */
    public function index()
    {
        $status = trim((string) $this->request->getGet('status'));
        $dateFrom = trim((string) $this->request->getGet('date_from'));
        $dateTo = trim((string) $this->request->getGet('date_to'));
        $paymentMethod = trim((string) $this->request->getGet('payment_method'));
        $search = trim((string) $this->request->getGet('search'));

        $builder = $this->orderModel->builder();
        $builder->select('orders.*, games.name as game_name, products.name as product_name')
            ->join('games', 'games.id = orders.game_id', 'left')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->orderBy('orders.id', 'DESC');

        if (! empty($status)) {
            $builder->where('orders.status', $status);
        }

        if (! empty($dateFrom)) {
            $builder->where('orders.created_at >=', $dateFrom . ' 00:00:00');
        }

        if (! empty($dateTo)) {
            $builder->where('orders.created_at <=', $dateTo . ' 23:59:59');
        }

        if (! empty($paymentMethod)) {
            $builder->where('orders.payment_method', $paymentMethod);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('orders.invoice_no', $search)
                ->orLike('orders.customer_no', $search)
                ->orLike('orders.contact', $search)
                ->orLike('orders.user_nickname', $search)
                ->groupEnd();
        }

        $perPage = 20;
        $page = max(1, (int) $this->request->getGet('page'));
        $offset = ($page - 1) * $perPage;

        // Clone builder for count
        $countBuilder = clone $builder;
        $totalOrders = $countBuilder->countAllResults();

        $orders = $builder->get($perPage, $offset)->getResultArray();

        // Always mask contact in list view
        foreach ($orders as &$order) {
            $contactVal = $order['contact'] ?? $order['customer_contact'] ?? '';
            $order['masked_contact'] = $this->adminAuthService->maskContact($contactVal);
        }
        unset($order);

        $totalPages = max(1, (int) ceil($totalOrders / $perPage));

        return view('admin/orders/index', [
            'adminPath'     => $this->adminPath,
            'orders'        => $orders,
            'totalOrders'   => $totalOrders,
            'currentPage'   => $page,
            'totalPages'    => $totalPages,
            'filters'       => [
                'status'         => $status,
                'date_from'      => $dateFrom,
                'date_to'        => $dateTo,
                'payment_method' => $paymentMethod,
                'search'         => $search,
            ],
        ]);
    }

    /**
     * Show detailed order information:
     * - Status logs
     * - Raw payment records
     * - Provider transactions (ref_id, trx_id, rc, sn)
     * - Contact unmasked for Owner, masked for Operator
     */
    public function show(string $invoice)
    {
        $db = $this->orderModel->db;
        $order = $db->table('orders')
            ->select('orders.*, games.name as game_name, games.image as game_icon, products.name as product_name, products.provider_sku')
            ->join('games', 'games.id = orders.game_id', 'left')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->where('orders.invoice_no', $invoice)
            ->get()
            ->getRowArray();

        if (! $order) {
            return redirect()->to(base_url($this->adminPath . '/transaksi'))
                ->with('error', 'Transaksi dengan invoice ' . esc($invoice) . ' tidak ditemukan.');
        }

        $orderId = (int) $order['id'];

        // Status logs
        $logs = $this->statusLogModel->where('order_id', $orderId)
            ->orderBy('id', 'ASC')
            ->findAll();

        // Payment records
        $payments = $this->paymentModel->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->findAll();

        // Provider transactions
        $providerTransactions = $this->providerTrxModel->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->findAll();

        // Role check for customer contact privacy (Owner: Full, Operator: Masked)
        $isOwner = auth()->user()->inGroup('owner');
        $rawContact = $order['contact'] ?? $order['customer_contact'] ?? '-';
        $displayContact = $isOwner
            ? $rawContact
            : $this->adminAuthService->maskContact($rawContact);

        return view('admin/orders/show', [
            'adminPath'            => $this->adminPath,
            'order'                => $order,
            'logs'                 => $logs,
            'payments'             => $payments,
            'providerTransactions' => $providerTransactions,
            'isOwner'              => $isOwner,
            'displayContact'       => $displayContact,
        ]);
    }

    /**
     * Manual action: Recheck status with Digiflazz/Provider.
     */
    public function recheck(string $invoice)
    {
        $order = $this->orderModel->where('invoice_no', $invoice)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $provider = ProviderFactory::create();
        $refId = $order['invoice_no'];

        try {
            $providerResult = $provider->checkStatus($refId);

            $this->auditLogService->log(
                'order.recheck_status',
                'order',
                (string) $order['id'],
                ['current_status' => $order['status']],
                ['provider_status' => $providerResult['status'] ?? 'unknown', 'rc' => $providerResult['rc'] ?? null]
            );

            // If provider is success and order is not SUCCESS yet
            $pStatus = (string) ($providerResult['status'] ?? '');
            if (in_array($pStatus, ['Sukses', 'SUCCESS'], true) && $order['status'] !== 'SUCCESS') {
                $this->orderService->transition((int) $order['id'], 'SUCCESS', 'admin_recheck', ['message' => 'Provider mengonfirmasi status Sukses pada cek ulang admin.']);
            } elseif (in_array($pStatus, ['Gagal', 'FAILED'], true) && ! in_array($order['status'], ['FAILED_PROVIDER', 'REFUNDED'], true)) {
                $this->orderService->transition((int) $order['id'], 'FAILED_PROVIDER', 'admin_recheck', ['message' => 'Provider mengonfirmasi status Gagal pada cek ulang admin: ' . ($providerResult['message'] ?? '')]);
            } else {
                // Log recheck in status log if unchanged
                $this->statusLogModel->log(
                    (int) $order['id'],
                    $order['status'],
                    $order['status'],
                    'admin_manual',
                    'Cek ulang status provider oleh admin (' . auth()->user()->username . '): RC ' . ($providerResult['rc'] ?? '-') . ' - ' . ($providerResult['message'] ?? '-')
                );
            }

            return redirect()->back()->with('message', 'Pengecekan status selesai: ' . ($providerResult['message'] ?? 'Status terverifikasi.'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal cek status ke provider: ' . $e->getMessage());
        }
    }

    /**
     * Manual action: Retry fulfillment using the SAME ref_id = invoice_no.
     */
    public function retry(string $invoice)
    {
        $order = $this->orderModel->where('invoice_no', $invoice)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['status'], ['FAILED_PROVIDER', 'NEEDS_REVIEW'], true)) {
            return redirect()->back()->with('error', 'Retry hanya dapat dilakukan pada pesanan FAILED_PROVIDER atau NEEDS_REVIEW.');
        }

        try {
            $oldStatus = $order['status'];

            // Log retry initiation
            $this->statusLogModel->log(
                (int) $order['id'],
                $oldStatus,
                'PROCESSING',
                'admin_manual',
                'Admin (' . auth()->user()->username . ') memicu pengiriman ulang produk dengan ref_id yang sama.'
            );

            $this->orderModel->update($order['id'], [
                'status'     => 'PROCESSING',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Execute fulfillment with same ref_id
            $this->fulfillmentService->fulfill((int) $order['id']);

            $this->auditLogService->log(
                'order.retry_fulfillment',
                'order',
                (string) $order['id'],
                ['status_before' => $oldStatus],
                ['ref_id' => $order['invoice_no']]
            );

            return redirect()->back()->with('message', 'Pengiriman ulang berhasil diproses dengan ref_id yang sama.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memproses ulang pengiriman: ' . $e->getMessage());
        }
    }

    /**
     * Manual action: Mark order as refunded.
     * Sensitive action: Requires password confirmation!
     */
    public function refund(string $invoice)
    {
        $password = (string) $this->request->getPost('confirm_password');
        $reason = trim((string) $this->request->getPost('refund_reason')) ?: 'Pengembalian dana diproses secara manual oleh admin.';

        // Re-confirm admin password
        if (! $this->adminAuthService->verifyPassword((int) auth()->id(), $password)) {
            $this->auditLogService->log(
                'order.refund_rejected_bad_password',
                'order',
                $invoice,
                ['attempted_by' => auth()->id()]
            );

            return redirect()->back()->with('error', 'Konfirmasi password salah! Aksi refund dibatalkan demi keamanan.');
        }

        $order = $this->orderModel->where('invoice_no', $invoice)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if (in_array($order['status'], ['REFUNDED', 'PENDING_PAYMENT', 'EXPIRED'], true)) {
            return redirect()->back()->with('error', 'Status pesanan saat ini (' . $order['status'] . ') tidak dapat direfund.');
        }

        $oldStatus = $order['status'];

        // Two-Person Approval Rule (L18: Persetujuan dua orang untuk refund di atas ambang Rp 200.000)
        $threshold = 200_000.00;
        if ((float) $order['total'] > $threshold) {
            $approvalModel = new \App\Models\AdminApprovalModel();
            $approved = $approvalModel->where('action_type', 'refund')
                ->where('target_id', $order['invoice_no'])
                ->where('status', 'approved')
                ->first();

            if (! $approved || (int) $approved['requested_by'] === (int) $approved['approved_by']) {
                $pending = $approvalModel->where('action_type', 'refund')
                    ->where('target_id', $order['invoice_no'])
                    ->where('status', 'pending')
                    ->first();

                if (! $pending) {
                    $approvalModel->requestApproval(
                        'refund',
                        (int) auth()->id(),
                        $order['invoice_no'],
                        (float) $order['total'],
                        ['reason' => $reason]
                    );
                }

                $this->auditLogService->log(
                    'order.refund_two_person_required',
                    'order',
                    $invoice,
                    ['amount' => $order['total'], 'requested_by' => auth()->id()]
                );

                return redirect()->back()->with('error', 'Nominal refund melebihi batas Rp 200.000. Sesuai aturan keamanan (Two-Person Rule), permintaan refund telah diajukan dan membutuhkan persetujuan admin lain.');
            }

            // Mark approval executed
            $approvalModel->update($approved['id'], ['status' => 'completed', 'updated_at' => date('Y-m-d H:i:s')]);
        }

        try {
            // Transition through OrderService state machine
            $this->orderService->transition(
                (int) $order['id'],
                'REFUNDED',
                'admin_manual',
                [
                    'reason' => $reason,
                    'note'   => 'Admin (' . auth()->user()->username . ') menandai pesanan sebagai REFUNDED: ' . $reason,
                ]
            );

            $this->auditLogService->log(
                'order.manual_refund',
                'order',
                (string) $order['id'],
                ['status_before' => $oldStatus],
                ['status_after' => 'REFUNDED', 'reason' => $reason]
            );

            return redirect()->back()->with('message', 'Pesanan ' . esc($invoice) . ' berhasil ditandai sebagai REFUNDED.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memproses refund: ' . $e->getMessage());
        }
    }
}
