@extends('layouts.app')

@section('title', 'Đơn hàng ' . $order->order_code)

@php
    $steps = ['pending' => 'Chờ xác nhận', 'processing' => 'Đang xử lý', 'shipping' => 'Đang giao', 'completed' => 'Hoàn thành'];
    $stepIcons = ['pending' => 'Clock', 'processing' => 'Package', 'shipping' => 'Truck', 'completed' => 'Check'];
    $reached = array_search($order->status, array_keys($steps), true);
@endphp

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8" style="max-width: 1008px;">
        @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Tra cứu đơn hàng', 'url' => route('orders.history')], ['label' => $order->order_code]]])

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="hb-text-2xl fw-bold mb-1">Đơn hàng {{ $order->order_code }}</h1>
                <div class="hb-text-sm hb-text-gray-500">Đặt lúc {{ $order->created_at?->format('H:i d/m/Y') }}</div>
            </div>
            <span class="hb-status hb-status-{{ $order->status }}" style="font-size:14px;padding:6px 14px">{{ $order->status_label }}</span>
        </div>

        {{-- Tiến trình --}}
        <div class="hb-card hb-card-body mb-4">
            @if($order->status === 'cancelled')
                <div class="d-flex align-items-start gap-3">
                    <i data-icon="AlertCircle" data-size="22" class="text-secondary"></i>
                    <div>
                        <div class="fw-bold">Đơn hàng đã bị hủy</div>
                        @if($order->note)<div class="hb-text-sm hb-text-gray-500 hb-whitespace-pre-line">{{ $order->note }}</div>@endif
                    </div>
                </div>
            @else
                <div class="hb-steps">
                    @foreach($steps as $key => $label)
                        <div class="hb-step {{ $loop->index <= $reached ? 'is-done' : '' }}">
                            <div class="hb-step-dot"><i data-icon="{{ $stepIcons[$key] }}" data-size="16"></i></div>
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="hb-card">
                    <div class="hb-card-head"><h2 class="hb-text-lg fw-bold mb-0">Sản phẩm ({{ $order->details->sum('quantity') }})</h2></div>
                    <div class="hb-card-body d-flex flex-column gap-3">
                        @foreach($order->details as $item)
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ $item->product?->image_url ?? config('shop.placeholder') }}" alt="" class="hb-thumb" onerror="imgFallback(this)">
                                <div class="flex-grow-1 hb-text-sm" style="min-width:0">
                                    @if($item->product)
                                        <a href="{{ route('products.show', $item->product) }}" class="fw-semibold hb-text-gray-900 hb-hover-text-rose-600 d-block text-truncate">{{ $item->display_name }}</a>
                                    @else
                                        <span class="fw-semibold">{{ $item->display_name }}</span>
                                    @endif
                                    <div class="hb-text-xs hb-text-gray-500">{{ number_format($item->price, 0, ',', '.') }}₫ × {{ $item->quantity }}</div>
                                </div>
                                <div class="fw-bold hb-text-sm">{{ number_format($item->subtotal, 0, ',', '.') }}₫</div>
                            </div>
                        @endforeach
                        @if($order->discount_amount > 0)
                            <div class="hb-summary-row pt-2 border-top">
                                <span>Tạm tính</span>
                                <span class="fw-semibold">{{ number_format($order->details->sum('subtotal'), 0, ',', '.') }}₫</span>
                            </div>
                            <div class="hb-summary-row">
                                <span class="hb-text-rose-600">Mã giảm giá ({{ $order->voucher_code }})</span>
                                <span class="fw-semibold hb-text-rose-600">-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</span>
                            </div>
                        @endif
                        <div class="hb-summary-total">
                            <span class="fw-bold">Tổng tiền</span>
                            <span class="hb-text-xl hb-font-extrabold hb-text-rose-600">{{ number_format($order->total_amount, 0, ',', '.') }}₫</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hb-card hb-card-body hb-text-sm">
                    <h2 class="hb-text-lg fw-bold mb-3">Thông tin nhận hàng</h2>
                    <div class="mb-2"><span class="hb-text-gray-500">Người nhận:</span> <strong>{{ $order->customer_name }}</strong></div>
                    <div class="mb-2"><span class="hb-text-gray-500">Điện thoại:</span> {{ $order->customer_phone }}</div>
                    <div class="mb-2"><span class="hb-text-gray-500">Địa chỉ:</span> {{ $order->customer_address }}</div>
                    <div class="mb-2"><span class="hb-text-gray-500">Thanh toán:</span> {{ $order->payment_label }}</div>
                    <div class="mb-2">
                        <span class="hb-text-gray-500">Trạng thái TT:</span>
                        <span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                    </div>
                    @if($order->paid_at)
                        <div class="mb-2"><span class="hb-text-gray-500">Thanh toán lúc:</span> {{ $order->paid_at->format('H:i d/m/Y') }}</div>
                    @endif
                    @if($order->needsOnlinePayment())
                        <div class="mt-3 pt-3 border-top">
                            <a href="{{ route('checkout.payment', $order) }}" class="hb-btn hb-btn-primary w-100 py-2">
                                Quét mã VietQR thanh toán
                            </a>
                        </div>
                    @endif
                    @if($order->note && $order->status !== 'cancelled')
                        <div class="mb-2"><span class="hb-text-gray-500">Ghi chú:</span> <span class="hb-whitespace-pre-line">{{ $order->note }}</span></div>
                    @endif

                    @if(!$guest)
                        @can('cancel', $order)
                            <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-3 pt-3 border-top" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn {{ $order->order_code }}?')">
                                @csrf @method('PATCH')
                                <label class="hb-label" for="cancel_reason">Lý do hủy (không bắt buộc)</label>
                                <input id="cancel_reason" name="cancel_reason" class="hb-field mb-2" placeholder="VD: Đặt nhầm sản phẩm">
                                <button type="submit" class="hb-btn hb-btn-outline w-100 text-danger">Hủy đơn hàng</button>
                            </form>
                        @endcan
                    @endif
                </div>
                <a href="{{ route('orders.history') }}" class="d-inline-flex align-items-center gap-1 hb-text-sm fw-semibold hb-text-gray-600 hb-hover-text-rose-600 mt-3"><i data-icon="ArrowLeft" data-size="16"></i> {{ $guest ? 'Tra cứu đơn khác' : 'Quay lại danh sách đơn' }}</a>
            </div>
        </div>
    </div>
</main>
@endsection
