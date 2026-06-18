<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
|
| Tất cả route trong file này đều yêu cầu header X-App-Key hợp lệ.
| Middleware 'verify.appkey' sẽ tự động kiểm tra trước khi xử lý request.
|
| Prefix: /api/v1
|
*/

Route::middleware('verify.appkey')->group(function () {

    // Posts
    Route::apiResource('posts', PostController::class);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Health check - dùng để test middleware nhanh
    Route::get('/ping', function () {
        return response()->json([
            'success' => true,
            'message' => 'pong! X-App-Key is valid.',
            'timestamp' => now()->toIso8601String(),
        ]);
    });
});
