<?php

declare(strict_types=1);

namespace App\Libraries\Provider;

interface ProviderInterface
{
    /**
     * Check current provider deposit balance.
     *
     * @return array{
     *     success: bool,
     *     balance: float,
     *     message: string|null,
     *     raw: array
     * }
     */
    public function checkBalance(): array;

    /**
     * Fetch prepaid price list / product catalog from provider.
     *
     * @return array{
     *     success: bool,
     *     products: list<array>,
     *     message: string|null,
     *     raw: array
     * }
     */
    public function getPriceList(): array;

    /**
     * Execute a top up transaction with provider.
     *
     * @param string $sku Digiflazz buyer_sku_code
     * @param string $customerNo Target game user ID
     * @param string $refId Unique internal reference ID (invoice_no)
     * @param string|null $zoneId Optional server/zone ID
     * @return array{
     *     success: bool,
     *     status: string, // 'Sukses', 'Pending', 'Gagal'
     *     ref_id: string,
     *     rc: string,
     *     sn: string|null,
     *     message: string,
     *     price: float,
     *     raw: array
     * }
     */
    public function order(string $sku, string $customerNo, string $refId, ?string $zoneId = null): array;

    /**
     * Recheck transaction status with the SAME ref_id.
     *
     * @param string $refId
     * @return array{
     *     success: bool,
     *     status: string, // 'Sukses', 'Pending', 'Gagal'
     *     ref_id: string,
     *     rc: string,
     *     sn: string|null,
     *     message: string,
     *     raw: array
     * }
     */
    public function checkStatus(string $refId): array;

    /**
     * Verify incoming webhook notification from provider.
     *
     * @param string $rawPayload
     * @param string $signature
     * @return bool
     */
    public function verifyWebhook(string $rawPayload, string $signature): bool;
}

