<?php

declare(strict_types=1);

namespace App\Libraries\Payment;

class FakePaymentGateway implements PaymentGatewayInterface
{
    /**
     * Simulation mode: 'auto', 'success', 'pending', 'fail'
     */
    protected string $simulationMode = 'auto';

    public function setSimulationMode(string $mode): self
    {
        $this->simulationMode = $mode;
        return $this;
    }

    public function createTransaction(array $params): array
    {
        $orderId = (string) ($params['order_id'] ?? 'INV-' . bin2hex(random_bytes(6)));
        $amount = (float) ($params['amount'] ?? 0);

        // Simulation based on order_id suffix or explicit mode
        if ($this->simulationMode === 'fail' || str_contains($orderId, 'FAIL')) {
            return [
                'success'      => false,
                'token'        => null,
                'redirect_url' => null,
                'reference_id' => null,
                'raw'          => [
                    'status_code'    => '400',
                    'status_message' => 'Simulated Payment Gateway Error: Transaction rejected.',
                ],
            ];
        }

        $fakeToken = 'fake-snap-token-' . bin2hex(random_bytes(8));
        $fakeRedirectUrl = 'http://a2-topup.test/fake-payment/' . $orderId . '?token=' . $fakeToken;

        return [
            'success'      => true,
            'token'        => $fakeToken,
            'redirect_url' => $fakeRedirectUrl,
            'reference_id' => 'GATEWAY-REF-' . strtoupper(bin2hex(random_bytes(5))),
            'raw'          => [
                'status_code'    => '201',
                'status_message' => 'Success, transaction token created.',
                'token'          => $fakeToken,
                'redirect_url'   => $fakeRedirectUrl,
            ],
        ];
    }

    public function verifyNotification(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '200');
        $grossAmount = (float) ($payload['gross_amount'] ?? 0);
        $transactionStatus = (string) ($payload['transaction_status'] ?? 'settlement');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        // Test signature: in fake mode, if signature_key is explicitly 'invalid-signature', reject it
        if ($signatureKey === 'invalid-signature') {
            return [
                'is_valid' => false,
                'order_id' => $orderId,
                'status'   => $transactionStatus,
                'amount'   => $grossAmount,
                'message'  => 'Invalid fake signature',
                'raw'      => $payload,
            ];
        }

        return [
            'is_valid' => true,
            'order_id' => $orderId,
            'status'   => $transactionStatus,
            'amount'   => $grossAmount,
            'message'  => 'Verified fake notification',
            'raw'      => $payload,
        ];
    }

    public function checkStatus(string $orderId): array
    {
        $cache = service('cache');
        $key = 'fake_payment_status_' . $orderId;
        $status = $cache->get($key);

        if ($status === null) {
            if (str_contains($orderId, 'PEND')) {
                // First check is pending, store so next check is settlement
                $cache->save($key, 'settlement', 300);
                return [
                    'success' => true,
                    'status'  => 'pending',
                    'paid'    => false,
                    'amount'  => 0,
                    'raw'     => ['status' => 'pending'],
                ];
            }

            if (str_contains($orderId, 'FAIL')) {
                return [
                    'success' => true,
                    'status'  => 'deny',
                    'paid'    => false,
                    'amount'  => 0,
                    'raw'     => ['status' => 'deny'],
                ];
            }

            $status = 'settlement';
        }

        return [
            'success' => true,
            'status'  => (string) $status,
            'paid'    => in_array($status, ['settlement', 'capture'], true),
            'amount'  => 0,
            'raw'     => ['status' => $status],
        ];
    }
}

