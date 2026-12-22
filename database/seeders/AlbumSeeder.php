<?php

namespace Database\Seeders;

use App\Models\Album;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        $titles = [
            'Golden Hour Sessions',
            'Midnight Rooftop Cuts',
            'Coastal Tape Archive',
            'Analog Echoes Vol. 2',
            'Neon Rain Diaries',
            'Sunday Vinyl Club',
            'Static & Velvet',
            'Harbor Light Sketches',
            'Late Train Anthology',
            'Solar Drift Notes',
        ];

        $coverUrl = 'https://res.cloudinary.com/di3bqox2l/image/upload/v1797617265/cstdn/albums/YZwARlR93T4Eji851MOuhtaJxlnkb4y4BJshAqAP_whxucc.jpg';

        $galleryUrls = [
            'https://res.cloudinary.com/di3bqox2l/image/upload/v1797617268/cstdn/albums/7ed0QwkHMzr4dGKsPV30LwW8PLLDdqKIFiBSIK0l_pemgmi.png',
            'https://res.cloudinary.com/di3bqox2l/image/upload/v1797617272/cstdn/albums/j3i8sDjxPn8mAxB14zzHoQxpqPzvnlo7B5Cx2uKl_pttsjn.jpg',
        ];

        $shuffledTitles = collect($titles)->shuffle()->values();

        foreach (range(0, 9) as $index) {
            $title = $shuffledTitles[$index];
            $slug = Str::slug($title) . '-' . fake()->unique()->numerify('###');
            $date = now()
                ->subDays(random_int(0, 365))
                ->startOfDay();

            Album::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'date' => $date,
                    'cover_album_image_url' => $coverUrl,
                    'image_url' => $galleryUrls,
                ]
            );
        }
    }
}