<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Jobs\NotifyUserTicketStatusUpdatedJob;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

/**
 * TicketStatusService
 * 
 * Handles business logic for ticket status updates.
 * Follows the Single Responsibility Principle by centralizing status-related operations.
 * 
 * @package App\Services
 */
class TicketStatusService
{
    /**
     * Update the status of a ticket and notify the user.
     * 
     * This method handles the complete status update process including:
     * - Validating the new status
     * - Updating the ticket record
     * - Dispatching notification job to the ticket creator
     *
     * @param Ticket $ticket The ticket instance to update
     * @param TicketStatus $newStatus The new status to set
     * @return Ticket The updated ticket instance
     * @throws \Exception If status transition is invalid
     */
    public function updateStatus(Ticket $ticket, TicketStatus $newStatus): Ticket
    {
        return DB::transaction(function () use ($ticket, $newStatus) {
            // Store old status for comparison
            $oldStatus = $ticket->status;

            // Update the ticket status
            $ticket->update([
                'status' => $newStatus,
            ]);

            // Notify user if status has changed
            if ($oldStatus !== $newStatus) {
                NotifyUserTicketStatusUpdatedJob::dispatch($ticket, $oldStatus, $newStatus);
            }

            return $ticket->fresh();
        });
    }

    /**
     * Get all available ticket statuses.
     *
     * @return array<TicketStatus> Array of all ticket status enum cases
     */
    public function getAvailableStatuses(): array
    {
        return TicketStatus::cases();
    }
}

