<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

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
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

require __DIR__ . '/customer.php';
require __DIR__ . '/staff.php';

// Phần Admin của Phúc: có file thì nạp
if (file_exists(__DIR__ . '/admin.php')) {
    require __DIR__ . '/admin.php';
}
