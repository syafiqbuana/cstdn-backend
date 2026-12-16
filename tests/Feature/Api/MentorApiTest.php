<?php

namespace Tests\Feature\Api;

use App\Models\Mentor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MentorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_mentors(): void
    {
        Mentor::factory()->count(3)->create();

        $this->getJson('/api/mentors')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'fullname', 'instagram_username', 'image_url', 'class']],
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.total', 3);
    }

    public function test_index_honors_per_page(): void
    {
        Mentor::factory()->count(5)->create();

        $this->getJson('/api/mentors?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2);
    }

    public function test_show_returns_single_mentor(): void
    {
        $mentor = Mentor::factory()->create();

        $this->getJson("/api/mentors/{$mentor->id}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'fullname', 'instagram_username', 'image_url', 'class']])
            ->assertJsonPath('data.id', $mentor->id)
            ->assertJsonPath('data.class', $mentor->class);
    }

    public function test_show_returns_404_for_unknown_mentor(): void
    {
        $this->getJson('/api/mentors/999999')
            ->assertNotFound();
    }
}
