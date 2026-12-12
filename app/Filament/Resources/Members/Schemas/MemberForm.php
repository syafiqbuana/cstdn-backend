<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Helpers\ImageField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Member Details')
                    ->columns(2)
                    ->components([
                        TextInput::make('fullname')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('instagram_username')
                            ->label('Instagram Username')
                            ->nullable()
                            ->maxLength(255)
                            ->prefix('@'),

                        ImageField::make('image_url', 'cstdn/members', 'Photo')
                            ->columnSpan(1),

                        Textarea::make('motto')
                            ->label('Motto')
                            ->nullable()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
