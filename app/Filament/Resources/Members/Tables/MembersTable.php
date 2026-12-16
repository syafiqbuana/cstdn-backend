<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_url')
                    ->label('Photo')
                    ->circular()
                    ->imageSize(50),
                ImageColumn::make('background_image_url')
                    ->label('Background Image')
                    ->imageWidth(100)
                    ->imageHeight(50),
                TextColumn::make('fullname')
                    ->label('Full Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('instagram_username')
                    ->label('Instagram')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => $state ? '@' . $state : null),
                TextColumn::make('github_username')
                    ->label('GitHub')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => $state ? '@' . $state : null),
                TextColumn::make('order')
                    ->label('Order')
                    ->sortable(),
                TextColumn::make('motto')
                    ->label('Motto')
                    ->limit(50)
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
