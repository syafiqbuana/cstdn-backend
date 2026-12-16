<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Helpers\ImageField;
use Closure;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class SiteSettingForm
{
    public static function configure(Schema $schema, bool|Closure $isEditing = false): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->description('Public site branding and social media accounts.')
                    ->components([
                        Grid::make()
                            ->columns(2)
                            ->components([
                                ImageField::make('site_logo', 'cstdn/site-settings', 'Site Logo')
                                    ->required(false)
                                    ->visible($isEditing),

                                Placeholder::make('site_logo_preview')
                                    ->label('Site Logo')
                                    ->content(fn (callable $get): HtmlString => self::imagePreview($get('site_logo')))
                                    ->visible(fn (): bool => ! value($isEditing)),

                                ImageField::make('site_landing_image', 'cstdn/site-settings', 'Landing Image')
                                    ->required(false)
                                    ->visible($isEditing),

                                Placeholder::make('site_landing_image_preview')
                                    ->label('Landing Image')
                                    ->content(fn (callable $get): HtmlString => self::imagePreview($get('site_landing_image')))
                                    ->visible(fn (): bool => ! value($isEditing)),

                                TextInput::make('instagram_username')
                                    ->label('Instagram Username')
                                    ->prefix('@')
                                    ->maxLength(255)
                                    ->nullable(),

                                TextInput::make('tiktok_username')
                                    ->label('TikTok Username')
                                    ->prefix('@')
                                    ->maxLength(255)
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }

    protected static function imagePreview(mixed $path): HtmlString
    {
        if (blank($path)) {
            return new HtmlString('<span class="text-sm text-gray-500 italic">No image</span>');
        }

        return new HtmlString(
            '<img src="'.e($path).'" alt="Preview" class="h-32 w-32 rounded-sm object-cover" />'
        );
    }
}
