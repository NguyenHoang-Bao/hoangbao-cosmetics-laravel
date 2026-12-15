<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SocialAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - nạp 3 file route theo 3 role
|--------------------------------------------------------------------------
| customer.php : Khách hàng (Nguyệt & Bảo)
| staff.php    : Nhân viên  (Đức)
| admin.php    : Quản trị   (Phúc)
*/

// ---------- Xác thực (dùng chung 3 role) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // throttle:5,1 = tối đa 5 lần gửi trong 1 phút (tính theo IP), quá giới hạn trả HTTP 429
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Quên mật khẩu & đặt lại mật khẩu qua email
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');

    // Đăng nhập bằng Google / Facebook
    Route::whereIn('provider', ['google', 'facebook'])->group(function () {
        Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
        Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
    });
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

require __DIR__ . '/customer.php';
require __DIR__ . '/staff.php';

// Phần Admin của Phúc: có file thì nạp
if (file_exists(__DIR__ . '/admin.php')) {
    require __DIR__ . '/admin.php';
}
