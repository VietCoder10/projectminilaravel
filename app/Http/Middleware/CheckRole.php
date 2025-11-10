<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Nếu chưa login
        if (!Auth::check()) {
            // Tránh loop redirect nếu đang ở trang login admin
            if ($request->routeIs('admin.login.*')) {
                return $next($request);
            }

            return redirect()->route('admin.login.index', [
                'url_redirect' => URL::full() // hoặc $request->fullUrl()
            ]);
        }

        // Nếu đã login nhưng không phải admin
        if (Auth::user()->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn không có quyền truy cập'], 403);
            }

            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        // Nếu login và là admin → cho đi tiếp
        return $next($request);
    }
}
