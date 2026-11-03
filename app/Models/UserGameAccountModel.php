<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UserGameAccountModel extends Model
{
    protected $table            = 'user_game_accounts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'game_id',
        'customer_no',
        'zone_id',
        'nickname',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get user saved accounts with game details.
     */
    public function getUserAccounts(int $userId): array
    {
        return $this->select('user_game_accounts.*, games.name as game_name, games.slug as game_slug, games.has_zone')
            ->join('games', 'games.id = user_game_accounts.game_id')
            ->where('user_game_accounts.user_id', $userId)
            ->orderBy('user_game_accounts.id', 'DESC')
            ->findAll();
    }

    /**
     * Get saved accounts for a specific user and game.
     */
    public function getUserAccountsForGame(int $userId, int $gameId): array
    {
        return $this->where('user_id', $userId)
            ->where('game_id', $gameId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
