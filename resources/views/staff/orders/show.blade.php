@extends('layouts.staff')
@section('title', 'Đơn ' . $order->order_code)
@section('content')
@php
    $steps = ['pending' => 'Chờ xác nhận', 'processing' => 'Đang xử lý', 'shipping' => 'Đang giao', 'completed' => 'Hoàn thành'];
    $stepKeys = array_keys($steps);
    $currentIndex = array_search($order->status, $stepKeys);
    $buttonStyle = [
        'processing' => ['btn-info', 'bi-check2-circle', 'Duyệt đơn (trừ kho)'],
        'shipping'   => ['btn-primary', 'bi-truck', 'Bắt đầu giao hàng'],
        'completed'  => ['btn-success', 'bi-bag-check', 'Xác nhận hoàn thành'],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <a href="{{ route('staff.orders.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Danh sách đơn hàng</a>
        <h3 class="mb-0 mt-1">Đơn hàng {{ $order->order_code }} @include('staff.partials.status-badge', ['status' => $order->status])</h3>
    </div>
    @if(in_array($order->status, ['processing', 'shipping', 'completed']))
        <div class="d-flex gap-2">
            <a href="{{ route('staff.orders.invoice', $order) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Xem / In hóa đơn</a>
            <a href="{{ route('staff.orders.invoice', [$order, 'download' => 1]) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Tải PDF</a>
        </div>
    @endif
</div>

{{-- Tiến trình đơn --}}
@if($order->status !== 'cancelled')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between text-center">
                @foreach($steps as $key => $label)
                    @php $done = $loop->index <= $currentIndex; @endphp
                    <div class="flex-fill">
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center {{ $done ? 'bg-success text-white' : 'bg-light text-muted border' }}" style="width:36px;height:36px;">
                            {{ $loop->iteration }}
                        </div>
                        <div class="small mt-1 {{ $done ? 'fw-semibold' : 'text-muted' }}">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong>Sản phẩm trong đơn</strong></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>Sản phẩm</th><th class="text-end">Đơn giá</th><th class="text-center">SL</th><th class="text-end">Thành tiền</th><th class="text-center">Tồn kho</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->details as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->display_name }}
                                    @if($item->product?->brand)
                                        <br><small class="text-muted">{{ $item->product->brand->name }}</small>
                                    @endif
                                </td>
                                <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                                <td class="text-center">
                                    @if($item->product)
                                        @php $notEnough = $order->status === 'pending' && $item->product->stock < $item->quantity; @endphp
                                        <span class="badge {{ $notEnough ? 'bg-danger' : ($item->product->stock < 5 ? 'bg-warning text-dark' : 'bg-light text-dark border') }}">
                                            {{ $item->product->stock }}
                                        </span>
                                        @if($notEnough)
                                            <div class="small text-danger">Không đủ hàng</div>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @if($order->discount_amount > 0)
                            <tr>
                                <th colspan="4" class="text-end text-muted fw-normal">Tạm tính</th>
                                <th class="text-end fw-normal">{{ number_format($order->details->sum('subtotal'), 0, ',', '.') }}đ</th>
                                <th></th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end text-success fw-normal">Mã giảm giá ({{ $order->voucher_code }})</th>
                                <th class="text-end text-success fw-normal">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</th>
                                <th></th>
                            </tr>
                        @endif
                        <tr>
                            <th colspan="4" class="text-end">Tổng cộng</th>
                            <th class="text-end text-danger fs-5">{{ number_format($order->total_amount, 0, ',', '.') }}đ</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white"><strong>Thông tin giao hàng</strong></div>
            <div class="card-body small">
                <p class="mb-2"><i class="bi bi-person me-1"></i><strong>{{ $order->customer_name }}</strong>
                    @if($order->user) <span class="text-muted">(TK: {{ $order->user->username }})</span> @else <span class="text-muted">(Khách vãng lai)</span> @endif
                </p>
                <p class="mb-2"><i class="bi bi-telephone me-1"></i>{{ $order->customer_phone }}</p>
                <p class="mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $order->customer_address }}</p>
                <p class="mb-2"><i class="bi bi-credit-card me-1"></i>{{ $order->payment_label }}</p>
                <p class="mb-2"><i class="bi bi-wallet2 me-1"></i><span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                    @if($order->paid_at) <small class="text-muted">({{ $order->paid_at->format('d/m/Y H:i') }})</small> @endif
                </p>
                <p class="mb-2"><i class="bi bi-clock me-1"></i>Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</p>
                @if($order->note)
                    <div class="alert alert-light border small mb-0" style="white-space: pre-line;">{{ $order->note }}</div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong>Xử lý đơn hàng</strong></div>
            <div class="card-body">
                @if(empty($nextStatuses))
                    <p class="text-muted mb-0">Đơn đã {{ $order->status === 'completed' ? 'hoàn thành' : 'bị hủy' }}, không thể cập nhật thêm.</p>
                @else
                    @foreach($nextStatuses as $next)
                        @continue($next === 'cancelled')
                        <form method="POST" action="{{ route('staff.orders.updateStatus', $order) }}" class="mb-2"
                              onsubmit="return confirm('Chuyển đơn sang &quot;{{ $statusLabels[$next] }}&quot;?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button class="btn {{ $buttonStyle[$next][0] }} w-100">
                                <i class="bi {{ $buttonStyle[$next][1] }} me-1"></i>{{ $buttonStyle[$next][2] }}
                            </button>
                        </form>
                    @endforeach

                    @if($order->status === 'pending' && $order->isBankTransfer() && !$order->isPaid())
                        <div class="alert alert-warning small py-2 mb-2">
                            Đơn chuyển khoản VietQR chưa thanh toán — hệ thống sẽ tự động duyệt khi SePay nhận tiền.
                        </div>
                    @endif

                    @if(in_array('cancelled', $nextStatuses))
                        <hr>
                        <form method="POST" action="{{ route('staff.orders.updateStatus', $order) }}"
                              onsubmit="return confirm('Bạn chắc chắn muốn HỦY đơn này?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <input type="text" name="cancel_reason" class="form-control form-control-sm mb-2" placeholder="Lý do hủy (không bắt buộc)" maxlength="255">
                            <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i>Hủy đơn
                                @if(in_array($order->status, ['processing', 'shipping'])) (hoàn kho) @endif
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
