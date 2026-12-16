<?php

namespace App\Models;

use App\Models\Concerns\DeletesCloudinaryImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use DeletesCloudinaryImage;
    use HasFactory;

    protected $fillable = [
        'fullname',
        'instagram_username',
        'github_username',
        'order',
        'image_url',
        'background_image_url',
        'motto',
    ];
}
