<?php

namespace App\Enums;

/**
 * Ticket Status Enum
 * 
 * Defines the possible statuses for a support ticket.
 * 
 * @package App\Enums
 */
enum TicketStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case CLOSED = 'closed';

    /**
     * Get all status values as an array.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get human-readable label for the status.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::CLOSED => 'Closed',
        };
    }
}

