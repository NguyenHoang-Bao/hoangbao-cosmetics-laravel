@extends('layouts.app')

@section('title', 'Tra cứu đơn hàng')

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-text-gray-900">
    {{-- Tiêu đề trang --}}
    <div class="hb-bg-white hb-border-b hb-border-gray-200">
        <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8 hb-py-10" style="max-width: 1008px;">
            @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Tra cứu đơn hàng']]])
            <h1 class="hb-text-3xl fw-bold mb-1">{{ $orders ? 'Đơn Hàng Của Tôi' : 'Tra Cứu Đơn Hàng' }}</h1>
            <p class="hb-text-gray-500 mb-0">Theo dõi hành trình và cập nhật tình trạng giao nhận đơn hàng của bạn</p>
        </div>
    </div>

    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8 hb-py-10" style="max-width: 1008px;">
        @if($orders)
            {{-- ===== Khách đã đăng nhập: lịch sử đơn ===== --}}
            <div class="hb-tabs mb-4">
                <a href="{{ route('orders.history') }}" class="hb-tab {{ !$status ? 'is-active' : '' }}">Tất cả</a>
                @foreach($statusLabels as $key => $label)
                    <a href="{{ route('orders.history', ['status' => $key]) }}" class="hb-tab {{ $status === $key ? 'is-active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            @forelse($orders as $order)
                <div class="hb-card mb-3">
                    <div class="hb-card-head d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="fw-bold">{{ $order->order_code }}</span>
                            <span class="hb-text-xs hb-text-gray-500 ms-2">{{ $order->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                            <span class="hb-status hb-status-{{ $order->status }}">{{ $order->status_label }}</span>
                        </div>
                    </div>
                    <div class="hb-card-body">
                        <div class="d-flex flex-column gap-2">
                            @foreach($order->details->take(2) as $item)
                                <div class="d-flex gap-3 align-items-center">
                                    <img src="{{ $item->product?->image_url ?? config('shop.placeholder') }}" alt="" class="hb-thumb" style="width:52px;height:52px" onerror="imgFallback(this)">
                                    <div class="flex-grow-1 hb-text-sm" style="min-width:0">
                                        <div class="fw-semibold text-truncate">{{ $item->display_name }}</div>
                                        <div class="hb-text-xs hb-text-gray-500">x{{ $item->quantity }}</div>
                                    </div>
                                    <div class="hb-text-sm fw-semibold">{{ number_format($item->subtotal, 0, ',', '.') }}₫</div>
                                </div>
                            @endforeach
                            @if($order->details_count > 2)
                                <div class="hb-text-xs hb-text-gray-500">+ {{ $order->details_count - 2 }} sản phẩm khác</div>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                            <div class="hb-text-sm">Tổng tiền: <strong class="hb-text-rose-600 hb-text-lg">{{ number_format($order->total_amount, 0, ',', '.') }}₫</strong></div>
                            <div class="d-flex gap-2">
                                @if($order->needsOnlinePayment())
                                    <a href="{{ route('checkout.payment', $order) }}" class="hb-btn hb-btn-primary py-2">Thanh toán QR</a>
                                @endif
                                <a href="{{ route('orders.show', $order) }}" class="hb-btn hb-btn-outline py-2">Xem chi tiết <i data-icon="ChevronRight" data-size="14"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="hb-card hb-card-body text-center py-5">
                    <div class="hb-w-16 hb-h-16 rounded-pill hb-bg-rose-50 hb-text-rose-500 d-flex align-items-center justify-content-center mx-auto hb-mb-4">
                        <i data-icon="Package" data-size="28"></i>
                    </div>
                    <h3 class="hb-text-lg fw-bold">Chưa có đơn hàng nào</h3>
                    <p class="hb-text-sm hb-text-gray-500">Khám phá sản phẩm và đặt đơn đầu tiên nhé!</p>
                    <a href="{{ route('products.index') }}" class="hb-btn hb-btn-primary">Mua sắm ngay</a>
                </div>
            @endforelse

            {{ $orders->links('vendor.pagination.hb') }}
        @else
            {{-- ===== Chưa đăng nhập ===== --}}
            <div class="hb-card hb-card-body mb-4">
                <span class="d-inline-flex align-items-center gap-2 hb-text-xs fw-bold text-uppercase hb-text-rose-600 hb-bg-rose-50 hb-border hb-border-rose-200 px-2 py-1 rounded mb-3">
                    <i data-icon="ShoppingBag" data-size="12"></i> Theo dõi đơn hàng
                </span>
                <h2 class="hb-text-2xl fw-bold mb-2">Mua sắm để theo dõi</h2>
                <p class="hb-text-gray-600 mb-4" style="max-width: 660px;">Bạn chưa đăng nhập vào hệ thống. Đăng nhập tài khoản giúp bạn dễ dàng theo dõi chi tiết quá trình giao hàng, kiểm tra lịch sử đặt hàng và quản lý thông tin thuận tiện hơn.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="hb-btn hb-btn-primary"><i data-icon="LogIn" data-size="16"></i> Đăng Nhập</a>
                    <a href="{{ route('products.index') }}" class="hb-btn hb-btn-outline"><i data-icon="ShoppingBag" data-size="16"></i> Mua Sắm Ngay</a>
                </div>
            </div>

            <div class="hb-card hb-card-body">
                <h2 class="hb-text-xl fw-bold mb-1">Hoặc tra cứu nhanh bằng mã đơn hàng</h2>
                <p class="hb-text-gray-500 mb-4 pb-3 border-bottom">Dành cho khách hàng chưa đăng nhập hoặc đặt hàng nhanh</p>
                <form action="{{ route('orders.lookup') }}" method="GET" novalidate>
                    @if($errors->any())
                        <div class="hb-form-errors mb-3">@foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach</div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="hb-label" for="order_code">Mã đơn hàng <span class="text-danger">*</span></label>
                            <input id="order_code" name="order_code" class="hb-field" value="{{ old('order_code') }}" placeholder="VD: HBC-26090101" required>
                        </div>
                        <div class="col-md-6">
                            <label class="hb-label" for="phone">Số điện thoại nhận hàng <span class="text-danger">*</span></label>
                            <input id="phone" name="phone" type="tel" class="hb-field" value="{{ old('phone') }}" placeholder="VD: 0912345671" required>
                        </div>
                    </div>
                    <button type="submit" class="hb-btn hb-btn-dark mt-3"><i data-icon="Search" data-size="16"></i> Tra Cứu Đơn Hàng</button>
                </form>
            </div>
        @endif
    </div>
</main>
@endsection
