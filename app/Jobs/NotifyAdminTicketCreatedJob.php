<?php

namespace App\Jobs;

use App\Mail\TicketCreatedMail;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * NotifyAdminTicketCreatedJob
 * 
 * Queued job that sends an email notification to the admin user
 * when a new ticket is created.
 * 
 * @package App\Jobs
 */
class NotifyAdminTicketCreatedJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param Ticket $ticket The ticket that was created
     */
    public function __construct(
        public Ticket $ticket
    ) {
    }

    /**
     * Execute the job.
     * 
     * Sends an email notification to the admin user about the new ticket.
     *
     * @return void
     */
    public function handle(): void
    {
        // Get the first admin user (assuming there's at least one)
        $admin = User::first();

        if ($admin) {
            Mail::to($admin->email)->send(new TicketCreatedMail($this->ticket));
        }
    }
}
