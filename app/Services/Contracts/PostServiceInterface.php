<?php

namespace App\Services\Contracts;

use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PostServiceInterface
{
    public function getPaginatedPosts($user = null): LengthAwarePaginator;

    public function getPublicPosts(int $perPage = 10): LengthAwarePaginator;

    public function createPost(array $data, int $userId): Post;

    public function updatePost(Post $post, array $data): Post;

    public function deletePost(Post $post): bool;

    public function findOrFail(int $id): Post;
}
