<?php

namespace App\Models;

use App\Models\Concerns\DeletesCloudinaryImage;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use DeletesCloudinaryImage;

    protected $fillable = [
        'title',
        'image_url',
        'description',
        'year',
    ];
}
