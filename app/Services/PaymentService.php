<?php

declare(strict_types=1);

namespace App\Services;

use App\Libraries\Payment\PaymentGatewayFactory;
use App\Libraries\Payment\PaymentGatewayInterface;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\WebhookEventModel;
use RuntimeException;
use Throwable;

class PaymentService
{
    protected PaymentGatewayInterface $gateway;
    protected OrderModel $orderModel;
    protected PaymentModel $paymentModel;
    protected WebhookEventModel $webhookEventModel;
    protected OrderService $orderService;

    public function __construct(
        ?PaymentGatewayInterface $gateway = null,
        ?OrderModel $orderModel = null,
        ?PaymentModel $paymentModel = null,
        ?WebhookEventModel $webhookEventModel = null,
        ?OrderService $orderService = null
    ) {
        $this->gateway           = $gateway ?? PaymentGatewayFactory::create();
        $this->orderModel        = $orderModel ?? new OrderModel();
        $this->paymentModel      = $paymentModel ?? new PaymentModel();
        $this->webhookEventModel = $webhookEventModel ?? new WebhookEventModel();
        $this->orderService      = $orderService ?? new OrderService();
    }

    /**
     * Initiate payment for an order via Payment Gateway.
     *
     * @param array $order
     * @return array
     * @throws RuntimeException
     */
    public function initiatePayment(array $order): array
    {
        $params = [
            'order_id' => (string) $order['invoice_no'],
            'amount'   => (float) $order['total'],
            'customer' => [
                'name'  => 'Pelanggan ' . ($order['invoice_no'] ?? ''),
                'phone' => (string) ($order['contact'] ?? ''),
                'email' => filter_var($order['contact'] ?? '', FILTER_VALIDATE_EMAIL) ? $order['contact'] : 'customer@a2topup.test',
            ],
            'item' => [
                'id'       => (string) $order['product_id'],
                'name'     => (string) ($order['product_name'] ?? 'Top Up Game'),
                'price'    => (float) $order['sell_price'],
                'quantity' => 1,
            ],
        ];

        $res = $this->gateway->createTransaction($params);

        if (!$res['success']) {
            throw new RuntimeException('Gagal inisialisasi pembayaran: ' . ($res['raw']['status_message'] ?? 'Gateway Error'));
        }

        $paymentData = [
            'order_id'          => (int) $order['id'],
            'gateway'           => ($this->gateway instanceof \App\Libraries\Payment\FakePaymentGateway) ? 'fake' : 'midtrans',
            'gateway_ref'       => $res['reference_id'] ?? null,
            'method'            => $order['payment_method'] ?? 'qris',
            'status'            => 'pending',
            'amount'            => (float) $order['total'],
            'fee'               => (float) ($order['fee'] ?? 0),
            'snap_token'        => $res['token'] ?? null,
            'snap_redirect_url' => $res['redirect_url'] ?? null,
            'payload'           => json_encode($res['raw'] ?? []),
        ];

        $this->paymentModel->insert($paymentData);
        $paymentData['id'] = $this->paymentModel->getInsertID();

        return [
            'success'      => true,
            'token'        => $res['token'] ?? null,
            'redirect_url' => $res['redirect_url'] ?? null,
            'payment'      => $paymentData,
        ];
    }

    /**
     * Verify and process Midtrans payment webhook notification.
     * Must be fast, strictly verify signature, validate amount, and be idempotent.
     *
     * @param array $payload
     * @param string|null $rawBody
     * @param string|null $ipAddress
     * @return array{status: int, body: array}
     */
    public function handleWebhook(array $payload, ?string $rawBody = null, ?string $ipAddress = null): array
    {
        if ($rawBody !== null && $rawBody !== '' && json_validate($rawBody)) {
            $rawJson = $rawBody;
        } else {
            $rawJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        $eventHash = hash('sha256', $rawJson);

        // Check if identical webhook event was already recorded and processed
        $existingEvent = $this->webhookEventModel->findByHash($eventHash);
        if ($existingEvent !== null && (bool) $existingEvent['is_processed']) {
            return [
                'status' => 200,
                'body'   => ['status' => 'ok', 'message' => 'Duplicate webhook event ignored.'],
            ];
        }

        // Verify gateway signature
        $verification = $this->gateway->verifyNotification($payload);
        $isValidSignature = (bool) ($verification['is_valid'] ?? false);

        // Save or reuse raw event safely (prevents duplicate key crash on concurrent webhooks)
        if ($existingEvent !== null) {
            $eventId = (int) $existingEvent['id'];
            $this->webhookEventModel->update($eventId, [
                'is_valid'      => $isValidSignature ? 1 : 0,
                'error_message' => $isValidSignature ? null : 'Invalid HMAC/SHA-512 signature',
                'ip_address'    => $ipAddress,
            ]);
        } else {
            try {
                $eventId = (int) $this->webhookEventModel->insert([
                    'source'        => 'midtrans',
                    'event_type'    => (string) ($payload['transaction_status'] ?? 'unknown'),
                    'payload'       => $rawJson,
                    'signature'     => (string) ($payload['signature_key'] ?? ''),
                    'is_valid'      => $isValidSignature ? 1 : 0,
                    'is_processed'  => 0,
                    'error_message' => $isValidSignature ? null : 'Invalid HMAC/SHA-512 signature',
                    'hash'          => $eventHash,
                    'ip_address'    => $ipAddress,
                ]);
            } catch (Throwable $e) {
                $concurrent = $this->webhookEventModel->findByHash($eventHash);
                if ($concurrent !== null) {
                    return [
                        'status' => 200,
                        'body'   => ['status' => 'ok', 'message' => 'Duplicate webhook event ignored.'],
                    ];
                }
                throw $e;
            }
        }

        if (!$isValidSignature) {
            log_message('critical', sprintf('[PaymentService] Invalid webhook signature received from IP %s.', $ipAddress ?? 'unknown'));
            return [
                'status' => 400,
                'body'   => ['status' => 'error', 'message' => 'Invalid signature key.'],
            ];
        }

        $orderId = (string) ($verification['order_id'] ?? '');
        $order = $this->orderModel->findByInvoice($orderId);

        if ($order === null) {
            log_message('error', sprintf('[PaymentService] Webhook order %s not found.', $orderId));
            return [
                'status' => 404,
                'body'   => ['status' => 'error', 'message' => 'Order not found.'],
            ];
        }

        // Amount matching check: prevent underpayment fraud
        $webhookAmount = (float) ($verification['amount'] ?? 0);
        $expectedAmount = (float) $order['total'];

        // 1. Check Gateway Match (L3: Order created with one gateway cannot be fulfilled by another)
        if (!empty($order['gateway']) && strtolower($order['gateway']) !== 'midtrans') {
            log_message('critical', sprintf(
                '[PaymentService] FRAUD ALERT: Gateway mismatch for invoice %s. Expected [%s], received [midtrans].',
                $order['invoice_no'],
                $order['gateway']
            ));

            $this->orderService->transition(
                (int) $order['id'],
                'NEEDS_REVIEW',
                'webhook_midtrans',
                [
                    'error'            => 'Gateway mismatch detected',
                    'order_gateway'    => $order['gateway'],
                    'webhook_gateway'  => 'midtrans',
                ],
                $ipAddress
            );

            $this->webhookEventModel->update($eventId, [
                'is_processed'  => 1,
                'error_message' => 'Flagged NEEDS_REVIEW: Gateway mismatch',
            ]);

            return [
                'status' => 200,
                'body'   => ['status' => 'ok', 'message' => 'Order flagged for review due to gateway mismatch.'],
            ];
        }

        // 2. Check Currency Match (L3)
        if (!empty($order['currency']) && strtoupper($order['currency']) !== 'IDR') {
            log_message('critical', sprintf(
                '[PaymentService] FRAUD ALERT: Currency mismatch for invoice %s. Expected [IDR], got [%s].',
                $order['invoice_no'],
                $order['currency']
            ));

            $this->orderService->transition(
                (int) $order['id'],
                'NEEDS_REVIEW',
                'webhook_midtrans',
                [
                    'error'          => 'Currency mismatch detected',
                    'order_currency' => $order['currency'],
                ],
                $ipAddress
            );

            $this->webhookEventModel->update($eventId, [
                'is_processed'  => 1,
                'error_message' => 'Flagged NEEDS_REVIEW: Currency mismatch',
            ]);

            return [
                'status' => 200,
                'body'   => ['status' => 'ok', 'message' => 'Order flagged for review due to currency mismatch.'],
            ];
        }

        // 3. Check Amount Match (L3)
        if (abs($webhookAmount - $expectedAmount) > 1.00) {
            log_message('critical', sprintf(
                '[PaymentService] FRAUD ALERT: Webhook amount (Rp %s) does not match order total (Rp %s) for invoice %s.',
                $webhookAmount,
                $expectedAmount,
                $order['invoice_no']
            ));

            // Mark order as NEEDS_REVIEW and DO NOT fulfill
            $this->orderService->transition(
                (int) $order['id'],
                'NEEDS_REVIEW',
                'webhook_midtrans',
                [
                    'error'           => 'Amount discrepancy detected',
                    'webhook_amount'  => $webhookAmount,
                    'expected_amount' => $expectedAmount,
                ],
                $ipAddress
            );

            $this->webhookEventModel->update($eventId, [
                'is_processed'  => 1,
                'error_message' => 'Flagged NEEDS_REVIEW: Amount discrepancy',
            ]);

            return [
                'status' => 200,
                'body'   => ['status' => 'ok', 'message' => 'Order flagged for review due to amount discrepancy.'],
            ];
        }

        $trxStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');

        // Check if transaction is paid
        $isSettled = in_array($trxStatus, ['settlement', 'capture'], true) && $fraudStatus === 'accept';
        $isExpiredOrCanceled = in_array($trxStatus, ['expire', 'cancel', 'deny'], true);

        // Idempotency: if already PAID, PROCESSING, or SUCCESS, do not revert or duplicate
        if (in_array($order['status'], ['PAID', 'PROCESSING', 'SUCCESS'], true)) {
            $this->webhookEventModel->update($eventId, ['is_processed' => 1]);
            if ($isExpiredOrCanceled) {
                // Scenario 3: Late expire/cancel webhook arriving after settlement must NOT cancel order
                log_message('warning', sprintf(
                    '[PaymentService] Late %s webhook received for order %s already in [%s] status. Ignored.',
                    $trxStatus,
                    $order['invoice_no'],
                    $order['status']
                ));
            }
            return [
                'status' => 200,
                'body'   => ['status' => 'ok', 'message' => 'Order already processed.'],
            ];
        }

        if ($isSettled) {
            // Update order status to PAID
            $updatedOrder = $this->orderService->transition(
                (int) $order['id'],
                'PAID',
                'webhook_midtrans',
                [
                    'transaction_status' => $trxStatus,
                    'payment_type'       => $payload['payment_type'] ?? null,
                ],
                $ipAddress
            );

            // Update payment record
            $payment = $this->paymentModel->findByOrderId((int) $order['id']);
            if ($payment !== null) {
                $this->paymentModel->update($payment['id'], [
                    'status'     => 'settlement',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            // Push fulfillment job to Queue (or fulfill synchronously in test environment)
            try {
                if (ENVIRONMENT === 'testing') {
                    $fulfillmentService = new FulfillmentService();
                    $fulfillmentService->fulfill((int) $order['id']);
                } else {
                    /** @var \CodeIgniter\Queue\QueueInterface $queue */
                    $queue = service('queue');
                    $queue->push('default', 'fulfillment', ['order_id' => (int) $order['id']]);
                }
            } catch (Throwable $e) {
                log_message('error', sprintf('[PaymentService] Failed pushing FulfillmentJob to queue: %s', $e->getMessage()));
                // Fallback direct fulfillment if queue fails locally
                try {
                    $fulfillmentService = new FulfillmentService();
                    $fulfillmentService->fulfill((int) $order['id']);
                } catch (Throwable $fe) {
                    log_message('critical', sprintf('[PaymentService] Direct fulfillment fallback failed: %s', $fe->getMessage()));
                }
            }
        } elseif ($isExpiredOrCanceled && $order['status'] === 'PENDING_PAYMENT') {
            $targetStatus = ($trxStatus === 'expire') ? 'EXPIRED' : 'CANCELED';
            $this->orderService->transition(
                (int) $order['id'],
                $targetStatus,
                'webhook_midtrans',
                ['reason' => $trxStatus],
                $ipAddress
            );
        }

        $this->webhookEventModel->update($eventId, ['is_processed' => 1]);

        return [
            'status' => 200,
            'body'   => ['status' => 'ok', 'message' => 'Notification processed successfully.'],
        ];
    }
}

