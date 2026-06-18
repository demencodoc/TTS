<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function definition(): array
    {
        return [
            'title'   => $this->faker->sentence,
            'slug'    => $this->faker->unique()->slug,
            'content' => $this->faker->paragraph,
            'status'  => 'published',
                'published_at' => now(),
                'category_id' => Category::factory(),
            'user_id' => \App\Models\User::factory(), // Tự động tạo user nếu chưa có
        ];
    }
}
