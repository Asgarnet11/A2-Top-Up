<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PromoRedemptionModel extends Model
{
    protected $table            = 'promo_redemptions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'promo_id',
        'contact_hash',
        'order_id',
        'discount_amount',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Hash contact normalized with HMAC-SHA256 using key from .env.
     */
    public static function hashContact(string $contact): string
    {
        $normalized = strtolower(trim($contact));
        // Remove spaces, hyphens, and non-alphanumeric characters
        $clean = preg_replace('/[^a-z0-9]/', '', $normalized) ?? $normalized;
        $envKey = (string) (env('encryption.key') ?: env('APP_KEY', 'default_fallback_secret_key_change_in_env'));
        if (str_starts_with($envKey, 'hex2bin:')) {
            $rawKey = hex2bin(substr($envKey, 8)) ?: substr($envKey, 8);
        } else {
            $rawKey = $envKey;
        }
        return hash_hmac('sha256', $clean, $rawKey);
    }

    /**
     * Check if contact already redeemed this promo.
     */
    public function hasRedeemed(int $promoId, string $contact): bool
    {
        $hash = self::hashContact($contact);
        return $this->where('promo_id', $promoId)
            ->where('contact_hash', $hash)
            ->countAllResults() > 0;
    }

    /**
     * Attempt atomic redemption insertion.
     * Returns true on success, false on duplicate key collision (preventing abuse).
     */
    public function attemptRedemption(int $promoId, string $contact, float $discountAmount, ?int $orderId = null): bool
    {
        $hash = self::hashContact($contact);
        try {
            return (bool) $this->insert([
                'promo_id'        => $promoId,
                'contact_hash'    => $hash,
                'order_id'        => $orderId,
                'discount_amount' => $discountAmount,
                'created_at'      => date('Y-m-d H:i:s'),
            ], false);
        } catch (\Throwable $e) {
            // Duplicate entry key collision caught
            return false;
        }
    }
}

