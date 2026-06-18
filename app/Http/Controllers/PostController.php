<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Http\Responses\ApiResponse;
use App\Models\Post;
use App\Services\Contracts\PostServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function __construct(
        protected PostServiceInterface $postService
    ) {}

    public function index(): JsonResponse
    {
        return ApiResponse::collection(
            PostResource::collection(
                $this->postService->getPaginatedPosts(auth()->user())
            )
        );
    }

    public function store(PostRequest $request): JsonResponse
    {
        $post = $this->postService->createPost($request->validated(), auth()->id());

        return ApiResponse::resource(
            new PostResource($post->load(['user', 'category'])),
            'Tạo bài viết thành công',
            201
        );
    }

    public function show(Post $post): JsonResponse
    {
        return ApiResponse::resource(
            new PostResource($post->load(['user', 'category']))
        );
    }

    public function update(PostRequest $request, Post $post): JsonResponse
    {
        Gate::authorize('update', $post);

        $post = $this->postService->updatePost($post, $request->validated());

        return ApiResponse::resource(
            new PostResource($post),
            'Cập nhật bài viết thành công'
        );
    }

    public function destroy(Post $post): JsonResponse
    {
        Gate::authorize('delete', $post);

        $this->postService->deletePost($post);

        return ApiResponse::success(null, 'Xóa bài viết thành công');
    }
}
