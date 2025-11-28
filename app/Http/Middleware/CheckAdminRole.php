<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Thêm dòng này
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra xem người dùng đã đăng nhập VÀ có role_id là 1 (Admin) hoặc 2 (Editor)
        if (!Auth::check() || (Auth::user()->role_id != 1 && Auth::user()->role_id != 2)) {
            // Nếu không phải, ném lỗi 403 (Cấm truy cập)
            abort(403, 'Bạn không có quyền truy cập vào khu vực này.');
        }

        // Nếu đúng là Admin/Editor, cho phép đi tiếp
        return $next($request);
    }
}