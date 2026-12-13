<?php

use App\Services\OrderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-unpaid', function (OrderService $orderService) {
    $count = $orderService->expirePendingPaymentOrders();
    $this->info("Đã tự động hủy {$count} đơn VietQR quá hạn thanh toán.");
})->purpose('Tự động hủy các đơn VietQR quá hạn thanh toán và hoàn lại giữ chỗ/voucher');

Schedule::command('orders:expire-unpaid')->everyMinute();
