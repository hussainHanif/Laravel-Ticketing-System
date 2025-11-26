<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Jobs\NotifyAdminTicketCreatedJob;
use App\Models\Ticket;
use App\Models\TicketImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * TicketService
 * 
 * Handles business logic for ticket creation and management.
 * Follows the Single Responsibility Principle by centralizing ticket-related operations.
 * 
 * @package App\Services
 */
class TicketService
{
    /**
     * Create a new ticket with associated images.
     * 
     * This method handles the complete ticket creation process including:
     * - Validating the ticketable model
     * - Creating the ticket record
     * - Uploading and storing images
     * - Dispatching notification job to admin
     *
     * @param array<string, mixed> $data Ticket data (user_name, user_email, message, ticketable_type, ticketable_id)
     * @param array<UploadedFile>|null $images Optional array of uploaded images
     * @return Ticket The created ticket instance
     * @throws \Exception If ticketable model is not found or invalid
     */
    public function createTicket(array $data, ?array $images = null): Ticket
    {
        return DB::transaction(function () use ($data, $images) {
            // Resolve the ticketable model (Project or Donation)
            $ticketable = $this->resolveTicketable($data['ticketable_type'], $data['ticketable_id']);
            
            // Create the ticket
            $ticket = Ticket::create([
                'user_name' => $data['user_name'],
                'user_email' => $data['user_email'],
                'message' => $data['message'],
                'status' => TicketStatus::PENDING,
                'ticketable_id' => $ticketable->id,
                'ticketable_type' => get_class($ticketable),
            ]);

            // Handle image uploads if provided
            if ($images && count($images) > 0) {
                $this->storeTicketImages($ticket, $images);
            }

            // Load relationships before dispatching email
            $ticket->load(['ticketable', 'images']);

            // Dispatch notification job to admin when ticket is created
            NotifyAdminTicketCreatedJob::dispatch($ticket->fresh(['ticketable', 'images']));

            return $ticket;
        });
    }

    /**
     * Resolve the ticketable model from type and ID.
     *
     * @param string $type The model type (Project or Donation)
     * @param int $id The model ID
     * @return Model The resolved model instance
     * @throws \Exception If model is not found or type is invalid
     */
    protected function resolveTicketable(string $type, int $id): Model
    {
        $allowedTypes = [
            \App\Models\Project::class,
            \App\Models\Donation::class,
        ];

        if (!in_array($type, $allowedTypes)) {
            throw new \Exception("Invalid ticketable type: {$type}");
        }

        $model = $type::find($id);

        if (!$model) {
            throw new \Exception("{$type} with ID {$id} not found");
        }

        return $model;
    }

    /**
     * Store uploaded images for a ticket.
     *
     * @param Ticket $ticket The ticket instance
     * @param array<UploadedFile> $images Array of uploaded image files
     * @return void
     */
    protected function storeTicketImages(Ticket $ticket, array $images): void
    {
        foreach ($images as $image) {
            if ($image->isValid()) {
                $path = $image->store('tickets', 'public');
                
                TicketImage::create([
                    'ticket_id' => $ticket->id,
                    'image_path' => $path,
                ]);
            }
        }
    }
}

