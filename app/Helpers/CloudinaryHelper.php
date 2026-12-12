<?php

namespace App\Helpers;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;

class CloudinaryHelper
{
    public static function upload(UploadedFile $file, string $folder, array $options = []): string
    {
        $defaultOptions = [
            'folder' => $folder,
            'resource_type' => 'image',
            'use_filename' => true,
            'unique_filename' => true,
        ];

        $result = self::client()->uploadApi()->upload(
            $file->getRealPath(),
            array_merge($defaultOptions, $options),
        );

        return $result['secure_url'];
    }

    public static function delete(string $url): void
    {
        $publicId = self::extractPublicId($url);

        if (! $publicId) {
            return;
        }

        try {
            self::client()->uploadApi()->destroy($publicId);
        } catch (\Throwable $e) {
            logger()->warning("Gagal hapus Cloudinary: {$publicId}", [
                'error' => $e->getMessage(),
            ]);
        }
    }

    public static function deleteIfChanged(?string $oldUrl, ?string $newUrl): void
    {
        if (empty($oldUrl) || $oldUrl === $newUrl) {
            return;
        }

        self::delete($oldUrl);
    }

    public static function extractPublicId(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path)) {
            return null;
        }

        if (preg_match('/\/upload\/(?:v\d+\/)?(.+)\.[a-zA-Z0-9]+$/', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private static function client(): Cloudinary
    {
        return new Cloudinary(config('cloudinary.cloud_url'));
    }
}
