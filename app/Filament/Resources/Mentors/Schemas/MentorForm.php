<?php

namespace App\Filament\Resources\Mentors\Schemas;

use App\Enums\ClassesEnum;
use App\Helpers\ImageField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MentorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Mentor Details')
                    ->columnSpanFull()
                    ->components([
                        Grid::make()
                            ->columns(2)
                            ->components([

                        TextInput::make('fullname')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),

                        Select::make('class')
                            ->label('Class')
                            ->required()
                            ->options(ClassesEnum::class)
                            ->native(false),

                        TextInput::make('instagram_username')
                            ->label('Instagram Username')
                            ->nullable()
                            ->maxLength(255)
                            ->prefix('@'),

                        ImageField::make('image_url', 'cstdn/mentors', 'Photo'),
                    ]),
                    ]),
            ]);
    }
}
