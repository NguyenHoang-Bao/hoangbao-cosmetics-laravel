@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-16 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4" style="max-width: 640px;">
        <div class="hb-card hb-card-body text-center">
            <div class="hb-w-16 hb-h-16 rounded-pill d-flex align-items-center justify-content-center mx-auto hb-mb-4" style="background:#d1fae5;color:#059669">
                <i data-icon="Check" data-size="32"></i>
            </div>
            <h1 class="hb-text-2xl fw-bold hb-mb-2">
                {{ $order->isPaid() ? 'Thanh toán & đặt hàng thành công!' : 'Đặt hàng thành công!' }}
            </h1>
            <p class="hb-text-gray-500 hb-mb-6">
                Cảm ơn {{ $order->customer_name }} đã mua sắm tại Shop Cosmetics.
                @if($order->isPaid())
                    Hệ thống đã xác nhận thanh toán và chuyển đơn hàng sang xử lý giao hàng.
                @else
                    Nhân viên sẽ liên hệ xác nhận đơn qua số <strong>{{ $order->customer_phone }}</strong>.
                @endif
            </p>

            <div class="text-start bg-light rounded-3 p-3 hb-mb-6 hb-text-sm">
                <div class="hb-summary-row"><span>Mã đơn hàng</span><strong class="hb-text-rose-600">{{ $order->order_code }}</strong></div>
                <div class="hb-summary-row"><span>Trạng thái đơn</span><span class="hb-status hb-status-{{ $order->status }}">{{ $order->status_label }}</span></div>
                <div class="hb-summary-row"><span>Phương thức</span><span class="hb-text-gray-900">{{ $order->payment_label }}</span></div>
                <div class="hb-summary-row">
                    <span>Trạng thái thanh toán</span>
                    <span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                </div>
                <div class="hb-summary-row"><span>Giao tới</span><span class="hb-text-gray-900 text-end ms-3">{{ $order->customer_address }}</span></div>
                @if(!empty($order->customer_email))
                    <div class="hb-summary-row"><span>Email xác nhận</span><span class="hb-text-gray-900">{{ $order->customer_email }}</span></div>
                @endif
                @if($order->discount_amount > 0)
                    <div class="hb-summary-row"><span class="hb-text-rose-600">Mã giảm giá ({{ $order->voucher_code }})</span><strong class="hb-text-rose-600">-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</strong></div>
                @endif
                <div class="hb-summary-total"><span class="fw-bold">Tổng tiền</span><span class="hb-text-xl hb-font-extrabold hb-text-rose-600">{{ number_format($order->total_amount, 0, ',', '.') }}₫</span></div>
            </div>

            @if($order->needsOnlinePayment())
                <div class="hb-bg-rose-50 hb-border hb-border-rose-200 hb-rounded-xl p-3 hb-mb-6 hb-text-sm text-start">
                    <strong>Đơn hàng đang chờ chuyển khoản VietQR:</strong><br>
                    {{ config('sepay.bank_name') }} – STK <strong>{{ config('sepay.account_no') }}</strong> – {{ config('sepay.account_name') }}<br>
                    Nội dung: <strong class="font-monospace">{{ $order->transfer_content }}</strong>
                    <div class="mt-2">
                        <a href="{{ route('checkout.payment', $order) }}" class="hb-btn hb-btn-primary py-2">Mở trang quét mã VietQR</a>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 justify-content-center">
                @auth
                    <a href="{{ route('orders.show', $order) }}" class="hb-btn hb-btn-dark">Xem chi tiết đơn</a>
                @else
                    <a href="{{ route('orders.lookup', ['order_code' => $order->order_code, 'phone' => $order->customer_phone]) }}" class="hb-btn hb-btn-dark">Theo dõi đơn hàng</a>
                @endauth
                <a href="{{ route('products.index') }}" class="hb-btn hb-btn-outline">Tiếp tục mua sắm</a>
            </div>
        </div>
    </div>
</main>
@endsection
