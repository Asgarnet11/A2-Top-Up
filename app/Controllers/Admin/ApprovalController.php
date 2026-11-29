<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminApprovalModel;
use App\Services\AdminAuthService;
use App\Services\AuditLogService;
use Config\A2Topup;

class ApprovalController extends BaseController
{
    protected string $adminPath;
    protected AdminApprovalModel $approvalModel;
    protected AdminAuthService $adminAuthService;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->approvalModel = new AdminApprovalModel();
        $this->adminAuthService = new AdminAuthService();
        $this->auditLogService = new AuditLogService();
    }

    /**
     * List all two-person approval requests.
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $approvals = $db->table('admin_approvals')
            ->select('admin_approvals.*, req_user.username as requester_name, app_user.username as approver_name')
            ->join('users as req_user', 'req_user.id = admin_approvals.requested_by', 'left')
            ->join('users as app_user', 'app_user.id = admin_approvals.approved_by', 'left')
            ->orderBy("FIELD(admin_approvals.status, 'pending', 'approved', 'completed', 'rejected')", '', false)
            ->orderBy('admin_approvals.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/approvals/index', [
            'adminPath'     => $this->adminPath,
            'approvals'     => $approvals,
            'currentUserId' => (int) auth()->id(),
        ]);
    }

    /**
     * Approve a pending request (Two-Person Rule: approver != requester).
     */
    public function approve(int $id)
    {
        $password = (string) $this->request->getPost('confirm_password');
        $approverId = (int) auth()->id();

        if (! $this->adminAuthService->verifyPassword($approverId, $password)) {
            return redirect()->back()->with('error', 'Konfirmasi password salah! Persetujuan dibatalkan.');
        }

        $approval = $this->approvalModel->find($id);
        if (! $approval || $approval['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan persetujuan tidak ditemukan atau sudah diproses.');
        }

        if ((int) $approval['requested_by'] === $approverId) {
            return redirect()->back()->with('error', 'Pelanggaran Two-Person Rule: Anda tidak dapat menyetujui permintaan Anda sendiri.');
        }

        if (! $this->approvalModel->approve($id, $approverId)) {
            return redirect()->back()->with('error', 'Gagal memproses persetujuan.');
        }

        $this->auditLogService->log(
            'approval.approved',
            'admin_approval',
            (string) $id,
            ['status' => 'pending'],
            ['status' => 'approved', 'approved_by' => $approverId, 'target_id' => $approval['target_id']]
        );

        return redirect()->to(base_url($this->adminPath . '/persetujuan'))
            ->with('message', 'Permintaan #' . $id . ' berhasil disetujui. Eksekusi aksi kini dapat dilanjutkan.');
    }

    /**
     * Reject a pending request.
     */
    public function reject(int $id)
    {
        $reason = trim((string) $this->request->getPost('rejection_reason')) ?: 'Ditolak oleh admin peninjau.';
        $approverId = (int) auth()->id();

        if (! $this->approvalModel->reject($id, $approverId, $reason)) {
            return redirect()->back()->with('error', 'Permintaan tidak ditemukan atau sudah diproses.');
        }

        $this->auditLogService->log(
            'approval.rejected',
            'admin_approval',
            (string) $id,
            ['status' => 'pending'],
            ['status' => 'rejected', 'rejected_by' => $approverId, 'reason' => $reason]
        );

        return redirect()->to(base_url($this->adminPath . '/persetujuan'))
            ->with('message', 'Permintaan #' . $id . ' telah ditolak.');
    }
}
