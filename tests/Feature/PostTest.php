<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_posts()
    {
        /** @var User $user */
        $user = User::factory()->create();
        Post::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/posts');
        
        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => [['id', 'title', 'slug', 'content']]]);
    }

    public function test_guest_cannot_create_post()
    {
        $response = $this->postJson('/api/posts', [
            'title' => 'New Post',
            'content' => 'Content of new post'
        ]);

        $response->assertStatus(401);
    }

    public function test_user_can_create_post()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson('/api/posts', [
            'title' => 'New Post',
            'content' => 'Content of new post'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'New Post');
        
        $this->assertDatabaseHas('posts', ['title' => 'New Post']);
    }

    public function test_user_can_update_their_own_post()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->putJson("/api/posts/{$post->id}", [
            'title' => 'Updated Title',
            'content' => 'Updated content'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Updated Title');
    }

    public function test_user_cannot_update_others_post()
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        /** @var User $stranger */
        $stranger = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id]);

        $response = $this->actingAs($stranger)->putJson("/api/posts/{$post->id}", [
            'title' => 'Hacker Update',
            'content' => 'Hacked content'
        ]);

        $response->assertStatus(403);
    }

    public function test_user_can_delete_their_own_post()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_user_cannot_delete_others_post()
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        /** @var User $stranger */
        $stranger = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id]);

        $response = $this->actingAs($stranger)->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(403);
    }
}
