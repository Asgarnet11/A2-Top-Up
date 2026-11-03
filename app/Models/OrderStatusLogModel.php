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
     * Record a status transition or administrative event.
     */
    public function log(
        int $orderId,
        string $previousStatus,
        string $newStatus,
        string $source,
        ?string $note = null,
        ?string $ipAddress = null
    ): int {
        return (int) $this->insert([
            'order_id'        => $orderId,
            'previous_status' => $previousStatus,
            'new_status'      => $newStatus,
            'source'          => $source,
            'payload'         => $note !== null ? json_encode(['note' => $note], JSON_UNESCAPED_UNICODE) : null,
            'ip_address'      => $ipAddress,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }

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

