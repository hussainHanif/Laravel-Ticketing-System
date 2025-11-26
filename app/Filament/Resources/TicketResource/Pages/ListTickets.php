<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use Filament\Resources\Pages\ListRecords;

/**
 * ListTickets
 * 
 * Filament page for listing all tickets.
 * Tickets are created through the public form, not by admins.
 * 
 * @package App\Filament\Resources\TicketResource\Pages
 */
class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    /**
     * Get the header actions for the page.
     * No create action since tickets are created via public form.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
