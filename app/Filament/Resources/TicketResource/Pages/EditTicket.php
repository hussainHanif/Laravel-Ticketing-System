<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Enums\TicketStatus;
use App\Filament\Resources\TicketResource;
use App\Services\TicketStatusService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

/**
 * EditTicket
 * 
 * Filament page for editing tickets with status update handling.
 * 
 * @package App\Filament\Resources\TicketResource\Pages
 */
class EditTicket extends EditRecord
{
    protected static string $resource = TicketResource::class;

    /**
     * Get the header actions for the page.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
