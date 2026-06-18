<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->admin()->create();

        $createResponse = $this->actingAs($admin)->postJson('/api/categories', [
            'name' => 'Technology',
        ]);

        $createResponse->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Technology');

        $categoryId = $createResponse->json('data.id');

        $this->assertDatabaseHas('categories', [
            'id' => $categoryId,
            'name' => 'Technology',
            'slug' => 'technology',
        ]);

        $updateResponse = $this->actingAs($admin)->putJson("/api/categories/{$categoryId}", [
            'name' => 'News',
        ]);

        $updateResponse->assertSuccessful()
            ->assertJsonPath('data.name', 'News');

        $this->assertDatabaseHas('categories', [
            'id' => $categoryId,
            'name' => 'News',
            'slug' => 'news',
        ]);

        $deleteResponse = $this->actingAs($admin)->deleteJson("/api/categories/{$categoryId}");

        $deleteResponse->assertSuccessful()
            ->assertJson([
                'success' => true,
                'message' => 'Xóa danh mục thành công',
            ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $categoryId,
        ]);
    }

    public function test_non_admin_cannot_manage_categories(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/categories', [
            'name' => 'Forbidden',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false);
    }
}
