<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyAppKey
{
    /**
     * Kiểm tra header X-App-Key.
     * Nếu thiếu hoặc sai so với APP_API_KEY trong .env → trả 401.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $appKey = $request->header('X-App-Key');
        $validKey = config('app.api_key');

        if (empty($appKey) || $appKey !== $validKey) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid or missing X-App-Key header.',
            ], 401);
        }

        return $next($request);
    }
}
