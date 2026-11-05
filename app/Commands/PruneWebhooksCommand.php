<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\WebhookEventModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class PruneWebhooksCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'webhooks:prune';
    protected $description = 'Pembersihan payload dan riwayat event webhook lama sesuai kebijakan retensi (UU PDP).';

    public function run(array $params)
    {
        $days = (int) ($params[0] ?? env('WEBHOOK_RETENTION_DAYS', 30));
        if ($days <= 0) {
            $days = 30;
        }

        CLI::write(sprintf('=== PEMBERSIHAN WEBHOOK EVENTS (RETENSI: %d HARI) ===', $days), 'yellow');

        $cutoff = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        $webhookModel = new WebhookEventModel();

        $count = $webhookModel->where('created_at <', $cutoff)->countAllResults();

        if ($count === 0) {
            CLI::write('Tidak ada event webhook lama yang perlu dibersihkan.', 'green');
            return 0;
        }

        $db = \Config\Database::connect();
        $db->table('webhook_events')->where('created_at <', $cutoff)->delete();
        $deleted = $db->affectedRows();

        CLI::write(sprintf('Berhasil menghapus %d riwayat payload webhook lebih lama dari %s.', $deleted, $cutoff), 'green');
        log_message('info', sprintf('[PruneWebhooksCommand] Pruned %d webhook events older than %s.', $deleted, $cutoff));

        return $deleted;
    }
}

