<?php

declare(strict_types=1);

namespace App\Services;

use Config\Database;

class AdminAuthService
{
    /**
     * Verify whether an admin's password is correct (for sensitive action re-confirmation).
     */
    public function verifyPassword(int $userId, string $password): bool
    {
        if (empty($password)) {
            return false;
        }

        $db = Database::connect();
        $identity = $db->table('auth_identities')
            ->where('user_id', $userId)
            ->where('type', 'email_password')
            ->get()
            ->getRowArray();

        if (! $identity || empty($identity['secret2'])) {
            return false;
        }

        return password_verify($password, (string) $identity['secret2']);
    }

    /**
     * Get user's configured TOTP secret from auth_identities.
     */
    public function getTotpSecret(int $userId): ?string
    {
        $db = Database::connect();
        $identity = $db->table('auth_identities')
            ->where('user_id', $userId)
            ->where('type', 'totp')
            ->get()
            ->getRowArray();

        return $identity ? (string) $identity['secret'] : null;
    }

    /**
     * Store or update user's TOTP secret in auth_identities.
     */
    public function setTotpSecret(int $userId, string $secret): void
    {
        $db = Database::connect();
        $existing = $db->table('auth_identities')
            ->where('user_id', $userId)
            ->where('type', 'totp')
            ->get()
            ->getRowArray();

        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $db->table('auth_identities')
                ->where('id', $existing['id'])
                ->update([
                    'secret'     => $secret,
                    'updated_at' => $now,
                ]);
        } else {
            $db->table('auth_identities')->insert([
                'user_id'    => $userId,
                'type'       => 'totp',
                'name'       => 'totp_secret',
                'secret'     => $secret,
                'secret2'    => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Mask customer contact (phone or email) for privacy.
     * E.g. 08123456789 -> 0812****789
     * E.g. customer@example.com -> cu****@example.com
     */
    public function maskContact(?string $contact): string
    {
        if (empty($contact)) {
            return '-';
        }

        $contact = trim($contact);

        if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            $parts = explode('@', $contact);
            $name = $parts[0];
            $domain = $parts[1] ?? '';
            $maskedName = substr($name, 0, 2) . str_repeat('*', max(3, strlen($name) - 2));
            return $maskedName . '@' . $domain;
        }

        $len = strlen($contact);
        if ($len >= 8) {
            return substr($contact, 0, 4) . '****' . substr($contact, -3);
        }
        if ($len >= 4) {
            return substr($contact, 0, 2) . '****' . substr($contact, -1);
        }

        return '****';
    }
}

