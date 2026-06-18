<?php
// app/Http/Middleware/EnsureRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    /**
     * Kiểm tra user có role phù hợp không
     * Route: Route::middleware('role:admin,mod')->group(...)
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Chưa đăng nhập'], 401);
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            return response()->json([
                'success' => false,
                'message' => "Yêu cầu quyền: " . implode(' hoặc ', $roles),
            ], 403);
        }

        return $next($request);
    }
}
