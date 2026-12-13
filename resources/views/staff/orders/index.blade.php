@extends('layouts.staff')
@section('title', 'Quản lý đơn hàng')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Quản lý đơn hàng</h3>
</div>

{{-- Tab lọc theo trạng thái --}}
<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    <li class="nav-item">
        <a class="nav-link {{ !$currentStatus ? 'active' : '' }}"
           href="{{ route('staff.orders.index', request()->except(['status', 'page'])) }}">
            Tất cả <span class="badge bg-secondary">{{ $statusCounts->sum() }}</span>
        </a>
    </li>
    @foreach($statusLabels as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $currentStatus === $key ? 'active' : '' }}"
               href="{{ route('staff.orders.index', array_merge(request()->except('page'), ['status' => $key])) }}">
                {{ $label }} <span class="badge bg-secondary">{{ $statusCounts[$key] ?? 0 }}</span>
            </a>
        </li>
    @endforeach
</ul>

{{-- Tìm kiếm --}}
<form method="GET" class="card card-body border-0 shadow-sm mb-3">
    <input type="hidden" name="status" value="{{ $currentStatus }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small mb-1">Tìm kiếm</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Mã đơn, tên khách hoặc số điện thoại...">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Từ ngày</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Đến ngày</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Lọc</button>
            <a href="{{ route('staff.orders.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th class="text-center">Số SP</th>
                    <th class="text-end">Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>
                            {{ $order->customer_name }}
                            <br><small class="text-muted">{{ $order->customer_phone }}</small>
                        </td>
                        <td class="text-center">{{ $order->details_count }}</td>
                        <td class="text-end">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                        <td>
                            <small>{{ $order->payment_method === 'COD' ? 'COD' : 'VietQR' }}</small>
                            <div><span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span></div>
                        </td>
                        <td>@include('staff.partials.status-badge', ['status' => $order->status])</td>
                        <td><small>{{ $order->created_at?->format('d/m/Y H:i') }}</small></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Chi tiết
                            </a>
                            @if(in_array($order->status, ['processing', 'shipping', 'completed']))
                                <a href="{{ route('staff.orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="In hóa đơn">
                                    <i class="bi bi-printer"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Không tìm thấy đơn hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
