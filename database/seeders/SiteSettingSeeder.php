<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed the initial single-row site setting so the view/edit page has a record.
     */
    public function run(): void
    {
        SiteSetting::firstOrCreate([], [
            'site_logo' => '',
            'site_landing_image' => '',
            'instagram_username' => '',
            'tiktok_username' => '',
        ]);
    }
}
