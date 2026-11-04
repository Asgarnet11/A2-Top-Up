<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PopupModel extends Model
{
    protected $table            = 'popups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'image_desktop',
        'image_mobile',
        'alt_text',
        'target_url',
        'button_text',
        'start_at',
        'end_at',
        'is_active',
        'priority',
        'show_on',
        'frequency',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Get the single highest-priority active promotional popup applicable to the given route.
     * Strictly blocked on checkout, order status, and dashboard routes.
     */
    public function getActivePopupForRoute(string $route): ?array
    {
        $normalizedRoute = '/' . ltrim($route, '/');
        if ($normalizedRoute !== '/' && str_ends_with($normalizedRoute, '/')) {
            $normalizedRoute = rtrim($normalizedRoute, '/');
        }

        // Strictly disallowed routes: checkout, order status, user dashboard, admin cp, auth
        $disallowedPrefixes = ['/checkout', '/order', '/dashboard', '/admin-cp', '/login', '/register', '/simulator'];
        foreach ($disallowedPrefixes as $prefix) {
            if ($normalizedRoute === $prefix || str_starts_with($normalizedRoute, $prefix . '/')) {
                return null;
            }
        }

        $now = date('Y-m-d H:i:s');
        $popups = $this->where('is_active', 1)
            ->groupStart()
                ->where('start_at IS NULL')
                ->orWhere('start_at <=', $now)
            ->groupEnd()
            ->groupStart()
                ->where('end_at IS NULL')
                ->orWhere('end_at >=', $now)
            ->groupEnd()
            ->orderBy('priority', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($popups as $popup) {
            $showOn = json_decode((string) ($popup['show_on'] ?? '[]'), true) ?: ['/', '/game'];
            foreach ($showOn as $allowedPattern) {
                $allowed = '/' . ltrim(trim((string) $allowedPattern), '/');
                if ($allowed === $normalizedRoute || ($allowed !== '/' && str_starts_with($normalizedRoute, $allowed))) {
                    return $popup;
                }
            }
        }

        return null;
    }
}

