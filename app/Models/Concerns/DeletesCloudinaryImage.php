<?php

namespace App\Models\Concerns;

use App\Helpers\CloudinaryHelper;

trait DeletesCloudinaryImage
{
    protected static function bootDeletesCloudinaryImage(): void
    {
        static::deleting(static function (self $model): void {
            $value = $model->{$model->cloudinaryImageAttribute()};

            foreach (is_array($value) ? $value : [$value] as $url) {
                if (filled($url)) {
                    CloudinaryHelper::delete($url);
                }
            }
        });
    }

    protected function cloudinaryImageAttribute(): string
    {
        return 'image_url';
    }
}
