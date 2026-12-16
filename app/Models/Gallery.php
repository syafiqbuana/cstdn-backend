<?php

namespace App\Models;

use App\Models\Concerns\DeletesCloudinaryImage;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use DeletesCloudinaryImage;

    protected $fillable = [
        'title',
        'date',
        'images',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'date' => 'date',
        ];
    }

    protected function cloudinaryImageAttribute(): string
    {
        return 'images';
    }
}
