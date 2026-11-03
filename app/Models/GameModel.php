<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class GameModel extends Model
{
    protected $table            = 'games';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'category',
        'publisher',
        'image',
        'rules_regex',
        'has_zone',
        'zone_label',
        'user_id_label',
        'instructions',
        'status',
        'is_popular',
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
     * Get active games ordered by sort_order.
     */
    public function getActiveGames(?string $category = null, ?string $search = null): array
    {
        $builder = $this->where('status', 'active');

        if ($category !== null && $category !== '' && $category !== 'all') {
            $builder->where('category', $category);
        }

        if ($search !== null && $search !== '') {
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('publisher', $search)
                ->groupEnd();
        }

        return $builder->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get popular games for landing page.
     */
    public function getPopularGames(int $limit = 8): array
    {
        return $this->where('status', 'active')
            ->where('is_popular', 1)
            ->orderBy('sort_order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Find active game by slug.
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('status', 'active')
            ->where('slug', $slug)
            ->first();
    }
}

