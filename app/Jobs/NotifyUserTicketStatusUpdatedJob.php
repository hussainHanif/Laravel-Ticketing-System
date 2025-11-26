<?php

namespace App\Jobs;

use App\Enums\TicketStatus;
use App\Mail\TicketStatusUpdatedMail;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * NotifyUserTicketStatusUpdatedJob
 * 
 * Queued job that sends an email notification to the ticket creator
 * when the ticket status is updated by an admin.
 * 
 * @package App\Jobs
 */
class NotifyUserTicketStatusUpdatedJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param Ticket $ticket The ticket that was updated
     * @param TicketStatus $oldStatus The previous status
     * @param TicketStatus $newStatus The new status
     */
    public function __construct(
        public Ticket $ticket,
        public TicketStatus $oldStatus,
        public TicketStatus $newStatus
    ) {
    }

    /**
     * Execute the job.
     * 
     * Sends an email notification to the ticket creator about the status update.
     *
     * @return void
     */
    public function handle(): void
    {
        Mail::to($this->ticket->user_email)->send(
            new TicketStatusUpdatedMail($this->ticket, $this->oldStatus, $this->newStatus)
        );
    }
}
