<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AuditLogService;
use Config\A2Topup;

class AuditLogController extends BaseController
{
    protected string $adminPath;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->auditLogService = new AuditLogService();
    }

    /**
     * Display searchable audit logs.
     */
    public function index()
    {
        $search = trim((string) $this->request->getGet('search'));
        $action = trim((string) $this->request->getGet('action'));

        $perPage = 30;
        $page = max(1, (int) $this->request->getGet('page'));
        $offset = ($page - 1) * $perPage;

        $totalLogs = $this->auditLogService->countLogs($search, $action);
        $logs = $this->auditLogService->getLogs($perPage, $offset, $search, $action);
        $totalPages = max(1, (int) ceil($totalLogs / $perPage));

        return view('admin/audit_logs/index', [
            'adminPath'   => $this->adminPath,
            'logs'        => $logs,
            'totalLogs'   => $totalLogs,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'search'      => $search,
            'action'      => $action,
        ]);
    }
}

