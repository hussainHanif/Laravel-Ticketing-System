<?php

namespace App\Filament\Resources;

use App\Enums\TicketStatus;
use App\Filament\Resources\TicketResource\Pages;
use App\Models\Ticket;
use App\Services\TicketStatusService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * TicketResource
 * 
 * Filament resource for managing support tickets in the admin panel.
 * Provides list view, edit form, and status management functionality.
 * 
 * @package App\Filament\Resources
 */
class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Tickets';

    protected static ?string $modelLabel = 'Ticket';

    protected static ?string $pluralModelLabel = 'Tickets';

    /**
     * Modify the query used to retrieve records.
     * Eager load the ticketable relationship for better performance.
     *
     * @return Builder
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['ticketable', 'images']);
    }

    /**
     * Configure the form schema for creating/editing tickets.
     *
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Ticket Information')
                    ->schema([
                        Forms\Components\TextInput::make('user_name')
                            ->label('User Name')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\TextInput::make('user_email')
                            ->label('User Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->rows(5)
                            ->disabled(),
                    ]),
                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                TicketStatus::PENDING->value => TicketStatus::PENDING->label(),
                                TicketStatus::IN_PROGRESS->value => TicketStatus::IN_PROGRESS->label(),
                                TicketStatus::CLOSED->value => TicketStatus::CLOSED->label(),
                            ])
                            ->required()
                            ->native(false),
                    ]),
                Forms\Components\Section::make('Related Information')
                    ->schema([
                        Forms\Components\TextInput::make('ticketable_type')
                            ->label('Related Type')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => class_basename($state)),
                        Forms\Components\TextInput::make('ticketable_name')
                            ->label('Related To')
                            ->disabled()
                            ->formatStateUsing(function ($record) {
                                if (!$record || !$record->ticketable) {
                                    return 'N/A';
                                }
                                
                                $ticketable = $record->ticketable;
                                
                                if ($ticketable instanceof \App\Models\Project) {
                                    return $ticketable->name;
                                }
                                
                                if ($ticketable instanceof \App\Models\Donation) {
                                    return '$' . number_format($ticketable->amount, 2) . ' - ' . $ticketable->donor_name;
                                }
                                
                                return 'Unknown';
                            })
                            ->dehydrated(false),
                    ]),
                Forms\Components\Section::make('Attached Images')
                    ->schema([
                        Forms\Components\ViewField::make('images')
                            ->label('')
                            ->view('filament.components.ticket-images')
                            ->viewData(function ($record) {
                                if (!$record) {
                                    return ['images' => collect()];
                                }
                                
                                // Ensure images are loaded
                                if (!$record->relationLoaded('images')) {
                                    $record->load('images');
                                }
                                
                                return [
                                    'images' => $record->images ?? collect(),
                                ];
                            }),
                    ])
                    ->collapsible()
                    ->collapsed(false)
                    ->visible(function ($record) {
                        if (!$record) {
                            return false;
                        }
                        
                        // Ensure images are loaded
                        if (!$record->relationLoaded('images')) {
                            $record->load('images');
                        }
                        
                        return $record->images && $record->images->count() > 0;
                    }),
            ]);
    }

    /**
     * Configure the table for listing tickets.
     *
     * @param Table $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user_name')
                    ->label('User Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user_email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        TicketStatus::PENDING->value => TicketStatus::PENDING->label(),
                        TicketStatus::IN_PROGRESS->value => TicketStatus::IN_PROGRESS->label(),
                        TicketStatus::CLOSED->value => TicketStatus::CLOSED->label(),
                    ])
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function ($record, $state) {
                        if ($record && $state) {
                            $ticketStatusService = app(TicketStatusService::class);
                            $ticketStatusService->updateStatus($record, TicketStatus::from($state));
                        }
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('ticketable_type')
                    ->label('Related Type')
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('ticketable_id')
                    ->label('Related To')
                    ->state(function ($record) {
                        if (!$record || !$record->ticketable) {
                            return 'N/A';
                        }
                        
                        $ticketable = $record->ticketable;
                        
                        if ($ticketable instanceof \App\Models\Project) {
                            return $ticketable->name;
                        }
                        
                        if ($ticketable instanceof \App\Models\Donation) {
                            return '$' . number_format($ticketable->amount, 2) . ' - ' . $ticketable->donor_name;
                        }
                        
                        return 'Unknown';
                    })
                    ->searchable(false)
                    ->sortable(false),
                Tables\Columns\TextColumn::make('images_count')
                    ->label('Images')
                    ->counts('images')
                    ->badge()
                    ->color(fn ($state): string => $state > 0 ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state): string => $state > 0 ? "{$state} " . ($state === 1 ? 'image' : 'images') : 'No images')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        TicketStatus::PENDING->value => TicketStatus::PENDING->label(),
                        TicketStatus::IN_PROGRESS->value => TicketStatus::IN_PROGRESS->label(),
                        TicketStatus::CLOSED->value => TicketStatus::CLOSED->label(),
                    ])
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->recordUrl(fn ($record) => static::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc');
    }

    /**
     * Get the relations for this resource.
     *
     * @return array
     */
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /**
     * Get the pages for this resource.
     *
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
