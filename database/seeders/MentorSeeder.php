<?php

namespace Database\Seeders;

use App\Enums\ClassesEnum;
use App\Helpers\CloudinaryHelper;
use App\Models\Mentor;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class MentorSeeder extends Seeder
{
    /**
     * Seed mentors from the exported JSON and upload their photos to Cloudinary.
     * Existing mentors (matched by fullname) are skipped so the seeder is re-runnable.
     */
    public function run(): void
    {
        $dataPath = database_path('seeders/data/teachers.json');
        $imageDir = database_path('seeders/data/images/teachers');

        $mentors = json_decode(file_get_contents($dataPath), true);

        if (! is_array($mentors)) {
            $this->command->error("Invalid JSON at {$dataPath}");

            return;
        }

        foreach ($mentors as $mentor) {
            if (Mentor::where('fullname', $mentor['name'])->exists()) {
                $this->command->info("Skipped (already exists): {$mentor['name']}");

                continue;
            }

            $class = $this->mapClass($mentor['description'] ?? '');

            if ($class === null) {
                $this->command->warn("Unknown class description for {$mentor['name']}: {$mentor['description']}");

                continue;
            }

            $imageName = basename($mentor['image']);
            $imagePath = $imageDir.DIRECTORY_SEPARATOR.$imageName;

            if (! is_file($imagePath)) {
                $this->command->warn("Image not found for {$mentor['name']}: {$imagePath}");

                continue;
            }

            $imageUrl = CloudinaryHelper::upload(
                new UploadedFile($imagePath, $imageName, null, null, true),
                'cstdn/mentors',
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

            Mentor::create([
                'fullname' => $mentor['name'],
                'instagram_username' => $mentor['instagram'] ?? null,
                'image_url' => $imageUrl,
                'class' => $class->value,
            ]);

            $this->command->info("Seeded: {$mentor['name']} ({$class->value})");
        }
    }

    /**
     * Map a "Wali Kelas {grade}" description onto the matching class enum.
     */
    private function mapClass(string $description): ?ClassesEnum
    {
        if (! preg_match('/\b(?:kelas\s*)?(\d{1,2})\b/i', $description, $matches)) {
            return null;
        }

        return match ((int) $matches[1]) {
            10 => ClassesEnum::XPPLG1,
            11 => ClassesEnum::XIPPLG1,
            12 => ClassesEnum::XIIPPLG1,
            default => null,
        };
    }
}
