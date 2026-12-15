<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\ContactController;
use App\Http\Controllers\Customer\ChatController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\OrderHistoryController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ReviewController;

// ==========================================
// CUSTOMER ROUTES (Khách hàng)
// ==========================================

// Bước 1 - Hiển thị (ai cũng xem được)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');   // ?q= &category= &brand= &price= &sale= &sort=
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/about', [ContactController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Chatbot tư vấn: GET tải lịch sử, POST gửi tin (10 tin/phút — xem AppServiceProvider)
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:chat')->name('chat.send');

// Bước 2 - Giỏ hàng & Đặt hàng (cho Guest hoặc Customer active; chặn user bị khóa & Admin/Staff)
Route::middleware('shop.access')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Đặt hàng (khách vãng lai cũng đặt được, đơn lưu user_id = NULL)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.voucher.apply');
    Route::delete('/checkout/voucher', [CheckoutController::class, 'removeVoucher'])->name('checkout.voucher.remove');
    Route::get('/checkout/payment/{order:order_code}', [PaymentController::class, 'show'])->name('checkout.payment');
    Route::get('/checkout/payment/{order:order_code}/status', [PaymentController::class, 'status'])
        ->middleware('throttle:60,1')->name('checkout.payment.status');
    Route::patch('/checkout/payment/{order:order_code}/cancel', [PaymentController::class, 'cancel'])->name('checkout.payment.cancel');
    Route::get('/checkout/success/{order:order_code}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Tra cứu đơn: đã đăng nhập -> lịch sử đơn; chưa đăng nhập -> tra theo mã đơn + SĐT
Route::get('/order-tracking', [OrderHistoryController::class, 'index'])->name('orders.history');
Route::get('/order-tracking/lookup', [OrderHistoryController::class, 'lookup'])
    ->middleware('throttle:20,1')->name('orders.lookup');

// Chỉ khách hàng đã đăng nhập
Route::middleware(['auth', 'role:customer'])->group(function () {
    // can:view,order -> gọi OrderPolicy::view với model lấy từ tham số {order}
    Route::get('/orders/{order:order_code}', [OrderHistoryController::class, 'show'])
        ->middleware('can:view,order')->name('orders.show');
    Route::patch('/orders/{order:order_code}/cancel', [OrderHistoryController::class, 'cancel'])
        ->middleware('can:cancel,order')->name('orders.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    // Đánh giá sản phẩm (chỉ customer đã mua hàng mới gửi được)
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});
