<?php

namespace App\Filament\Resources\Galleries\Schemas;

use App\Helpers\ImageField;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gallery Details')
                    ->columnSpanFull()
                    ->components([
                        Grid::make()
                            ->columns(2)
                            ->components([
                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->maxLength(255),

                                DatePicker::make('date')
                                    ->label('Date')
                                    ->required(),

                                ImageField::make('images', 'cstdn/galleries', 'Images')
                                    ->multiple()
                                    ->maxFiles(10)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
