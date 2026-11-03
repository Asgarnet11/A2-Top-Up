<?php

declare(strict_types=1);

namespace App\Libraries\Payment;

interface PaymentGatewayInterface
{
    /**
     * Create a payment charge or Snap token for an order.
     *
     * @param array{
     *     order_id: string,
     *     amount: int|float,
     *     customer: array{name?: string, email?: string, phone?: string},
     *     item: array{id: string|int, name: string, price: int|float, quantity: int}
     * } $params
     * @return array{
     *     success: bool,
     *     token: string|null,
     *     redirect_url: string|null,
     *     reference_id: string|null,
     *     raw: array
     * }
     */
    public function createTransaction(array $params): array;

    /**
     * Verify incoming webhook notification from the payment gateway.
     *
     * @param array $payload Raw webhook POST body decoded
     * @return array{
     *     is_valid: bool,
     *     order_id: string,
     *     status: string,
     *     amount: float,
     *     message: string|null,
     *     raw: array
     * }
     */
    public function verifyNotification(array $payload): array;

    /**
     * Recheck order payment status directly from the gateway API.
     *
     * @param string $orderId
     * @return array{
     *     success: bool,
     *     status: string,
     *     paid: bool,
     *     amount: float,
     *     raw: array
     * }
     */
    public function checkStatus(string $orderId): array;
}

