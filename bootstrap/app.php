<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::prefix('api/v1')
                ->middleware('api')
                ->group(base_path('routes/api_v1.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'verify.appkey' => \App\Http\Middleware\VerifyAppKey::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            // Chỉ format JSON cho các route API hoặc khi client yêu cầu JSON
            if ($request->is('api/*') || $request->expectsJson()) {
                
                $statusCode = 500;
                $message = $e->getMessage() ?: 'Đã xảy ra lỗi hệ thống';
                $response = ['success' => false, 'message' => $message];

                // 1. HTTP Exceptions (404, 403, 405...)
                if ($e instanceof HttpExceptionInterface) {
                    $statusCode = $e->getStatusCode();
                    if ($statusCode === 404 && empty($e->getMessage())) {
                        $response['message'] = 'Không tìm thấy API endpoint.';
                    }
                }
                
                // 2. Validation Exception (422)
                elseif ($e instanceof ValidationException) {
                    $statusCode = 422;
                    $response['message'] = 'Dữ liệu không hợp lệ.';
                    $response['errors'] = $e->errors();
                }
                
                // 3. Authentication Exception (401)
                elseif ($e instanceof AuthenticationException) {
                    $statusCode = 401;
                    $response['message'] = 'Bạn chưa đăng nhập hoặc token không hợp lệ.';
                }
                
                // 4. Model Not Found Exception (404 - e.g. Post::findOrFail)
                elseif ($e instanceof ModelNotFoundException) {
                    $statusCode = 404;
                    $response['message'] = 'Không tìm thấy dữ liệu yêu cầu.';
                }

                // Thêm chi tiết lỗi ở môi trường dev
                if (config('app.debug')) {
                    $response['error_type'] = class_basename($e);
                    $response['file'] = $e->getFile() . ':' . $e->getLine();
                }

                return response()->json($response, $statusCode);
            }
        });
    })->create();