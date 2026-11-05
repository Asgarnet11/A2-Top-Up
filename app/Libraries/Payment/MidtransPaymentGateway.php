<?php

declare(strict_types=1);

namespace App\Libraries\Payment;

class MidtransPaymentGateway implements PaymentGatewayInterface
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $snapApiUrl;

    public function __construct(?string $serverKey = null, ?string $clientKey = null, ?bool $isProduction = null)
    {
        $this->serverKey    = $serverKey ?? (string) env('MIDTRANS_SERVER_KEY', '');
        $this->clientKey    = $clientKey ?? (string) env('MIDTRANS_CLIENT_KEY', '');
        $this->isProduction = $isProduction ?? filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);

        $this->snapApiUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function createTransaction(array $params): array
    {
        $payload = [
            'transaction_details' => [
                'order_id'     => $params['order_id'],
                'gross_amount' => (int) round($params['amount']),
            ],
            'customer_details' => [
                'first_name' => $params['customer']['name'] ?? 'Pembeli A2 Topup',
                'email'      => $params['customer']['email'] ?? 'customer@example.com',
                'phone'      => $params['customer']['phone'] ?? '08120000000',
            ],
            'item_details' => [
                [
                    'id'       => (string) ($params['item']['id'] ?? 'ITEM-1'),
                    'price'    => (int) round($params['item']['price']),
                    'quantity' => (int) ($params['item']['quantity'] ?? 1),
                    'name'     => (string) ($params['item']['name'] ?? 'Top Up Game'),
                ],
            ],
            'credit_card' => [
                'secure' => true,
            ],
        ];

        $client = service('curlrequest');
        try {
            $response = $client->request('POST', $this->snapApiUrl, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'json'        => $payload,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];

            if ($response->getStatusCode() === 201 && !empty($body['token'])) {
                return [
                    'success'      => true,
                    'token'        => $body['token'],
                    'redirect_url' => $body['redirect_url'] ?? null,
                    'reference_id' => null,
                    'raw'          => $body,
                ];
            }

            return [
                'success'      => false,
                'token'        => null,
                'redirect_url' => null,
                'reference_id' => null,
                'raw'          => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[MidtransPaymentGateway] createTransaction exception: ' . $e->getMessage());
            return [
                'success'      => false,
                'token'        => null,
                'redirect_url' => null,
                'reference_id' => null,
                'raw'          => ['error' => $e->getMessage()],
            ];
        }
    }

    public function verifyNotification(array $payload): array
    {
        $orderId           = (string) ($payload['order_id'] ?? '');
        $statusCode        = (string) ($payload['status_code'] ?? '');
        $grossAmount       = (string) ($payload['gross_amount'] ?? '');
        $receivedSignature = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');

        // Fail-closed: if server key is empty or signature is missing, reject immediately
        if (trim($this->serverKey) === '' || trim($receivedSignature) === '') {
            return [
                'is_valid' => false,
                'order_id' => $orderId,
                'status'   => $transactionStatus,
                'amount'   => (float) $grossAmount,
                'message'  => 'Fail-closed: Missing Server Key or Signature Key',
                'raw'      => $payload,
            ];
        }

        // Expected signature: SHA512(order_id + status_code + gross_amount + ServerKey)
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        $isValid = hash_equals($expectedSignature, $receivedSignature);

        return [
            'is_valid' => $isValid,
            'order_id' => $orderId,
            'status'   => $transactionStatus,
            'amount'   => (float) $grossAmount,
            'message'  => $isValid ? 'Signature valid' : 'Signature verification failed',
            'raw'      => $payload,
        ];
    }

    public function checkStatus(string $orderId): array
    {
        $statusUrl = ($this->isProduction
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/') . $orderId . '/status';

        $client = service('curlrequest');
        try {
            $response = $client->request('GET', $statusUrl, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];
            $status = (string) ($body['transaction_status'] ?? 'unknown');
            $paid = in_array($status, ['settlement', 'capture'], true);

            return [
                'success' => $response->getStatusCode() === 200,
                'status'  => $status,
                'paid'    => $paid,
                'amount'  => (float) ($body['gross_amount'] ?? 0),
                'raw'     => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[MidtransPaymentGateway] checkStatus exception: ' . $e->getMessage());
            return [
                'success' => false,
                'status'  => 'error',
                'paid'    => false,
                'amount'  => 0,
                'raw'     => ['error' => $e->getMessage()],
            ];
        }
    }
}

