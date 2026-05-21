<?php

namespace App\Filament\Resources\Doctors\Tables;

use App\Filament\Resources\Doctors\DoctorResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DoctorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['speciality', 'user']))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Name')
                    ->sortable(),
                TextColumn::make('user.phone')
                    ->label('Phone')
                    ->sortable(),
                TextColumn::make('speciality.name')
                    ->label('Speciality')
                    ->sortable(),
                TextColumn::make('experience')
                    ->label('Experience')
                    ->placeholder('-')
                    ->sortable(),
                IconColumn::make('status')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('schedule')
                    ->label('Schedule')
                    ->icon('heroicon-o-calendar-days')
                    ->iconPosition(IconPosition::Before)
                    ->url(fn ($record) => DoctorResource::getUrl('edit', ['record' => $record]).'?relation=0')
                    ->openUrlInNewTab(false),
                Action::make('appointments')
                    ->label('Appointments')
                    ->icon('heroicon-o-calendar')
                    ->iconPosition(IconPosition::Before)
                    ->url(fn ($record) => DoctorResource::getUrl('edit', ['record' => $record]).'?relation=1')
                    ->openUrlInNewTab(false),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
