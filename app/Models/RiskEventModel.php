<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class RiskEventModel extends Model
{
    protected $table            = 'risk_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'event_type',
        'ip_address',
        'contact_hash',
        'severity',
        'details',
        'action_taken',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Record a risk event.
     */
    public function record(
        string $eventType,
        string $ipAddress,
        ?string $contact = null,
        string $severity = 'medium',
        ?array $details = null,
        string $actionTaken = 'logged'
    ): int {
        $contactHash = $contact !== null ? PromoRedemptionModel::hashContact($contact) : null;

        return (int) $this->insert([
            'event_type'   => $eventType,
            'ip_address'   => $ipAddress,
            'contact_hash' => $contactHash,
            'severity'     => $severity,
            'details'      => $details !== null ? json_encode($details) : null,
            'action_taken' => $actionTaken,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Check failed orders velocity for an IP address within a minute window.
     */
    public function countRecentEventsByIp(string $ipAddress, string $eventType, int $windowMinutes = 10): int
    {
        $since = date('Y-m-d H:i:s', time() - ($windowMinutes * 60));
        return $this->where('ip_address', $ipAddress)
            ->where('event_type', $eventType)
            ->where('created_at >=', $since)
            ->countAllResults();
    }
}

