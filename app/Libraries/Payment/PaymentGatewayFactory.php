<?php

declare(strict_types=1);

namespace App\Libraries\Payment;

class PaymentGatewayFactory
{
    protected static ?PaymentGatewayInterface $instance = null;

    public static function create(?string $driver = null): PaymentGatewayInterface
    {
        $driver = $driver ?? (string) env('PAYMENT_GATEWAY_DRIVER', 'fake');

        return match (strtolower($driver)) {
            'midtrans' => new MidtransPaymentGateway(),
            default    => new FakePaymentGateway(),
        };
    }

    public static function setInstance(?PaymentGatewayInterface $instance): void
    {
        self::$instance = $instance;
    }

    public static function getInstance(): PaymentGatewayInterface
    {
        if (self::$instance === null) {
            self::$instance = self::create();
        }

        return self::$instance;
    }
}

