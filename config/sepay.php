<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cấu hình thanh toán VietQR & SePay Webhook
    |--------------------------------------------------------------------------
    | Đặt các giá trị thật trong file .env khi deploy production.
    */

    // Khóa xác thực Webhook do SePay gửi qua header: Authorization: Apikey <SEPAY_API_KEY>
    'api_key' => env('SEPAY_API_KEY', ''),

    // Thông tin tài khoản ngân hàng nhận tiền (hiển thị & sinh mã VietQR)
    'bank_code'    => env('SEPAY_BANK_CODE', 'VCB'),
    'bank_name'    => env('SEPAY_BANK_NAME', 'Vietcombank'),
    'account_no'   => env('SEPAY_ACCOUNT_NO', '0359490221'),
    'account_name' => env('SEPAY_ACCOUNT_NAME', 'SHOP COSMETICS'),

    // Giao diện mã QR của SePay: compact | qronly | compact2
    'qr_template' => env('SEPAY_QR_TEMPLATE', 'compact'),

    // Thời gian chờ thanh toán VietQR (phút). Quá hạn sẽ tự động hủy đơn & hoàn giữ chỗ/voucher
    'expire_minutes' => (int) env('SEPAY_ORDER_EXPIRE_MINUTES', 15),

    // Tự động duyệt đơn (pending -> processing + trừ kho) ngay khi SePay xác nhận đủ tiền
    'auto_approve' => filter_var(env('SEPAY_AUTO_APPROVE', true), FILTER_VALIDATE_BOOLEAN),

    // Tiền tố mã đơn dùng để nhận diện nội dung chuyển khoản
    'order_prefix' => env('SEPAY_ORDER_PREFIX', 'HBC'),

    // URL tạo ảnh QR động của SePay
    'qr_base_url' => env('SEPAY_QR_BASE_URL', 'https://qr.sepay.vn/img'),

    // Gửi email xác nhận ngay trong webhook (tắt nếu host chặn SMTP port 587 để tránh webhook bị timeout)
    'send_confirmation_mail' => filter_var(env('SEPAY_SEND_CONFIRMATION_MAIL', true), FILTER_VALIDATE_BOOLEAN),
];
