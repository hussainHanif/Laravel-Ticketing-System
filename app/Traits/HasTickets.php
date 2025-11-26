<?php

namespace App\Traits;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * HasTickets Trait
 * 
 * Provides a reusable polymorphic relationship for models that can have tickets.
 * This trait follows DRY principles by centralizing the ticket relationship logic.
 * 
 * @package App\Traits
 */
trait HasTickets
{
    /**
     * Get all tickets for this model.
     * 
     * This method establishes a polymorphic one-to-many relationship,
     * allowing both Project and Donation models to have multiple tickets.
     *
     * @return MorphMany
     */
    public function tickets(): MorphMany
    {
        return $this->morphMany(Ticket::class, 'ticketable');
    }
}

