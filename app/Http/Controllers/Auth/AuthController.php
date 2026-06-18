<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        protected AuthServiceInterface $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return ApiResponse::success([
            'user' => (new UserResource($result['user']))->resolve(),
            'token' => $result['token'],
        ], 'Đăng ký thành công', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->email,
                $request->password
            );
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $message = $errors['email'][0] ?? 'Thông tin đăng nhập không chính xác';

            if ($message === 'Tài khoản đã bị khóa') {
                return ApiResponse::error($message, 403);
            }

            return ApiResponse::error($message, 401);
        }

        return ApiResponse::success([
            'user' => (new UserResource($result['user']))->resolve(),
            'token' => $result['token'],
        ], 'Đăng nhập thành công');
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout(auth()->user());

        return ApiResponse::success(null, 'Đăng xuất thành công');
    }

    public function me(): JsonResponse
    {
        $user = auth()->user();

        return ApiResponse::success(
            (new UserResource($user))->resolve()
        );
    }
}
