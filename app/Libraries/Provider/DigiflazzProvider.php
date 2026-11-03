<?php

declare(strict_types=1);

namespace App\Libraries\Provider;

class DigiflazzProvider implements ProviderInterface
{
    protected string $username;
    protected string $apiKey;
    protected string $webhookSecret;
    protected bool $isProduction;
    protected string $endpoint;

    public function __construct(
        ?string $username = null,
        ?string $apiKey = null,
        ?string $webhookSecret = null,
        ?bool $isProduction = null,
        ?string $endpoint = null
    ) {
        $this->username      = $username ?? (string) env('DIGIFLAZZ_USERNAME', '');
        $this->apiKey        = $apiKey ?? (string) env('DIGIFLAZZ_KEY', '');
        $this->webhookSecret = $webhookSecret ?? (string) env('DIGIFLAZZ_WEBHOOK_SECRET', '');
        $this->isProduction  = $isProduction ?? filter_var(env('DIGIFLAZZ_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
        $this->endpoint      = $endpoint ?? (string) env('DIGIFLAZZ_ENDPOINT', 'https://api.digiflazz.com/v1');
    }

    public function checkBalance(): array
    {
        $sign = md5($this->username . $this->apiKey . 'depo');
        $payload = [
            'cmd'      => 'deposit',
            'username' => $this->username,
            'sign'     => $sign,
        ];

        $client = service('curlrequest');
        try {
            $response = $client->request('POST', $this->endpoint . '/cek-saldo', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'json'        => $payload,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];
            $deposit = (float) ($body['data']['deposit'] ?? 0);

            return [
                'success' => $response->getStatusCode() === 200 && isset($body['data']['deposit']),
                'balance' => $deposit,
                'message' => $body['data']['message'] ?? null,
                'raw'     => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[DigiflazzProvider] checkBalance exception: ' . $e->getMessage());
            return [
                'success' => false,
                'balance' => 0.0,
                'message' => $e->getMessage(),
                'raw'     => ['error' => $e->getMessage()],
            ];
        }
    }

    public function getPriceList(): array
    {
        $sign = md5($this->username . $this->apiKey . 'pricelist');
        $payload = [
            'cmd'      => 'prepaid',
            'username' => $this->username,
            'sign'     => $sign,
        ];

        $client = service('curlrequest');
        try {
            $response = $client->request('POST', $this->endpoint . '/price-list', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'json'        => $payload,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];
            $products = (array) ($body['data'] ?? []);

            return [
                'success'  => $response->getStatusCode() === 200 && !empty($products),
                'products' => $products,
                'message'  => null,
                'raw'      => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[DigiflazzProvider] getPriceList exception: ' . $e->getMessage());
            return [
                'success'  => false,
                'products' => [],
                'message'  => $e->getMessage(),
                'raw'      => ['error' => $e->getMessage()],
            ];
        }
    }

    public function order(string $sku, string $customerNo, string $refId, ?string $zoneId = null): array
    {
        $targetCustomer = $zoneId !== null && $zoneId !== '' ? $customerNo . $zoneId : $customerNo;
        $sign = md5($this->username . $this->apiKey . $refId);

        $payload = [
            'username'       => $this->username,
            'buyer_sku_code' => $sku,
            'customer_no'    => $targetCustomer,
            'ref_id'         => $refId,
            'sign'           => $sign,
            'testing'        => !$this->isProduction,
        ];

        $client = service('curlrequest');
        try {
            $response = $client->request('POST', $this->endpoint . '/transaction', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'json'        => $payload,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];
            $data = $body['data'] ?? [];

            $status = (string) ($data['status'] ?? 'Gagal');
            $rc     = (string) ($data['rc'] ?? '99');
            $sn     = !empty($data['sn']) ? (string) $data['sn'] : null;
            $msg    = (string) ($data['message'] ?? 'Respons tidak dikenal dari provider');
            $price  = (float) ($data['price'] ?? 0);

            return [
                'success' => $status === 'Sukses' || $status === 'Pending',
                'status'  => $status,
                'ref_id'  => $refId,
                'rc'      => $rc,
                'sn'      => $sn,
                'message' => $msg,
                'price'   => $price,
                'raw'     => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[DigiflazzProvider] order exception: ' . $e->getMessage());
            return [
                'success' => false,
                'status'  => 'Gagal',
                'ref_id'  => $refId,
                'rc'      => '99',
                'sn'      => null,
                'message' => 'Kesalahan koneksi provider: ' . $e->getMessage(),
                'price'   => 0,
                'raw'     => ['error' => $e->getMessage()],
            ];
        }
    }

    public function checkStatus(string $refId): array
    {
        $sign = md5($this->username . $this->apiKey . $refId);

        $payload = [
            'username' => $this->username,
            'ref_id'   => $refId,
            'sign'     => $sign,
        ];

        $client = service('curlrequest');
        try {
            $response = $client->request('POST', $this->endpoint . '/transaction', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'json'        => $payload,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true) ?? [];
            $data = $body['data'] ?? [];

            $status = (string) ($data['status'] ?? 'Gagal');
            $rc     = (string) ($data['rc'] ?? '99');
            $sn     = !empty($data['sn']) ? (string) $data['sn'] : null;
            $msg    = (string) ($data['message'] ?? '');

            return [
                'success' => $status === 'Sukses' || $status === 'Pending',
                'status'  => $status,
                'ref_id'  => $refId,
                'rc'      => $rc,
                'sn'      => $sn,
                'message' => $msg,
                'raw'     => $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[DigiflazzProvider] checkStatus exception: ' . $e->getMessage());
            return [
                'success' => false,
                'status'  => 'Gagal',
                'ref_id'  => $refId,
                'rc'      => '99',
                'sn'      => null,
                'message' => 'Kesalahan koneksi status: ' . $e->getMessage(),
                'raw'     => ['error' => $e->getMessage()],
            ];
        }
    }

    public function verifyWebhook(string $rawPayload, string $signature): bool
    {
        if (empty($this->webhookSecret) || empty($signature)) {
            return false;
        }

        // Digiflazz uses HMAC-SHA1 prefixed with 'sha1='
        $cleanSignature = str_starts_with($signature, 'sha1=')
            ? substr($signature, 5)
            : $signature;

        $expected = hash_hmac('sha1', $rawPayload, $this->webhookSecret);

        return hash_equals($expected, $cleanSignature);
    }
}

