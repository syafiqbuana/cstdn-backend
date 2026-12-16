<?php

namespace Database\Seeders;

use App\Helpers\CloudinaryHelper;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class MemberSeeder extends Seeder
{
    /**
     * Seed members from the exported JSON and upload their photos to Cloudinary.
     * Existing members (matched by fullname) are skipped so the seeder is re-runnable.
     */
    public function run(): void
    {
        $dataPath = database_path('seeders/data/members.json');
        $imageDir = database_path('seeders/data/images/members');

        $members = json_decode(file_get_contents($dataPath), true);

        if (! is_array($members)) {
            $this->command->error("Invalid JSON at {$dataPath}");

            return;
        }

        foreach ($members as $member) {
            if (Member::where('fullname', $member['name'])->exists()) {
                $this->command->info("Skipped (already exists): {$member['name']}");

                continue;
            }

            $imagePath = $imageDir.DIRECTORY_SEPARATOR.$member['image'];

            if (! is_file($imagePath)) {
                $this->command->warn("Image not found for {$member['name']}: {$imagePath}");

                continue;
            }

            $imageUrl = CloudinaryHelper::upload(
                new UploadedFile($imagePath, $member['image'], null, null, true),
                'cstdn/members',
                [
                    'transformation' => [
                        'width' => 1600,
                        'height' => 1200,
                        'crop' => 'limit',
                        'quality' => 'auto',
                        'fetch_format' => 'auto',
                    ],
                ],
            );

            Member::create([
                'fullname' => $member['name'],
                'instagram_username' => $member['instagram'] ?? null,
                'github_username' => null,
                'order' => $member['id'],
                'image_url' => $imageUrl,
                'motto' => $member['quote'] ?? null,
            ]);

            $this->command->info("Seeded: {$member['name']}");
        }
    }
}
