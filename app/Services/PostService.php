<?php

namespace App\Services;

use App\Models\Post;
use App\Services\Contracts\PostServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PostService implements PostServiceInterface
{
    public function getPaginatedPosts($user = null): LengthAwarePaginator
    {
        $query = Post::with(['user', 'category']);

        if ($user && !$this->isAdmin($user)) {
            $query->where('user_id', $user->id);
        }

        return $query->latest()->paginate(5);
    }

    public function getPublicPosts(int $perPage = 10): LengthAwarePaginator
    {
        return Post::with('user')
            ->where('status', 'published')
            ->latest()
            ->paginate($perPage);
    }

    public function createPost(array $data, int $userId): Post
    {
        return Post::create([
            'title' => $data['title'] ?? 'Tiêu đề không tên',
            'content' => $data['content'] ?? '',
            'category_id' => $data['category_id'] ?? null,
            'user_id' => $userId,
            'status' => $data['status'] ?? 'draft',
            'slug' => Str::slug($data['title'] ?? 'post') . '-' . time(),
        ]);
    }

    public function updatePost(Post $post, array $data): Post
    {
        if (isset($data['title'])) {
            $post->title = $data['title'];
            $post->slug = Str::slug($data['title']) . '-' . $post->id;
        }

        if (isset($data['content'])) {
            $post->content = $data['content'];
        }

        if (isset($data['status'])) {
            $post->status = $data['status'];
        }

        if (array_key_exists('category_id', $data)) {
            $post->category_id = $data['category_id'];
        }

        $post->save();

        return $post->fresh(['user', 'category']);
    }

    public function deletePost(Post $post): bool
    {
        return (bool) $post->delete();
    }

    public function findOrFail(int $id): Post
    {
        return Post::with(['user', 'category'])->findOrFail($id);
    }

    private function isAdmin($user): bool
    {
        return ($user->role ?? 'user') === 'admin';
    }
}
