<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Album extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'date',
        'image_url',
        'cover_album_image_url',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
        'image_url' => 'array',
    ];

    public static function generateSlug(string $title): string
    {
        return Str::slug($title);
    }
}
