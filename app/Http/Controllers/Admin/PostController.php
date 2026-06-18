<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Services\Contracts\PostServiceInterface;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        $posts = $this->postService->getPaginatedPosts(auth()->user());
        return view('admin.posts', compact('posts'));
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        $posts = $this->postService->getPaginatedPosts(auth()->user());
        return view('admin.posts', [
            'posts' => $posts,
            'editPost' => $post,
        ]);
    }

    public function store(PostRequest $request)
    {
        $this->postService->createPost($request->validated(), auth()->id());
        return redirect()->route('admin.posts.index')->with('success', 'Đã tạo bài viết mới.');
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);
        $this->postService->updatePost($post, $request->validated());
        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $this->postService->deletePost($post);
        return redirect()->route('admin.posts.index')->with('success', 'Đã xóa bài viết.');
    }
}