<?php

namespace App\Http\Middleware;

use App\Services\Chat\ChatService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bảo vệ route theo role.
 *   ->middleware('role:staff')        chỉ staff
 *   ->middleware('role:staff,admin')  staff hoặc admin
 */
class CheckRole
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        // Tài khoản bị khóa thì đăng xuất ngay
        if ($user->status === 'blocked') {
            Auth::logout();
            $this->chat->forgetCurrentSession($request);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.');
        }

        if (!in_array($user->role, $roles, true)) {
            // Đi nhầm khu vực: đưa về trang chính của role đó
            return redirect($user->homeRoute())
                ->with('error', 'Bạn không có quyền truy cập khu vực này.');
        }

        return $next($request);
    }
}
