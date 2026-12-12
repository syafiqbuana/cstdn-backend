<?php

namespace App\Models;

use App\Models\Concerns\DeletesCloudinaryImage;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use DeletesCloudinaryImage;

    protected $fillable = [
        'fullname',
        'instagram_username',
        'image_url',
        'class',
    ];
}
