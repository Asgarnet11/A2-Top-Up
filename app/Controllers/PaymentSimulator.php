<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentSimulator extends BaseController
{
    protected OrderModel $orderModel;
    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected PaymentModel $paymentModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->gameModel = new GameModel();
        $this->productModel = new ProductModel();
        $this->paymentModel = new PaymentModel();
    }

    /**
     * Display the fake payment gateway simulation page.
     * GET /fake-payment/{invoice}
     */
    public function show(string $invoice)
    {
        $order = $this->orderModel->findByInvoice($invoice);
        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Invoice pesanan tidak ditemukan: ' . esc($invoice));
        }

        $game = $this->gameModel->find($order['game_id']);
        $product = $this->productModel->find($order['product_id']);
        $payment = $this->paymentModel->findByOrderId((int) $order['id']);

        $token = (string) ($this->request->getGet('token') ?: session()->get('order_token_' . $invoice) ?: $order['access_token']);

        return view('simulator/fake_payment', [
            'title'   => 'Simulasi Pembayaran Sandbox - ' . $order['invoice_no'],
            'order'   => $order,
            'game'    => $game,
            'product' => $product,
            'payment' => $payment,
            'token'   => $token,
        ]);
    }

    /**
     * Simulate successful payment (settlement).
     * POST /fake-payment/{invoice}/pay
     */
    public function process(string $invoice): ResponseInterface
    {
        $order = $this->orderModel->findByInvoice($invoice);
        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Invoice pesanan tidak ditemukan: ' . esc($invoice));
        }

        $token = (string) ($this->request->getPost('token') ?: $order['access_token']);

        if (in_array($order['status'], ['PAID', 'PROCESSING', 'SUCCESS'], true)) {
            return redirect()->to(base_url('order/' . $invoice . '?token=' . $token))
                ->with('message', 'Pesanan ini sudah berhasil dibayar sebelumnya.');
        }

        $payload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'settlement',
            'fraud_status'       => 'accept',
            'signature_key'      => 'valid-fake-signature',
            'payment_type'       => $order['payment_method'],
        ];

        $paymentService = new PaymentService();
        $paymentService->handleWebhook($payload, json_encode($payload), $this->request->getIPAddress());

        return redirect()->to(base_url('order/' . $invoice . '?token=' . $token))
            ->with('message', 'Simulasi pembayaran sukses! Status pesanan Anda berhasil diverifikasi dan sedang diproses.');
    }

    /**
     * Simulate canceled payment.
     * POST /fake-payment/{invoice}/cancel
     */
    public function cancel(string $invoice): ResponseInterface
    {
        $order = $this->orderModel->findByInvoice($invoice);
        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Invoice pesanan tidak ditemukan: ' . esc($invoice));
        }

        $token = (string) ($this->request->getPost('token') ?: $order['access_token']);

        $payload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '202',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'cancel',
            'signature_key'      => 'valid-fake-signature',
            'payment_type'       => $order['payment_method'],
        ];

        $paymentService = new PaymentService();
        $paymentService->handleWebhook($payload, json_encode($payload), $this->request->getIPAddress());

        return redirect()->to(base_url('order/' . $invoice . '?token=' . $token))
            ->with('error', 'Simulasi pembayaran dibatalkan.');
    }
}

