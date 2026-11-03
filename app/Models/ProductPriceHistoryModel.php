<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProductPriceHistoryModel extends Model
{
    protected $table            = 'product_price_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'old_base_price',
        'new_base_price',
        'old_sell_price',
        'new_sell_price',
        'change_reason',
        'created_at',
    ];

    protected $useTimestamps = false;
}

