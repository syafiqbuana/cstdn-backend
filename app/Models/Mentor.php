<?php

namespace App\Models;

use App\Models\Concerns\DeletesCloudinaryImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use DeletesCloudinaryImage;
    use HasFactory;

    protected $fillable = [
        'fullname',
        'instagram_username',
        'image_url',
        'class',
    ];
}
