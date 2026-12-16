<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_logo',
        'site_landing_image',
        'instagram_username',
        'tiktok_username',
    ];
}
