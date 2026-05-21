<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Models\Doctor;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('doctor.user.name')
                    ->label('Doctor')
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereHas('doctor.user', fn ($q) => $q->where('name', 'like', "%{$search}%"))),
                TextColumn::make('user.name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('rating')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 4 => 'success',
                        $state >= 3 => 'info',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (int $state): string => "{$state}/5")
                    ->sortable(),
                TextColumn::make('comment')
                    ->limit(50)
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('doctor_id')
                    ->relationship('doctor', 'id', modifyQueryUsing: fn ($q) => $q ? $q->with('user') : $q)
                    ->getOptionLabelFromRecordUsing(fn (Doctor $record) => $record->user?->name ?? "Doctor #{$record->id}")
                    ->searchable()
                    ->preload()
                    ->label('Doctor'),
                SelectFilter::make('rating')
                    ->options([
                        1 => '1 star',
                        2 => '2 stars',
                        3 => '3 stars',
                        4 => '4 stars',
                        5 => '5 stars',
                    ])
                    ->label('Rating'),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
