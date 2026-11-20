@extends('layouts.staff')
@section('title', 'Tổng quan')
@section('content')
<h3 class="mb-4">Tổng quan vận hành</h3>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Chờ xác nhận', $stats['pending'], 'bi-hourglass-split', 'warning', route('staff.orders.index', ['status' => 'pending'])],
            ['Đang xử lý', $stats['processing'], 'bi-gear', 'info', route('staff.orders.index', ['status' => 'processing'])],
            ['Đang giao hàng', $stats['shipping'], 'bi-truck', 'primary', route('staff.orders.index', ['status' => 'shipping'])],
            ['Đơn hôm nay', $stats['today'], 'bi-calendar-check', 'success', route('staff.orders.index', ['from' => today()->toDateString()])],
            ['Sắp hết hàng (< 5)', $stats['low_stock'], 'bi-exclamation-triangle', 'danger', route('staff.inventory.index', ['filter' => 'low'])],
            ['Đã hết hàng', $stats['out_stock'], 'bi-x-octagon', 'dark', route('staff.inventory.index', ['filter' => 'out'])],
        ];
    @endphp
    @foreach($cards as $card)
        @php [$label, $value, $icon, $color, $link] = $card; @endphp
        <div class="col-md-4 col-xl-2">
            <a href="{{ $link }}" class="text-decoration-none">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon bg-{{ $color }} bg-opacity-25 text-{{ $color }}"><i class="bi {{ $icon }}"></i></div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">{{ $value }}</div>
                            <div class="small text-muted">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-hourglass-split text-warning me-1"></i>Đơn chờ xác nhận</strong>
                <a href="{{ route('staff.orders.index', ['status' => 'pending']) }}" class="small">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Mã đơn</th><th>Khách hàng</th><th class="text-end">Tổng tiền</th><th>Ngày đặt</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($pendingOrders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->order_code }}</td>
                                <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_phone }}</small></td>
                                <td class="text-end">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                                <td><small>{{ $order->created_at?->format('d/m/Y H:i') }}</small></td>
                                <td><a href="{{ route('staff.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Xử lý</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Không có đơn nào đang chờ.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-exclamation-triangle text-danger me-1"></i>Cảnh báo tồn kho</strong>
                <a href="{{ route('staff.inventory.index', ['sort' => 'stock_asc']) }}" class="small">Xem kho</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="text-truncate me-2" style="max-width: 70%;">
                            {{ $product->name }}
                            <br><small class="text-muted">{{ $product->brand->name ?? '—' }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge {{ $product->stock <= 0 ? 'bg-dark' : 'bg-danger' }}">
                                {{ $product->stock <= 0 ? 'Hết hàng' : 'Còn ' . $product->stock }}
                            </span>
                            <a href="{{ route('staff.import_receipts.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-link p-0 ms-1" title="Nhập hàng"><i class="bi bi-plus-circle"></i></a>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Tồn kho ổn định 👍</li>
                @endforelse
            </ul>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-truck me-1"></i>Phiếu nhập gần đây</strong>
                <a href="{{ route('staff.import_receipts.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> Tạo phiếu</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($recentReceipts as $receipt)
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="{{ route('staff.import_receipts.show', $receipt) }}">{{ $receipt->receipt_code }}</a>
                        <span class="small text-muted">{{ $receipt->created_at?->format('d/m/Y') }} · {{ number_format($receipt->total_cost, 0, ',', '.') }}đ</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Chưa có phiếu nhập.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
