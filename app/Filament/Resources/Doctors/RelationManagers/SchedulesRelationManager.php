<?php

namespace App\Filament\Resources\Doctors\RelationManagers;

use App\Models\DoctorSchedule;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'schedules';

    protected static ?string $title = 'Schedule';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day_of_week')
                    ->label('Day')
                    ->options(DoctorSchedule::dayNames())
                    ->required()
                    ->native(false),
                TimePicker::make('start_time')
                    ->label('Start Time')
                    ->seconds(false)
                    ->required(),
                TimePicker::make('end_time')
                    ->label('End Time')
                    ->seconds(false)
                    ->required(),
                TextInput::make('slot_duration')
                    ->label('Slot Duration (minutes)')
                    ->numeric()
                    ->default(30)
                    ->required()
                    ->minValue(5)
                    ->maxValue(120),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('day_of_week')
            ->columns([
                TextColumn::make('day_of_week')
                    ->label('Day')
                    ->formatStateUsing(fn (int $state) => DoctorSchedule::dayNames()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Start Time')
                    ->formatStateUsing(fn (?string $state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-'),
                TextColumn::make('end_time')
                    ->label('End Time')
                    ->formatStateUsing(fn (?string $state) => $state ? \Carbon\Carbon::parse($state)->format('g:i A') : '-'),
                TextColumn::make('slot_duration')
                    ->label('Slot Duration')
                    ->suffix(' min'),
            ])
            ->defaultSort('day_of_week')
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
