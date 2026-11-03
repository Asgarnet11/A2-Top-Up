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
     * Get active games ordered by sort_order with min_price and promo_count.
     */
    public function getActiveGames(?string $category = null, ?string $search = null): array
    {
        $builder = $this->select('games.*, (SELECT MIN(products.sell_price) FROM products WHERE products.game_id = games.id AND products.status = "active") AS min_price, (SELECT COUNT(products.id) FROM products WHERE products.game_id = games.id AND products.is_promo = 1 AND products.status = "active") AS promo_count')
            ->where('games.status', 'active');

        if ($category !== null && $category !== '' && $category !== 'all') {
            $builder->where('games.category', $category);
        }

        if ($search !== null && $search !== '') {
            $builder->groupStart()
                ->like('games.name', $search)
                ->orLike('games.publisher', $search)
                ->groupEnd();
        }

        return $builder->orderBy('games.sort_order', 'ASC')
            ->orderBy('games.name', 'ASC')
            ->findAll();
    }

    /**
     * Get popular games for landing page with min_price.
     */
    public function getPopularGames(int $limit = 8): array
    {
        return $this->select('games.*, (SELECT MIN(products.sell_price) FROM products WHERE products.game_id = games.id AND products.status = "active") AS min_price, (SELECT COUNT(products.id) FROM products WHERE products.game_id = games.id AND products.is_promo = 1 AND products.status = "active") AS promo_count')
            ->where('games.status', 'active')
            ->where('games.is_popular', 1)
            ->orderBy('games.sort_order', 'ASC')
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

