<?php

declare(strict_types=1);

namespace App\Commands;

use App\Libraries\Provider\ProviderFactory;
use Config\A2Topup;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class CheckBalanceCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'a2:check-balance';
    protected $description = 'Periksa sisa saldo deposit provider dan beri peringatan jika di bawah ambang batas.';

    public function run(array $params)
    {
        CLI::write('Memeriksa saldo deposit provider...', 'yellow');

        try {
            $provider = ProviderFactory::create();
            $res = $provider->checkBalance();

            if (!$res['success']) {
                CLI::error('Gagal mengambil saldo deposit: ' . ($res['message'] ?? 'Provider error'));
                return;
            }

            $balance = (float) ($res['balance'] ?? 0);
            CLI::write(sprintf('Saldo deposit saat ini: Rp %s', number_format($balance, 0, ',', '.')), 'white');

            /** @var A2Topup $config */
            $config = config(A2Topup::class);
            $threshold = (float) $config->lowBalanceThreshold;

            if ($balance < $threshold) {
                CLI::error(sprintf(
                    '[PERINGATAN SALDO KRITIS] Saldo deposit provider (Rp %s) di bawah ambang batas aman (Rp %s)! Segera lakukan top-up deposit provider.',
                    number_format($balance, 0, ',', '.'),
                    number_format($threshold, 0, ',', '.')
                ));
                log_message('critical', sprintf('[CheckBalanceCommand] Provider balance low: Rp %s (threshold: Rp %s)', $balance, $threshold));
            } else {
                CLI::write(sprintf('Status saldo AMAN (di atas ambang batas Rp %s).', number_format($threshold, 0, ',', '.')), 'green');
            }
        } catch (Throwable $e) {
            CLI::error('Terjadi kesalahan saat memeriksa saldo: ' . $e->getMessage());
        }
    }
}

