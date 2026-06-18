<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_gets_401_error()
    {
        // Khách (chưa login) gọi API yêu cầu Auth
        $response = $this->getJson('/api/users');
        
        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Bạn chưa đăng nhập hoặc token không hợp lệ.', // Bắt bởi Global Exception
                 ]);
    }

    public function test_normal_user_cannot_access_admin_routes()
    {
        // Tạo User thường
        $user = User::factory()->create(['role' => 'user']);

        // Gọi API của Admin
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/users');

        $response->assertStatus(403)
                 ->assertJson([
                     'message' => 'Yêu cầu quyền: admin',
                 ]);
    }

    public function test_mod_user_can_access_post_routes_but_not_user_routes()
    {
        // Tạo User quyền Mod
        $mod = User::factory()->create(['role' => 'mod']);

        // Mod KHÔNG thể truy cập API Quản lý User
        $this->actingAs($mod, 'sanctum')->getJson('/api/users')
             ->assertStatus(403)
             ->assertJson([
                 'message' => 'Yêu cầu quyền: admin',
             ]);

        // Mod CÓ THỂ truy cập API Quản lý Post
        $this->actingAs($mod, 'sanctum')->getJson('/api/posts')
             ->assertStatus(200);
    }

    public function test_admin_can_access_all_routes()
    {
        // Tạo User quyền Admin
        $admin = User::factory()->create(['role' => 'admin']);

        // Admin CÓ THỂ truy cập API Quản lý User
        $this->actingAs($admin, 'sanctum')->getJson('/api/users')
             ->assertStatus(200);

        // Admin CÓ THỂ truy cập API Quản lý Post
        $this->actingAs($admin, 'sanctum')->getJson('/api/posts')
             ->assertStatus(200);
    }
}
