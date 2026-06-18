<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 5 Categories
        $categories = Category::factory()->count(5)->create();

        // 20 Users
        $users = User::factory()->count(20)->create();

        // Admin and test user for testing purposes (included in the 20 or in addition to)
        $admin = User::factory()->admin()->create([
            'name' => 'Admin CMS',
            'email' => 'admin@example.com',
        ]);
        $users->push($admin);

        // Tags
        $tags = \App\Models\Tag::factory()->count(15)->create();

        // 100 Posts with tags
        Post::factory()
            ->count(100)
            ->state(function () use ($users, $categories) {
                return [
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                ];
            })
            ->create()
            ->each(function ($post) use ($tags) {
                $post->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')->toArray()
                );
            });
    }
}
