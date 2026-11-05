<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;

class PollPendingCommand extends BaseCommand
{
    protected $group       = 'A2 Topup';
    protected $name        = 'provider:poll-pending';
    protected $description = 'Poll pending transactions from provider and sync status.';

    public function run(array $params)
    {
        $checkCommand = new CheckPendingOrdersCommand($this->logger, $this->commands);
        return $checkCommand->run($params);
    }
}

