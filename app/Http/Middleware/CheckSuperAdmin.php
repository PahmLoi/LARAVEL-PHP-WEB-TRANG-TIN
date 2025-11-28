<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra_phải_ là role_id = 1 (Super Admin)
        if (!Auth::check() || Auth::user()->role_id != 1) {
            abort(403, 'Bạn không có quyền hạn cao nhất để truy cập chức năng này.');
        }
        
        return $next($request);
    }
}