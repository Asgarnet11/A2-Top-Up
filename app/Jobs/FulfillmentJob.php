<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\FulfillmentService;
use CodeIgniter\Queue\BaseJob;
use Throwable;

class FulfillmentJob extends BaseJob
{
    /**
     * Retry job after X seconds on failure
     */
    protected int $retryAfter = 30;

    /**
     * Max number of tries
     */
    protected int $tries = 3;

    public function process(): bool
    {
        $orderId = $this->data['order_id'] ?? null;
        if (empty($orderId)) {
            log_message('error', '[FulfillmentJob] Empty order_id in job data.');
            return false;
        }

        try {
            $service = new FulfillmentService();
            $service->fulfill($orderId);
            return true;
        } catch (Throwable $e) {
            log_message('error', sprintf('[FulfillmentJob] Job processing error for Order #%s: %s', $orderId, $e->getMessage()));
            throw $e; // Allow queue worker to handle retry policy
        }
    }
}

