<?php

namespace App\Filament\Resources\Specialities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpecialityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('description'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->required()
                    ->default(1),
                SpatieMediaLibraryFileUpload::make('icon')
                    ->collection('icon')
                    ->conversion('thumbnail')
                    ->image()
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                    ->imagePreviewHeight('150')
                    ->columnSpanFull()
                    ->helperText('Upload a single image for this speciality. Recommended: square image, min 200×200px.'),
            ]);
    }
}
