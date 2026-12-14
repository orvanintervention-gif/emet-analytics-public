<?php

namespace App\Console\Commands;

use App\Services\DeliverSubmissionNotifications;
use Illuminate\Console\Command;

class RetryOutboundNotifications extends Command
{
    protected $signature = 'app:retry-outbound-notifications';

    protected $description = 'Retry due EMET emails without replaying successful notifications';

    public function handle(DeliverSubmissionNotifications $notifications): int
    {
        $results = $notifications->retryDue();

        $this->info(sprintf(
            'Emails repris : %d acceptés par le transport, %d échoués, %d à examiner, %d ignorés ; %d envois interrompus récupérés.',
            $results['accepted_by_transport'],
            $results['failed'],
            $results['needs_review'],
            $results['skipped'],
            $results['recovered'],
        ));

        return self::SUCCESS;
    }
}
