<?php

declare(strict_types=1);

namespace App\Libraries\Provider;

class ProviderFactory
{
    protected static ?ProviderInterface $instance = null;

    public static function create(?string $driver = null): ProviderInterface
    {
        $driver = $driver ?? (string) env('PROVIDER_DRIVER', 'fake');

        return match (strtolower($driver)) {
            'digiflazz' => new DigiflazzProvider(),
            default     => new FakeProvider(),
        };
    }

    public static function setInstance(?ProviderInterface $instance): void
    {
        self::$instance = $instance;
    }

    public static function getInstance(): ProviderInterface
    {
        if (self::$instance === null) {
            self::$instance = self::create();
        }

        return self::$instance;
    }
}

