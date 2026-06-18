<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_their_own_post(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->putJson("/api/posts/{$post->id}", [
            'title' => 'Tiêu đề mới'
        ]);

        $response->assertStatus(200);
    }

    public function test_user_cannot_update_others_post(): void
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        /** @var User $stranger */
        $stranger = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id]);

        // Đăng nhập bằng tài khoản người lạ và thử sửa bài của $owner
        $response = $this->actingAs($stranger)->putJson("/api/posts/{$post->id}", [
            'title' => 'Hacker tấn công'
        ]);

        $response->assertStatus(403); // Kiểm tra xem có bị chặn (Forbidden) không
    }
}
