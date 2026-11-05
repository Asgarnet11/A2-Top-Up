<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class AdminApprovalModel extends Model
{
    protected $table            = 'admin_approvals';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'action_type',
        'target_id',
        'amount',
        'details',
        'requested_by',
        'approved_by',
        'status',
        'rejection_reason',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Request approval for a sensitive action.
     */
    public function requestApproval(
        string $actionType,
        int $requestedBy,
        ?string $targetId = null,
        float $amount = 0.00,
        ?array $details = null
    ): int {
        return (int) $this->insert([
            'action_type'  => $actionType,
            'target_id'    => $targetId,
            'amount'       => $amount,
            'details'      => $details !== null ? json_encode($details) : null,
            'requested_by' => $requestedBy,
            'status'       => 'pending',
        ]);
    }

    /**
     * Approve an action. Requires approvedBy !== requestedBy (Two-Person Rule).
     */
    public function approve(int $approvalId, int $approvedBy): bool
    {
        $approval = $this->find($approvalId);
        if ($approval === null || $approval['status'] !== 'pending') {
            return false;
        }

        // Enforce two-person rule: requester cannot approve their own request!
        if ((int) $approval['requested_by'] === $approvedBy) {
            return false;
        }

        return $this->update($approvalId, [
            'status'      => 'approved',
            'approved_by' => $approvedBy,
        ]);
    }

    /**
     * Reject an action.
     */
    public function reject(int $approvalId, int $approvedBy, string $reason): bool
    {
        $approval = $this->find($approvalId);
        if ($approval === null || $approval['status'] !== 'pending') {
            return false;
        }

        return $this->update($approvalId, [
            'status'           => 'rejected',
            'approved_by'      => $approvedBy,
            'rejection_reason' => $reason,
        ]);
    }
}

