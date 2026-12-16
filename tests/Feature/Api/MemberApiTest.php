<?php

namespace Tests\Feature\Api;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_members(): void
    {
        Member::factory()->count(3)->create();

        $response = $this->getJson('/api/members');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'fullname', 'instagram_username', 'image_url', 'motto']],
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.total', 3);
    }

    public function test_index_honors_per_page(): void
    {
        Member::factory()->count(5)->create();

        $this->getJson('/api/members?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 5);
    }

    public function test_index_rejects_invalid_per_page(): void
    {
        $this->getJson('/api/members?per_page=101')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');

        $this->getJson('/api/members?per_page=abc')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }

    public function test_show_returns_single_member(): void
    {
        $member = Member::factory()->create();

        $this->getJson("/api/members/{$member->id}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'fullname', 'instagram_username', 'image_url', 'motto']])
            ->assertJsonPath('data.id', $member->id)
            ->assertJsonPath('data.fullname', $member->fullname);
    }

    public function test_show_returns_404_for_unknown_member(): void
    {
        $this->getJson('/api/members/999999')
            ->assertNotFound();
    }
}
