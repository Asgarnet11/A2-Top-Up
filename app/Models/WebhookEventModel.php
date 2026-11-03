<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class WebhookEventModel extends Model
{
    protected $table            = 'webhook_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'source',
        'event_type',
        'payload',
        'signature',
        'is_valid',
        'is_processed',
        'error_message',
        'hash',
        'ip_address',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByHash(string $hash): ?array
    {
        return $this->where('hash', $hash)->first();
    }
}

