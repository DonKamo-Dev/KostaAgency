<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\LeadNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class SendLeadNotifications implements ShouldQueue
{
    use Queueable;

    // A partial send may already have reached one or more recipients.
    public int $tries = 1;

    public function __construct(public int $leadId)
    {
        $this->onConnection('lead-notifications');
    }

    public function handle(): void
    {
        $lead = Lead::find($this->leadId);

        if ($lead) {
            LeadNotificationService::notify($lead);
        }
    }
}
