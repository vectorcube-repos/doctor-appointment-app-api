<?php

namespace App\Filament\Resources\Appointments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Appointment details')
                    ->schema([
                        TextInput::make('doctor.user.name')
                            ->label('Doctor')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('user.name')
                            ->label('Patient')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('user.phone')
                            ->label('Patient phone')
                            ->formatStateUsing(fn ($state) => $state ?: '-')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('date')
                            ->label('Date')
                            ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('M j, Y') : '-')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('start_time')
                            ->label('Start time')
                            ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('end_time')
                            ->label('End time')
                            ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('notes')
                            ->label('Notes')
                            ->formatStateUsing(fn ($state) => $state ?: '-')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Update status')
                    ->schema([
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                                'no_show' => 'No Show',
                            ])
                            ->required()
                            ->native(false),
                    ]),
            ]);
    }
}
