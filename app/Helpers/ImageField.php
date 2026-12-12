<?php

namespace App\Helpers;

use Filament\Forms\Components\FileUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageField
{
    public static function make(string $statePath, string $folder, string $label = 'Image'): FileUpload
    {
        return FileUpload::make($statePath)
            ->label($label)
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->maxSize(5120)
            ->required()
            ->fetchFileInformation(false)
            ->panelLayout('grid')
            ->saveUploadedFileUsing(static function (UploadedFile $file) use ($folder): string {
                return CloudinaryHelper::upload($file, $folder, [
                    'transformation' => [
                        'width' => 1600,
                        'height' => 1200,
                        'crop' => 'limit',
                        'quality' => 'auto',
                        'fetch_format' => 'auto',
                    ],
                ]);
            })
            ->getUploadedFileUsing(static function (string $file): ?array {
                if (! Str::startsWith($file, ['http://', 'https://'])) {
                    return null;
                }

                return [
                    'name' => basename(parse_url($file, PHP_URL_PATH) ?: $file),
                    'size' => 0,
                    'type' => 'image/jpeg',
                    'url' => $file,
                ];
            })
            ->deleteUploadedFileUsing(static function (string $file): void {
                if (Str::startsWith($file, ['http://', 'https://'])) {
                    CloudinaryHelper::delete($file);
                }
            });
    }
}
