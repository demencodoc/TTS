<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function __construct(
        protected UserServiceInterface $userService
    ) {}

    public function index(): JsonResponse
    {
        return ApiResponse::collection(
            UserResource::collection($this->userService->getPaginated())
        );
    }

    public function show(User $user): JsonResponse
    {
        return ApiResponse::resource(
            new UserResource($user)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'nullable|string|in:admin,mod,user',
            'status' => 'nullable|boolean',
        ]);

        $user = $this->userService->create($validated);

        return ApiResponse::resource(
            new UserResource($user),
            'Tạo người dùng thành công',
            201
        );
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|string|in:admin,mod,user',
            'status' => 'nullable|boolean',
        ]);

        $user = $this->userService->update($user, $validated);

        return ApiResponse::resource(
            new UserResource($user),
            'Cập nhật người dùng thành công'
        );
    }

    public function destroy(User $user): JsonResponse
    {
        try {
            $this->userService->delete($user, auth()->user());
        } catch (ValidationException $e) {
            return ApiResponse::error($e->errors()['user'][0], 403);
        }

        return ApiResponse::success(null, 'Xóa người dùng thành công');
    }
}
