<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TodayAppointments extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.today-appointments';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Appointment::query()
                    ->where('date', today())
                    ->whereNotIn('status', ['cancelled'])
                    ->with(['doctor.user', 'user'])
                    ->orderBy('start_time')
            )
            ->heading('Today\'s Appointments')
            ->description('Monitor the day\'s bookings and jump into any record that needs attention.')
            ->columns([
                TextColumn::make('doctor.user.name')
                    ->label('Doctor')
                    ->weight('semibold')
                    ->description(fn (Appointment $record): string => $record->doctor?->speciality?->name ?? 'Assigned doctor'),
                TextColumn::make('user.name')
                    ->label('Patient')
                    ->weight('medium')
                    ->description(fn (Appointment $record): string => $record->user?->phone ?? 'No phone number'),
                TextColumn::make('user.phone')
                    ->label('Phone')
                    ->icon('heroicon-m-phone')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('start_time')
                    ->label('Starts')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-'),
                TextColumn::make('end_time')
                    ->label('Ends')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'completed' => 'gray',
                        'no_show' => 'warning',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state))),
            ])
            ->recordUrl(fn (Appointment $record) => AppointmentResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('No appointments today')
            ->emptyStateDescription('There are no scheduled appointments for today.');
    }
}
