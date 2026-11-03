<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLogModel;

class AuditLogService
{
    protected AuditLogModel $auditLogModel;

    public function __construct(?AuditLogModel $auditLogModel = null)
    {
        $this->auditLogModel = $auditLogModel ?? new AuditLogModel();
    }

    /**
     * Record an administrative action in the audit log.
     *
     * @param string $action E.g., 'admin.login', 'order.retry', 'order.refund', 'margin.update', etc.
     * @param string|null $entityType E.g., 'order', 'game', 'product', 'banner', 'setting'
     * @param string|null $entityId Entity primary key or identifier
     * @param array|null $oldValues State before action
     * @param array|null $newValues State after action
     * @param int|null $userId Admin user ID (defaults to current authenticated user)
     */
    public function log(
        string $action,
        ?string $entityType = null,
        ?string $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): int {
        $request = service('request');

        $ip = null;
        $userAgent = null;

        if ($request !== null) {
            $ip = $request->getIPAddress();
            $uaObj = $request->getUserAgent();
            $userAgent = $uaObj ? substr($uaObj->getAgentString(), 0, 255) : null;
        }

        if ($userId === null && function_exists('auth') && auth()->loggedIn()) {
            $userId = (int) auth()->id();
        }

        $data = [
            'user_id'     => $userId,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId !== null ? (string) $entityId : null,
            'old_values'  => $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
            'new_values'  => $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
            'ip_address'  => $ip,
            'user_agent'  => $userAgent,
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        return (int) $this->auditLogModel->insert($data);
    }

    /**
     * Fetch paginated audit logs with actor information.
     */
    public function getLogs(int $limit = 20, int $offset = 0, ?string $search = null, ?string $action = null): array
    {
        $builder = $this->auditLogModel->builder();
        $builder->select('audit_logs.*, users.username as admin_username, auth_identities.secret as admin_email')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->join('auth_identities', "auth_identities.user_id = audit_logs.user_id AND auth_identities.type = 'email_password'", 'left')
            ->orderBy('audit_logs.id', 'DESC');

        if (! empty($action)) {
            $builder->where('audit_logs.action', $action);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('audit_logs.action', $search)
                ->orLike('audit_logs.entity_type', $search)
                ->orLike('audit_logs.entity_id', $search)
                ->orLike('users.username', $search)
                ->orLike('auth_identities.secret', $search)
                ->groupEnd();
        }

        return $builder->get($limit, $offset)->getResultArray();
    }

    /**
     * Count total logs for pagination.
     */
    public function countLogs(?string $search = null, ?string $action = null): int
    {
        $builder = $this->auditLogModel->builder();

        if (! empty($action)) {
            $builder->where('audit_logs.action', $action);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('audit_logs.action', $search)
                ->orLike('audit_logs.entity_type', $search)
                ->orLike('audit_logs.entity_id', $search)
                ->groupEnd();
        }

        return $builder->countAllResults();
    }
}

