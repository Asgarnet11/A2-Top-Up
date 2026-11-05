<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PromoModel extends Model
{
    protected $table            = 'promos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'title',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'quota_total',
        'quota_remaining',
        'is_active',
        'start_at',
        'end_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Find active promo by code.
     */
    public function findActiveByCode(string $code): ?array
    {
        $now = date('Y-m-d H:i:s');
        return $this->where('code', strtoupper(trim($code)))
            ->where('is_active', 1)
            ->where('quota_remaining >', 0)
            ->groupStart()
                ->where('start_at <=', $now)
                ->orWhere('start_at IS NULL')
            ->groupEnd()
            ->groupStart()
                ->where('end_at >=', $now)
                ->orWhere('end_at IS NULL')
            ->groupEnd()
            ->first();
    }

    /**
     * Atomic quota decrement (prevents race condition).
     * Returns true ONLY if quota was successfully decremented.
     */
    public function decrementQuota(int $promoId): bool
    {
        $db = $this->db;
        $db->query(
            'UPDATE promos SET quota_remaining = quota_remaining - 1, updated_at = ? WHERE id = ? AND quota_remaining > 0',
            [date('Y-m-d H:i:s'), $promoId]
        );
        return $db->affectedRows() === 1;
    }
}

