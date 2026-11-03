<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table            = 'order_status_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'previous_status',
        'new_status',
        'source',
        'payload',
        'ip_address',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Get logs for an order ordered chronologically.
     */
    public function getLogsForOrder(int $orderId): array
    {
        return $this->where('order_id', $orderId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}

