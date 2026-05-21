<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->placeholder('e.g. Welcome Banner')
                    ->maxLength(255),
                TextInput::make('subtitle')
                    ->label('Subtitle')
                    ->placeholder('e.g. Book your appointment today')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        true => 'Active',
                        false => 'Inactive',
                    ])
                    ->required()
                    ->default(true),
                SpatieMediaLibraryFileUpload::make('banner')
                    ->collection('banner')
                    ->conversion('banner')
                    ->image()
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                    ->imagePreviewHeight('150')
                    ->columnSpanFull()
                    ->required()
                    ->helperText('Banner image for mobile app. Recommended: 1200×400px or similar aspect ratio.'),
            ]);
    }
}
