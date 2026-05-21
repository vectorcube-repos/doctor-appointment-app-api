<?php

namespace App\Filament\Resources\Doctors\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(20)
                    ->unique(User::class, 'phone', ignorable: fn ($component) => $component->getRecord()?->user),
                TextInput::make('password')
                    ->password()
                    ->required()
                    ->dehydrated()
                    ->maxLength(255)
                    ->visibleOn('create'),
                Select::make('speciality_id')
                    ->relationship('speciality', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                TextInput::make('experience')
                    ->label('Experience')
                    ->placeholder('e.g. 10+, 5+')
                    ->maxLength(20),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->required()
                    ->default(1),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->collection('photo')
                    ->conversion('thumbnail')
                    ->image()
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                    ->imagePreviewHeight('200')
                    ->columnSpanFull()
                    ->openable()
                    ->helperText('Upload a photo for this doctor. Recommended: square image, min 200×200px.'),
            ]);
    }
}
