<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ReconciliationRunModel extends Model
{
    protected $table            = 'reconciliation_runs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'run_date',
        'status',
        'total_orders',
        'total_paid',
        'total_gateway',
        'total_provider',
        'discrepancy_count',
        'details',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Record a reconciliation run result.
     */
    public function recordRun(
        string $runDate,
        string $status,
        int $totalOrders,
        float $totalPaid,
        float $totalGateway,
        float $totalProvider,
        int $discrepancyCount,
        ?array $details = null
    ): int {
        return (int) $this->insert([
            'run_date'          => $runDate,
            'status'            => $status,
            'total_orders'      => $totalOrders,
            'total_paid'        => $totalPaid,
            'total_gateway'     => $totalGateway,
            'total_provider'    => $totalProvider,
            'discrepancy_count' => $discrepancyCount,
            'details'           => $details !== null ? json_encode($details) : null,
        ]);
    }
}

