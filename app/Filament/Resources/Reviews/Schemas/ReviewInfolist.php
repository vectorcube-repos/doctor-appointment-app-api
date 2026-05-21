<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('doctor.user.name')
                    ->label('Doctor'),
                TextEntry::make('user.name')
                    ->label('Patient'),
                TextEntry::make('user.phone')
                    ->label('Patient phone')
                    ->placeholder('-'),
                TextEntry::make('rating')
                    ->formatStateUsing(fn (int $state): string => "{$state}/5"),
                TextEntry::make('comment')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
