<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'gateway',
        'gateway_ref',
        'method',
        'status',
        'amount',
        'fee',
        'snap_token',
        'snap_redirect_url',
        'payload',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByOrderId(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->orderBy('id', 'DESC')->first();
    }

    public function findByGatewayRef(string $ref): ?array
    {
        return $this->where('gateway_ref', $ref)->first();
    }
}

