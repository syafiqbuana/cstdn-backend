<?php

namespace App\Filament\Resources\Albums\Schemas;

use App\Helpers\ImageField;
use App\Models\Album;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class AlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(debounce: 500)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                        if ($operation !== 'create' && filled($get('slug'))) {
                            return;
                        }

                        $set('slug', filled($state) ? Album::generateSlug($state) : null);
                    }),

                TextInput::make('slug')
                    ->required()
                    ->disabled()
                    ->dehydrated()
                    ->unique(ignoreRecord: true),
                ImageField::make('cover_album_image_url', 'cstdn/albums', 'Cover Image')
                    ->image()
                    ->required(),
                ImageField::make('image_url', 'cstdn/albums', 'Images')
                    ->image()
                    ->required()
                    ->multiple(),
                DatePicker::make('date')
                    ->required()
                    ->native(false),
                Textarea::make('description')
                    ->required()

            ]);
    }
}
