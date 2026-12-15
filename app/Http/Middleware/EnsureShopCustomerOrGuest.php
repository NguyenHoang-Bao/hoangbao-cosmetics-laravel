<?php

namespace App\Http\Middleware;

use App\Services\Chat\ChatService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bảo vệ các route mua sắm (giỏ hàng, đặt hàng, thanh toán) cho phép Guest hoặc Customer:
 *  - Nếu tài khoản đang đăng nhập đã bị khóa (blocked) -> đăng xuất ngay và chuyển về trang login.
 *  - Nếu tài khoản đang đăng nhập là Admin / Staff -> không cho đặt hàng, chuyển về trang quản trị.
 */
class EnsureShopCustomerOrGuest
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        if ($user->isBlocked()) {
            Auth::logout();
            $this->chat->forgetCurrentSession($request);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản của bạn đã bị khóa.'], 403);
            }

            return redirect()->route('login')
                ->with('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.');
        }

        if (!$user->isCustomer()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản quản trị / nhân viên không thể đặt hàng.'], 403);
            }

            return redirect($user->homeRoute())
                ->with('error', 'Tài khoản quản trị / nhân viên không thể đặt hàng. Vui lòng sử dụng tài khoản khách hàng.');
        }

        return $next($request);
    }
}
