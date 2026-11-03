<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table            = 'banners';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'subtitle',
        'image',
        'target_url',
        'position',
        'badge',
        'is_active',
        'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';

    public function getActiveBanners(string $position = 'hero'): array
    {
        return $this->where('is_active', 1)
            ->where('position', $position)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }
}

