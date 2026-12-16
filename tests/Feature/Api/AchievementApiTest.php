<?php

namespace Tests\Feature\Api;

use App\Models\Achievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_achievements(): void
    {
        Achievement::factory()->count(3)->create();

        $this->getJson('/api/achievements')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'title', 'image_url', 'description', 'year']],
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.total', 3);
    }

    public function test_index_orders_by_year_descending(): void
    {
        Achievement::factory()->create(['year' => 2020]);
        Achievement::factory()->create(['year' => 2026]);
        Achievement::factory()->create(['year' => 2023]);

        $this->getJson('/api/achievements')
            ->assertOk()
            ->assertJsonPath('data.0.year', 2026)
            ->assertJsonPath('data.1.year', 2023)
            ->assertJsonPath('data.2.year', 2020);
    }

    public function test_index_honors_per_page(): void
    {
        Achievement::factory()->count(5)->create();

        $this->getJson('/api/achievements?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2);
    }

    public function test_show_returns_single_achievement(): void
    {
        $achievement = Achievement::factory()->create();

        $this->getJson("/api/achievements/{$achievement->id}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'title', 'image_url', 'description', 'year']])
            ->assertJsonPath('data.id', $achievement->id)
            ->assertJsonPath('data.title', $achievement->title);
    }

    public function test_show_returns_404_for_unknown_achievement(): void
    {
        $this->getJson('/api/achievements/999999')
            ->assertNotFound();
    }
}
