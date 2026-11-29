<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Provider\ProviderFactory;
use App\Models\WebhookEventModel;
use App\Services\FulfillmentService;
use App\Services\PaymentService;
use CodeIgniter\HTTP\ResponseInterface;

class Webhook extends BaseController
{
    /**
     * Webhook status / info endpoint for GET requests.
     * GET /webhook/midtrans, GET /webhook/digiflazz
     */
    public function info(): ResponseInterface
    {
        return $this->response->setStatusCode(200)->setJSON([
            'status'  => 'ok',
            'message' => 'Endpoint webhook aktif dan siap menerima HTTP POST callback.',
            'time'    => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Midtrans HTTP notification webhook endpoint.
     * POST /webhook/midtrans
     */
    public function midtrans(): ResponseInterface
    {
        $rawBody = (string) $this->request->getBody();
        $payload = [];

        if ($rawBody !== '' && json_validate($rawBody)) {
            $payload = json_decode($rawBody, true) ?? [];
        } else {
            // Handle form urlencoded (e.g., from browser simulator form)
            $post = $this->request->getPost();
            if (! empty($post)) {
                $payload = $post;
            } elseif ($rawBody !== '') {
                parse_str($rawBody, $parsed);
                if (! empty($parsed)) {
                    $payload = $parsed;
                }
            }
        }

        if (! is_array($payload) || empty($payload)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Payload webhook kosong atau format tidak valid.',
            ]);
        }

        $rawJson = ($rawBody !== '' && json_validate($rawBody))
            ? $rawBody
            : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $ipAddress = $this->request->getIPAddress();

        $paymentService = new PaymentService();
        $result = $paymentService->handleWebhook($payload, $rawJson, $ipAddress);

        return $this->response
            ->setStatusCode($result['status'])
            ->setJSON($result['body']);
    }

    /**
     * Digiflazz callback webhook endpoint.
     * POST /webhook/digiflazz
     */
    public function digiflazz(): ResponseInterface
    {
        $rawBody = (string) $this->request->getBody();
        if ($rawBody === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Payload webhook Digiflazz kosong.',
            ]);
        }

        $payload = json_validate($rawBody) ? (json_decode($rawBody, true) ?? []) : [];
        $signature = (string) ($this->request->getHeaderLine('X-Hub-Signature') ?: $this->request->getHeaderLine('X-Digiflazz-Delivery'));
        $ipAddress = $this->request->getIPAddress();

        $eventHash = hash('sha256', $rawBody);
        $webhookEventModel = new WebhookEventModel();

        // Check duplicate event hash
        $existing = $webhookEventModel->findByHash($eventHash);
        if ($existing !== null && (bool) $existing['is_processed']) {
            return $this->response->setStatusCode(200)->setJSON([
                'status'  => 'ok',
                'message' => 'Duplicate Digiflazz event ignored.',
            ]);
        }

        $provider = ProviderFactory::create();
        $isValidSignature = $provider->verifyWebhook($rawBody, $signature);

        $rawJson = json_validate($rawBody)
            ? $rawBody
            : json_encode($payload ?: ['raw' => $rawBody], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($existing !== null) {
            $eventId = (int) $existing['id'];
            $webhookEventModel->update($eventId, [
                'is_valid'      => $isValidSignature ? 1 : 0,
                'error_message' => $isValidSignature ? null : 'Invalid Digiflazz HMAC signature',
                'ip_address'    => $ipAddress,
            ]);
        } else {
            try {
                $eventId = (int) $webhookEventModel->insert([
                    'source'        => 'digiflazz',
                    'event_type'    => (string) ($payload['data']['status'] ?? 'unknown'),
                    'payload'       => $rawJson,
                    'signature'     => $signature,
                    'is_valid'      => $isValidSignature ? 1 : 0,
                    'is_processed'  => 0,
                    'error_message' => $isValidSignature ? null : 'Invalid Digiflazz HMAC signature',
                    'hash'          => $eventHash,
                    'ip_address'    => $ipAddress,
                ]);
            } catch (\Throwable $e) {
                if ($webhookEventModel->findByHash($eventHash) !== null) {
                    return $this->response->setStatusCode(200)->setJSON([
                        'status'  => 'ok',
                        'message' => 'Duplicate Digiflazz event ignored.',
                    ]);
                }
                throw $e;
            }
        }

        if (!$isValidSignature) {
            log_message('critical', sprintf('[Webhook::digiflazz] Invalid webhook signature from IP %s.', $ipAddress));
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid signature.',
            ]);
        }

        $callbackData = $payload['data'] ?? $payload;
        $fulfillmentService = new FulfillmentService(provider: $provider);
        $fulfillmentService->handleWebhookCallback($callbackData);

        $webhookEventModel->update($eventId, ['is_processed' => 1]);

        return $this->response->setStatusCode(200)->setJSON([
            'status'  => 'ok',
            'message' => 'Callback processed.',
        ]);
    }
}

