<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProviderTransactionModel extends Model
{
    protected $table            = 'provider_transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'provider',
        'ref_id',
        'buyer_sku_code',
        'customer_no',
        'request_payload',
        'response_payload',
        'rc',
        'status',
        'sn',
        'price',
        'message',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByRefId(string $refId): ?array
    {
        return $this->where('ref_id', $refId)->first();
    }

    public function findByOrderId(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->orderBy('id', 'DESC')->first();
    }
}

