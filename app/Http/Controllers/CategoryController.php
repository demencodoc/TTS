<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Responses\ApiResponse;
use App\Models\Category;
use App\Services\Contracts\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryServiceInterface $categoryService
    ) {}

    public function index(): JsonResponse
    {
        return ApiResponse::collection(
            CategoryResource::collection($this->categoryService->getAll())
        );
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return ApiResponse::resource(
            new CategoryResource($category),
            'Tạo danh mục thành công',
            201
        );
    }

    public function show(Category $category): JsonResponse
    {
        return ApiResponse::resource(
            new CategoryResource($this->categoryService->find($category))
        );
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $category = $this->categoryService->update($category, $request->validated());

        return ApiResponse::resource(
            new CategoryResource($category),
            'Cập nhật danh mục thành công'
        );
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->categoryService->delete($category);

        return ApiResponse::success(null, 'Xóa danh mục thành công');
    }
}
