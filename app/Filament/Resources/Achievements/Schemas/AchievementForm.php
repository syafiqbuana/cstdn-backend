<?php

namespace App\Filament\Resources\Achievements\Schemas;

use App\Helpers\ImageField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Achievement Details')
                    ->columnSpanFull()
                    ->components([
                        Grid::make()
                            ->columns(2)
                            ->components([
                        TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(255),

                        Select::make('year')
                            ->label('Year')
                            ->required()
                            ->options(
                                collect(range(now()->year, now()->year - 30))
                                    ->mapWithKeys(static fn (int $year): array => [$year => (string) $year])
                                    ->toArray(),
                            )
                            ->searchable(),
                        ImageField::make('image_url', 'cstdn/achievements', 'Image'),
                        Textarea::make('description')
                            ->label('Description')
                            ->required()
                            ->rows(4),
                    ]),
                    ]),
            ]);
    }
}
