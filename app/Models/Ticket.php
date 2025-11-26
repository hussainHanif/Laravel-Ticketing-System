<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Ticket Model
 * 
 * Represents a support ticket that can be associated with either
 * a Project or a Donation through a polymorphic relationship.
 * 
 * @package App\Models
 */
class Ticket extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_name',
        'user_email',
        'message',
        'status',
        'ticketable_id',
        'ticketable_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => TicketStatus::class,
    ];

    /**
     * Get the parent ticketable model (Project or Donation).
     *
     * @return MorphTo
     */
    public function ticketable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get all images associated with this ticket.
     *
     * @return HasMany
     */
    public function images(): HasMany
    {
        return $this->hasMany(TicketImage::class);
    }

    /**
     * Temporary storage for old status during updates.
     * This property is not saved to the database.
     *
     * @var TicketStatus|null
     */
    protected ?TicketStatus $oldStatusBeforeUpdate = null;

    /**
     * Boot the model.
     * Set up model event listeners for status change notifications.
     *
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        // Listen for status updates
        static::updating(function (Ticket $ticket) {
            // Store the original status in a temporary property (not saved to DB)
            if ($ticket->isDirty('status')) {
                $originalStatus = $ticket->getOriginal('status');
                // Convert to enum if it's a string
                if (is_string($originalStatus)) {
                    $ticket->oldStatusBeforeUpdate = TicketStatus::from($originalStatus);
                } else {
                    $ticket->oldStatusBeforeUpdate = $originalStatus;
                }
            }
        });

        // After the ticket is updated, dispatch notification if status changed
        static::updated(function (Ticket $ticket) {
            if ($ticket->wasChanged('status') && $ticket->oldStatusBeforeUpdate) {
                $oldStatus = $ticket->oldStatusBeforeUpdate;
                $newStatus = $ticket->status;

                // Convert to enum if needed (shouldn't be necessary but just in case)
                if (is_string($newStatus)) {
                    $newStatus = TicketStatus::from($newStatus);
                }

                // Dispatch notification job to user when status changes
                // Only send if status actually changed
                if ($oldStatus !== $newStatus) {
                    // Load relationships before dispatching
                    $ticket->load('ticketable');
                    
                    \App\Jobs\NotifyUserTicketStatusUpdatedJob::dispatch(
                        $ticket->fresh(['ticketable']),
                        $oldStatus,
                        $newStatus
                    );
                }

                // Clean up temporary property
                $ticket->oldStatusBeforeUpdate = null;
            }
        });
    }
}
