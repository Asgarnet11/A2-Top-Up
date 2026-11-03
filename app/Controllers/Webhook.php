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
     * Midtrans HTTP notification webhook endpoint.
     * POST /webhook/midtrans
     */
    public function midtrans(): ResponseInterface
    {
        $rawBody = (string) $this->request->getBody();
        $payload = json_decode($rawBody, true) ?? [];
        $ipAddress = $this->request->getIPAddress();

        $paymentService = new PaymentService();
        $result = $paymentService->handleWebhook($payload, $rawBody, $ipAddress);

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
        $payload = json_decode($rawBody, true) ?? [];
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

        $eventId = (int) $webhookEventModel->insert([
            'source'        => 'digiflazz',
            'event_type'    => (string) ($payload['data']['status'] ?? 'unknown'),
            'payload'       => $rawBody,
            'signature'     => $signature,
            'is_valid'      => $isValidSignature ? 1 : 0,
            'is_processed'  => 0,
            'error_message' => $isValidSignature ? null : 'Invalid Digiflazz HMAC signature',
            'hash'          => $eventHash,
            'ip_address'    => $ipAddress,
        ]);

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

