<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OutboxJobModel extends Model
{
    protected $table            = 'outbox_jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'job_type',
        'payload',
        'status',
        'attempts',
        'last_error',
        'available_at',
        'completed_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Find pending outbox jobs ready for processing.
     *
     * @return array<int, array>
     */
    public function findPendingJobs(int $limit = 50): array
    {
        $now = date('Y-m-d H:i:s');
        return $this->where('status', 'pending')
            ->groupStart()
                ->where('available_at <=', $now)
                ->orWhere('available_at IS NULL')
            ->groupEnd()
            ->orderBy('id', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Mark job as processing with incremented attempt.
     */
    public function markProcessing(int $id): bool
    {
        return (bool) $this->builder()
            ->where('id', $id)
            ->where('status', 'pending')
            ->set('status', 'processing')
            ->set('attempts', 'attempts + 1', false)
            ->set('updated_at', date('Y-m-d H:i:s'))
            ->update();
    }

    /**
     * Mark job as completed.
     */
    public function markCompleted(int $id): bool
    {
        return $this->update($id, [
            'status'       => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Mark job as failed.
     */
    public function markFailed(int $id, string $error, int $retryDelaySeconds = 60): bool
    {
        $nextAvailable = date('Y-m-d H:i:s', time() + $retryDelaySeconds);
        return $this->update($id, [
            'status'       => 'pending',
            'last_error'   => $error,
            'available_at' => $nextAvailable,
        ]);
    }
}

