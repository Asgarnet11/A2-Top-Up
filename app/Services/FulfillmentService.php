<?php

declare(strict_types=1);

namespace App\Services;

use App\Libraries\Provider\ProviderFactory;
use App\Libraries\Provider\ProviderInterface;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\ProviderTransactionModel;
use Config\A2Topup;
use RuntimeException;
use Throwable;

class FulfillmentService
{
    protected OrderModel $orderModel;
    protected ProductModel $productModel;
    protected ProviderTransactionModel $providerTxModel;
    protected OrderService $orderService;
    protected ProviderInterface $provider;
    protected A2Topup $config;

    public function __construct(
        ?OrderModel $orderModel = null,
        ?ProductModel $productModel = null,
        ?ProviderTransactionModel $providerTxModel = null,
        ?OrderService $orderService = null,
        ?ProviderInterface $provider = null,
        ?A2Topup $config = null
    ) {
        $this->orderModel      = $orderModel ?? new OrderModel();
        $this->productModel    = $productModel ?? new ProductModel();
        $this->providerTxModel = $providerTxModel ?? new ProviderTransactionModel();
        $this->orderService    = $orderService ?? new OrderService();
        $this->provider        = $provider ?? ProviderFactory::create();
        $this->config          = $config ?? config(A2Topup::class);
    }

    /**
     * Execute top up fulfillment with provider.
     * Always uses ref_id = invoice_no (unique, constant across retries).
     *
     * @param int|string $orderId
     * @return array
     * @throws RuntimeException
     */
    public function fulfill($orderId): array
    {
        // 1. Check emergency switch
        $emergencyDisabled = $this->config->emergencyFulfillmentDisabled
            || (function_exists('setting') && (bool) setting('A2Topup.emergencyFulfillmentDisabled'));

        if ($emergencyDisabled) {
            log_message('warning', sprintf('[FulfillmentService] Emergency fulfillment switch active. Order #%s held in PAID state.', $orderId));
            return [
                'success' => false,
                'status'  => 'HELD',
                'message' => 'Pemenuhan otomatis dinonaktifkan sementara oleh saklar darurat.',
            ];
        }

        // 1b. Check Provider Circuit Breaker (L6: Circuit breaker bila rasio gagal melewati ambang)
        $cache = service('cache');
        $circuitBreakerUntil = (int) $cache->get('provider_circuit_breaker_until');
        if ($circuitBreakerUntil > time()) {
            log_message('critical', sprintf(
                '[FulfillmentService] Circuit Breaker OPEN until %s. Holding order #%s.',
                date('Y-m-d H:i:s', $circuitBreakerUntil),
                $orderId
            ));
            return [
                'success' => false,
                'status'  => 'HELD',
                'message' => 'Layanan provider sedang mengalami kendala masal (Circuit Breaker aktif). Pesanan ditahan demi keamanan.',
            ];
        }

        $order = $this->orderModel->find((int) $orderId);
        if ($order === null) {
            throw new RuntimeException('Order #' . $orderId . ' tidak ditemukan.');
        }

        // Idempotency: If already SUCCESS, do not duplicate provider call
        if ($order['status'] === 'SUCCESS') {
            return [
                'success' => true,
                'status'  => 'SUCCESS',
                'message' => 'Pesanan sudah sukses terpenuhi sebelumnya.',
            ];
        }

        // Must be in PAID or PROCESSING status
        if (!in_array($order['status'], ['PAID', 'PROCESSING'], true)) {
            throw new RuntimeException(
                sprintf('Order #%s berstatus [%s], tidak dapat diproses ke provider.', $order['invoice_no'], $order['status'])
            );
        }

        // Move to PROCESSING if currently PAID
        if ($order['status'] === 'PAID') {
            $order = $this->orderService->transition(
                (int) $order['id'],
                'PROCESSING',
                'fulfillment_job',
                ['reason' => 'Dispatched to provider']
            );
        }

        // Retrieve product for SKU
        $product = $this->productModel->find((int) $order['product_id']);
        if ($product === null) {
            $this->orderService->transition((int) $order['id'], 'NEEDS_REVIEW', 'fulfillment_job', ['error' => 'Product missing']);
            throw new RuntimeException('Data produk order tidak ditemukan.');
        }

        $sku = (string) $product['provider_sku'];
        $customerNo = (string) $order['customer_no'];
        $refId = (string) $order['invoice_no'];
        $zoneId = !empty($order['zone_id']) ? (string) $order['zone_id'] : null;

        try {
            $result = $this->provider->order($sku, $customerNo, $refId, $zoneId);
        } catch (Throwable $e) {
            // Track consecutive failure for Circuit Breaker
            $failures = (int) $cache->get('provider_consecutive_failures') + 1;
            $cache->save('provider_consecutive_failures', $failures, 600);
            if ($failures >= 5) {
                $cache->save('provider_circuit_breaker_until', time() + 300, 300);
                (new \App\Models\RiskEventModel())->record(
                    'provider_circuit_breaker_tripped',
                    '127.0.0.1',
                    null,
                    'critical',
                    ['consecutive_failures' => $failures, 'last_error' => $e->getMessage()],
                    'circuit_breaker_opened'
                );
            }

            log_message('error', sprintf('[FulfillmentService] Provider call exception for %s: %s', $refId, $e->getMessage()));
            // On network exception, rethrow so queue can retry with the SAME ref_id
            throw new RuntimeException('Koneksi ke provider gagal: ' . $e->getMessage(), 0, $e);
        }

        // Record or update provider_transactions
        $existingTx = $this->providerTxModel->findByRefId($refId);
        $txData = [
            'order_id'         => (int) $order['id'],
            'provider'         => ($this->provider instanceof \App\Libraries\Provider\FakeProvider) ? 'fake' : 'digiflazz',
            'ref_id'           => $refId,
            'buyer_sku_code'   => $sku,
            'customer_no'      => $customerNo,
            'request_payload'  => json_encode(['sku' => $sku, 'customer_no' => $customerNo, 'ref_id' => $refId, 'zone_id' => $zoneId]),
            'response_payload' => json_encode($result['raw'] ?? []),
            'rc'               => (string) ($result['rc'] ?? ''),
            'status'           => (string) ($result['status'] ?? 'Pending'),
            'sn'               => $result['sn'] ?? null,
            'price'            => (float) ($result['price'] ?? 0),
            'message'          => (string) ($result['message'] ?? ''),
        ];

        if ($existingTx !== null) {
            $this->providerTxModel->update($existingTx['id'], $txData);
        } else {
            $this->providerTxModel->insert($txData);
        }

        // State machine handling based on provider result
        $providerStatus = (string) ($result['status'] ?? 'Pending');

        if ($providerStatus === 'Sukses') {
            // Reset circuit breaker failure count on success
            $cache->delete('provider_consecutive_failures');
            $cache->delete('provider_circuit_breaker_until');

            $this->orderService->transition(
                (int) $order['id'],
                'SUCCESS',
                'fulfillment_job',
                [
                    'sn'      => $result['sn'] ?? null,
                    'message' => $result['message'] ?? 'Sukses dari provider',
                ]
            );

            // Mark outbox job completed (Transactional Outbox)
            $this->markOrderOutboxCompleted((int) $order['id']);
        } elseif ($providerStatus === 'Gagal') {
            $this->orderService->transition(
                (int) $order['id'],
                'FAILED_PROVIDER',
                'fulfillment_job',
                [
                    'rc'      => $result['rc'] ?? null,
                    'message' => $result['message'] ?? 'Gagal dari provider',
                ]
            );
            // Move immediately to REFUND_PENDING for customer protection
            $this->orderService->transition(
                (int) $order['id'],
                'REFUND_PENDING',
                'fulfillment_job',
                ['reason' => 'Otomatis dijadwalkan refund karena gagal provider']
            );
            $this->markOrderOutboxCompleted((int) $order['id']);
        } else {
            // Status is Pending: remains in PROCESSING status
            $this->orderService->transition(
                (int) $order['id'],
                'PROCESSING',
                'fulfillment_job',
                [
                    'status'  => 'Pending',
                    'message' => $result['message'] ?? 'Transaksi sedang diproses provider',
                ]
            );
        }

        return $result;
    }

    /**
     * Recheck pending status with the SAME ref_id.
     *
     * @param string $refId
     * @return array
     */
    public function recheckStatus(string $refId): array
    {
        $order = $this->orderModel->findByInvoice($refId);
        if ($order === null) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        if ($order['status'] !== 'PROCESSING') {
            return ['success' => true, 'status' => $order['status'], 'message' => 'Order not in PROCESSING state'];
        }

        $result = $this->provider->checkStatus($refId);

        // Update provider_transactions
        $existingTx = $this->providerTxModel->findByRefId($refId);
        if ($existingTx !== null) {
            $this->providerTxModel->update($existingTx['id'], [
                'rc'               => (string) ($result['rc'] ?? $existingTx['rc']),
                'status'           => (string) ($result['status'] ?? $existingTx['status']),
                'sn'               => $result['sn'] ?? $existingTx['sn'],
                'message'          => (string) ($result['message'] ?? $existingTx['message']),
                'response_payload' => json_encode($result['raw'] ?? []),
            ]);
        }

        $providerStatus = (string) ($result['status'] ?? 'Pending');

        if ($providerStatus === 'Sukses') {
            $this->orderService->transition(
                (int) $order['id'],
                'SUCCESS',
                'provider_check',
                ['sn' => $result['sn'] ?? null, 'message' => 'Sukses pada cek berkala']
            );

            // Mark outbox job completed
            $this->markOrderOutboxCompleted((int) $order['id']);
        } elseif ($providerStatus === 'Gagal') {
            $this->orderService->transition(
                (int) $order['id'],
                'FAILED_PROVIDER',
                'provider_check',
                ['rc' => $result['rc'] ?? null, 'message' => $result['message'] ?? 'Gagal pada cek berkala']
            );
            $this->orderService->transition(
                (int) $order['id'],
                'REFUND_PENDING',
                'provider_check',
                ['reason' => 'Otomatis dijadwalkan refund karena gagal provider pada cek berkala']
            );
            $this->markOrderOutboxCompleted((int) $order['id']);
        } else {
            // Still Pending. Check if threshold exceeded (L7: jeda bertahap, batas waktu, lalu NEEDS_REVIEW)
            $orderAgeSeconds = time() - strtotime((string) $order['created_at']);
            $checkCountKey = 'provider_recheck_count_' . $refId;
            $cache = service('cache');
            $checks = (int) $cache->get($checkCountKey) + 1;
            $cache->save($checkCountKey, $checks, 3600);

            if ($checks >= 5 || $orderAgeSeconds > 1800) {
                $this->orderService->transition(
                    (int) $order['id'],
                    'NEEDS_REVIEW',
                    'provider_check',
                    ['reason' => 'Batas waktu pengecekan status provider terlampaui (Pending timeout).']
                );
            }
        }

        return $result;
    }

    /**
     * Handle incoming Digiflazz webhook callback.
     *
     * @param array $data Digiflazz notification data
     * @return array
     */
    public function handleWebhookCallback(array $data): array
    {
        $refId = (string) ($data['ref_id'] ?? '');
        if ($refId === '') {
            return ['success' => false, 'message' => 'Missing ref_id in callback data'];
        }

        $order = $this->orderModel->findByInvoice($refId);
        if ($order === null) {
            return ['success' => false, 'message' => 'Order not found for ref_id: ' . $refId];
        }

        $existingTx = $this->providerTxModel->findByRefId($refId);
        if ($existingTx !== null) {
            $this->providerTxModel->update($existingTx['id'], [
                'rc'               => (string) ($data['rc'] ?? $existingTx['rc']),
                'status'           => (string) ($data['status'] ?? $existingTx['status']),
                'sn'               => $data['sn'] ?? $existingTx['sn'],
                'message'          => (string) ($data['message'] ?? $existingTx['message']),
                'response_payload' => json_encode($data),
            ]);
        }

        // Idempotency: if already SUCCESS, no change
        if ($order['status'] === 'SUCCESS') {
            return ['success' => true, 'status' => 'SUCCESS', 'message' => 'Order already completed'];
        }

        $providerStatus = (string) ($data['status'] ?? 'Pending');

        if ($providerStatus === 'Sukses' && in_array($order['status'], ['PAID', 'PROCESSING'], true)) {
            if ($order['status'] === 'PAID') {
                $this->orderService->transition((int) $order['id'], 'PROCESSING', 'webhook_digiflazz', ['reason' => 'Webhook Digiflazz diterima sebelum job antrian']);
            }
            $this->orderService->transition(
                (int) $order['id'],
                'SUCCESS',
                'webhook_digiflazz',
                ['sn' => $data['sn'] ?? null, 'message' => $data['message'] ?? 'Sukses via callback']
            );
            $this->markOrderOutboxCompleted((int) $order['id']);
        } elseif ($providerStatus === 'Gagal' && in_array($order['status'], ['PAID', 'PROCESSING'], true)) {
            if ($order['status'] === 'PAID') {
                $this->orderService->transition((int) $order['id'], 'PROCESSING', 'webhook_digiflazz', ['reason' => 'Webhook Digiflazz diterima sebelum job antrian']);
            }
            $this->orderService->transition(
                (int) $order['id'],
                'FAILED_PROVIDER',
                'webhook_digiflazz',
                ['rc' => $data['rc'] ?? null, 'message' => $data['message'] ?? 'Gagal via callback']
            );
            $this->orderService->transition(
                (int) $order['id'],
                'REFUND_PENDING',
                'webhook_digiflazz',
                ['reason' => 'Otomatis dijadwalkan refund karena gagal provider via webhook']
            );
            $this->markOrderOutboxCompleted((int) $order['id']);
        }

        return ['success' => true, 'status' => $providerStatus, 'message' => 'Callback processed'];
    }

    /**
     * Mark pending fulfillment outbox job as completed for an order.
     */
    protected function markOrderOutboxCompleted(int $orderId): void
    {
        $outboxJobModel = new \App\Models\OutboxJobModel();
        $pendingJob = $outboxJobModel
            ->where('order_id', $orderId)
            ->where('job_type', 'fulfillment')
            ->where('status !=', 'completed')
            ->first();

        if ($pendingJob) {
            $outboxJobModel->markCompleted((int) $pendingJob['id']);
        }
    }
}
