<?php

namespace App\Models\Concerns;

use App\Helpers\CloudinaryHelper;

trait DeletesCloudinaryImage
{
    protected static function bootDeletesCloudinaryImage(): void
    {
        static::deleting(static function (self $model): void {
            if (filled($model->image_url)) {
                CloudinaryHelper::delete($model->image_url);
            }
        });
    }
}
