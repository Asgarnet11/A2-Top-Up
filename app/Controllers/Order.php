<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Services\OrderService;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Order extends BaseController
{
    protected OrderService $orderService;
    protected PaymentService $paymentService;
    protected OrderModel $orderModel;
    protected PaymentModel $paymentModel;
    protected OrderStatusLogModel $statusLogModel;

    public function __construct()
    {
        $this->orderService    = new OrderService();
        $this->paymentService  = new PaymentService();
        $this->orderModel      = new OrderModel();
        $this->paymentModel    = new PaymentModel();
        $this->statusLogModel  = new OrderStatusLogModel();
    }

    /**
     * Create a new top up order.
     * POST /order
     */
    public function create()
    {
        $throttler = service('throttler');
        $ip = $this->request->getIPAddress();
        $contact = trim((string) $this->request->getPost('contact'));

        // 1. Risk Engine & Velocity Check (L15: rapid small orders from same IP trigger challenge/block)
        $riskModel = new \App\Models\RiskEventModel();
        $recentVelocityEvents = $riskModel->countRecentEventsByIp($ip, 'velocity_limit', 10);
        if ($recentVelocityEvents >= 5) {
            return $this->handleRateLimitError('Aktivitas mencurigakan terdeteksi dari IP Anda. Transaksi ditangguhkan sementara demi keamanan.');
        }

        // Rate Limiting: 10 per minute per IP
        if ($throttler->check(md5('order_ip_' . $ip), 10, MINUTE) === false) {
            $riskModel->record('velocity_limit', $ip, $contact ?: null, 'high', ['reason' => '10 orders/min limit reached'], 'throttled');
            return $this->handleRateLimitError('Terlalu banyak permintaan pemesanan dari IP Anda. Silakan coba 1 menit lagi.');
        }

        // 2. Rate Limiting: 20 per hour per contact
        if ($contact !== '' && $throttler->check(md5('order_contact_' . $contact), 20, HOUR) === false) {
            $riskModel->record('velocity_limit', $ip, $contact, 'high', ['reason' => '20 orders/hour limit reached'], 'throttled');
            return $this->handleRateLimitError('Batas maksimum pesanan untuk nomor kontak ini telah tercapai. Silakan coba lagi nanti.');
        }

        // 3. Validation
        $paymentMethod = (string) $this->request->getPost('payment_method');
        // L15: Kartu kredit TIDAK diaktifkan di MVP (mencegah card testing)
        if (in_array(strtolower($paymentMethod), ['credit_card', 'cc', 'kartu_kredit'], true)) {
            return $this->handleRateLimitError('Metode pembayaran kartu kredit tidak didukung pada sistem kami.');
        }

        $rules = [
            'game_id'         => 'required|is_natural_no_zero',
            'product_id'      => 'required|is_natural_no_zero',
            'customer_no'     => 'required|min_length[2]|max_length[100]',
            'zone_id'         => 'permit_empty|max_length[50]',
            'contact'         => 'required|min_length[8]|max_length[100]',
            'payment_method'  => 'required|alpha_dash|max_length[50]',
            'promo_code'      => 'permit_empty|alpha_dash|max_length[50]',
            'idempotency_key' => 'permit_empty|regex_match[/^[a-zA-Z0-9_\-]+$/]|max_length[64]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorMessage = implode(' ', $errors);

            if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors'  => $errors,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $errorMessage);
        }

        $userId = auth()->loggedIn() ? (int) auth()->id() : null;

        $orderInput = [
            'game_id'         => (int) $this->request->getPost('game_id'),
            'product_id'      => (int) $this->request->getPost('product_id'),
            'customer_no'     => trim((string) $this->request->getPost('customer_no')),
            'zone_id'         => $this->request->getPost('zone_id') ? trim((string) $this->request->getPost('zone_id')) : null,
            'contact'         => $contact,
            'contact_type'    => filter_var($contact, FILTER_VALIDATE_EMAIL) ? 'email' : 'whatsapp',
            'payment_method'  => (string) $this->request->getPost('payment_method'),
            'promo_code'      => $this->request->getPost('promo_code') ? trim((string) $this->request->getPost('promo_code')) : null,
            'idempotency_key' => (string) ($this->request->getPost('idempotency_key') ?: bin2hex(random_bytes(16))),
            'user_id'         => $userId,
            'ip_address'      => $ip,
        ];

        try {
            // Create order (state machine initial state PENDING_PAYMENT, price recalculation on server)
            $order = $this->orderService->createOrder($orderInput);

            // Initiate payment via gateway
            $paymentResult = $this->paymentService->initiatePayment($order);

            // Store token in session for seamless guest redirect
            session()->set('order_token_' . $order['invoice_no'], $order['access_token']);

            $redirectUrl = base_url('order/' . $order['invoice_no'] . '?token=' . $order['access_token']);

            if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
                return $this->response->setJSON([
                    'success'      => true,
                    'invoice_no'   => $order['invoice_no'],
                    'access_token' => $order['access_token'],
                    'snap_token'   => $paymentResult['token'] ?? null,
                    'redirect_url' => $redirectUrl,
                ]);
            }

            return redirect()->to($redirectUrl);
        } catch (Throwable $e) {
            log_message('error', '[Order::create] Order creation failed: ' . $e->getMessage());

            if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => $e->getMessage(),
                ]);
            }

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show order status & tracking page.
     * GET /order/{invoice}
     */
    public function show(string $invoice)
    {
        $order = $this->orderService->getOrderByInvoice($invoice);
        if ($order === null) {
            throw PageNotFoundException::forPageNotFound('Pesanan dengan nomor invoice ' . esc($invoice) . ' tidak ditemukan.');
        }

        // Authorization / IDOR Protection
        $token = $this->request->getGet('token') ?: session()->get('order_token_' . $invoice);
        $contact = $this->request->getPost('verify_contact');
        $userId = auth()->loggedIn() ? (int) auth()->id() : null;

        $isAuthorized = $this->orderService->verifyAccess($order, $token, $contact, $userId);

        if (!$isAuthorized) {
            // Render restricted verification view to prevent enumeration
            return view('order/verify_contact', [
                'title'      => 'Verifikasi Akses Pesanan - A2 Topup Game',
                'invoice_no' => $invoice,
                'error'      => $this->request->getMethod() === 'POST' ? 'Nomor kontak verifikasi tidak cocok dengan data pesanan.' : null,
            ]);
        }

        $payment = $this->paymentModel->findByOrderId((int) $order['id']);
        $statusLogs = $this->statusLogModel->getLogsForOrder((int) $order['id']);

        // Real-time status polling endpoint for front-end
        if ($this->request->getGet('status_only') === '1' || $this->request->isAJAX()) {
            return $this->response->setJSON([
                'invoice_no' => $order['invoice_no'],
                'status'     => $order['status'],
                'is_final'   => in_array($order['status'], ['SUCCESS', 'EXPIRED', 'CANCELED', 'REFUNDED'], true),
                'paid_at'    => $order['paid_at'] ?? null,
                'updated_at' => $order['updated_at'] ?? null,
            ]);
        }

        return view('order/show', [
            'title'      => 'Detail Pesanan ' . $order['invoice_no'] . ' - A2 Topup Game',
            'order'      => $order,
            'payment'    => $payment,
            'statusLogs' => $statusLogs,
            'token'      => $token ?? $order['access_token'],
        ]);
    }

    /**
     * Order status lookup page.
     * GET /order/check
     * POST /order/check
     */
    public function check()
    {
        if ($this->request->getMethod() === 'POST') {
            $invoice = trim((string) $this->request->getPost('invoice_no'));
            $contact = trim((string) $this->request->getPost('contact'));

            if ($invoice === '' || $contact === '') {
                return redirect()->back()->withInput()->with('error', 'Nomor invoice dan nomor kontak wajib diisi.');
            }

            $order = $this->orderService->getOrderByInvoice($invoice);
            $isAuthorized = $order !== null ? $this->orderService->verifyAccess($order, null, $contact, null) : false;

            if ($order === null || ! $isAuthorized) {
                // Uniform error response (L14: prevents enumeration and IDOR)
                return redirect()->back()->withInput()->with('error', 'Pesanan tidak ditemukan atau informasi kontak tidak cocok.');
            }

            return redirect()->to(base_url('order/' . $order['invoice_no'] . '?token=' . $order['access_token']));
        }

        return view('order/check', [
            'title' => 'Lacak Status Pesanan - A2 Topup Game',
        ]);
    }

    protected function handleRateLimitError(string $message)
    {
        if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setStatusCode(429)->setJSON([
                'success' => false,
                'message' => $message,
            ]);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }
}
