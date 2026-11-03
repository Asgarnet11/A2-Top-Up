<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'game_id',
        'name',
        'provider_sku',
        'base_price',
        'margin_type',
        'margin_value',
        'sell_price',
        'status',
        'is_promo',
        'badge',
        'sort_order',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Get active products for a specific game.
     */
    public function getActiveByGame(int $gameId): array
    {
        return $this->where('game_id', $gameId)
            ->where('status', 'active')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('sell_price', 'ASC')
            ->findAll();
    }
}

