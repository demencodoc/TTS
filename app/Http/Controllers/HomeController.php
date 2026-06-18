<?php

namespace App\Http\Controllers;

use App\Services\Contracts\AuthServiceInterface;
use App\Services\Contracts\PostServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct(
        protected PostServiceInterface $postService
    ) {}

    public function index()
    {
        $posts = $this->postService->getPublicPosts(5);

        return view('home', compact('posts'));
    }

    public function show($id)
    {
        $post = $this->postService->findOrFail($id);

        return view('post', compact('post'));
    }
}
