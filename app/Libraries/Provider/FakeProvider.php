<?php

declare(strict_types=1);

namespace App\Libraries\Provider;

class FakeProvider implements ProviderInterface
{
    protected float $fakeBalance = 15_000_000.00;
    protected string $simulationMode = 'auto';

    public function setSimulationMode(string $mode): self
    {
        $this->simulationMode = $mode;
        return $this;
    }

    public function setBalance(float $balance): self
    {
        $this->fakeBalance = $balance;
        service('cache')->save('fake_provider_balance', $balance, 3600);
        return $this;
    }

    public function checkBalance(): array
    {
        $cached = service('cache')->get('fake_provider_balance');
        $balance = $cached !== null ? (float) $cached : $this->fakeBalance;

        return [
            'success' => true,
            'balance' => $balance,
            'message' => 'Simulated deposit balance inquiry successful.',
            'raw'     => [
                'data' => [
                    'deposit' => $balance,
                ],
            ],
        ];
    }

    public function getPriceList(): array
    {
        return [
            'success'  => true,
            'products' => [
                [
                    'product_name'   => 'Mobile Legends 86 Diamonds',
                    'category'       => 'Games',
                    'brand'          => 'MOBILE LEGENDS',
                    'type'           => 'Umum',
                    'seller_name'    => 'Digiflazz Fake Provider',
                    'price'          => 19500,
                    'buyer_sku_code' => 'ML_86',
                    'buyer_product_status' => true,
                    'seller_product_status' => true,
                    'unlimited_stock' => true,
                    'stock'          => 9999,
                    'multi'          => true,
                    'start_cut_off'  => '23:50',
                    'end_cut_off'    => '00:15',
                    'desc'           => '86 Diamonds Mobile Legends',
                ],
            ],
            'message'  => 'Success fetching fake price list',
            'raw'      => [],
        ];
    }

    public function order(string $sku, string $customerNo, string $refId, ?string $zoneId = null): array
    {
        $cache = service('cache');
        $stateKey = 'fake_provider_order_' . $refId;

        // Check simulation trigger: FAIL
        if ($this->simulationMode === 'fail' || str_contains($refId, 'FAIL') || $customerNo === '99999999') {
            $data = [
                'success' => false,
                'status'  => 'Gagal',
                'ref_id'  => $refId,
                'rc'      => '41',
                'sn'      => null,
                'message' => 'ID Pelanggan Tidak Ditemukan atau Format Salah',
                'price'   => 0,
                'raw'     => ['status' => 'Gagal', 'rc' => '41'],
            ];
            $cache->save($stateKey, $data, 3600);
            return $data;
        }

        // Check simulation trigger: PENDING lalu SUKSES
        if ($this->simulationMode === 'pending' || str_contains($refId, 'PEND') || $customerNo === '88888888') {
            $data = [
                'success' => true,
                'status'  => 'Pending',
                'ref_id'  => $refId,
                'rc'      => '03',
                'sn'      => null,
                'message' => 'Transaksi Sedang Diproses Provider',
                'price'   => 20000,
                'raw'     => ['status' => 'Pending', 'rc' => '03'],
            ];
            // Next time checkStatus is called, it will transition to Sukses
            $cache->save($stateKey, 'WILL_SUCCEED', 3600);
            return $data;
        }

        // Default: Sukses langsung
        $sn = 'FAKE-SN-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $data = [
            'success' => true,
            'status'  => 'Sukses',
            'ref_id'  => $refId,
            'rc'      => '00',
            'sn'      => $sn,
            'message' => 'Top Up Berhasil Diproses',
            'price'   => 20000,
            'raw'     => [
                'status' => 'Sukses',
                'rc'     => '00',
                'sn'     => $sn,
            ],
        ];
        $cache->save($stateKey, $data, 3600);

        return $data;
    }

    public function checkStatus(string $refId): array
    {
        $cache = service('cache');
        $stateKey = 'fake_provider_order_' . $refId;
        $saved = $cache->get($stateKey);

        if ($saved === 'WILL_SUCCEED') {
            $sn = 'FAKE-SN-PENDING-RESOLVED-' . date('YmdHis');
            $data = [
                'success' => true,
                'status'  => 'Sukses',
                'ref_id'  => $refId,
                'rc'      => '00',
                'sn'      => $sn,
                'message' => 'Top Up Berhasil Diproses Setelah Tertunda',
                'raw'     => [
                    'status' => 'Sukses',
                    'rc'     => '00',
                    'sn'     => $sn,
                ],
            ];
            $cache->save($stateKey, $data, 3600);
            return $data;
        }

        if (is_array($saved)) {
            return $saved;
        }

        // If not found in cache, default to Sukses
        $sn = 'FAKE-SN-RECHECK-' . date('YmdHis');
        return [
            'success' => true,
            'status'  => 'Sukses',
            'ref_id'  => $refId,
            'rc'      => '00',
            'sn'      => $sn,
            'message' => 'Top Up Berhasil',
            'raw'     => ['status' => 'Sukses', 'rc' => '00', 'sn' => $sn],
        ];
    }

    public function verifyWebhook(string $rawPayload, string $signature): bool
    {
        // For fake testing, invalid signature is triggered with specific string
        if ($signature === 'invalid-signature') {
            return false;
        }

        return true;
    }
}

