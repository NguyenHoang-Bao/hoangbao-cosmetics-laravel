@extends('layouts.admin')

@section('title', 'Quản lý Mã giảm giá')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mã giảm giá</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý mã giảm giá (Voucher)</h5>
            <p class="text-secondary small mb-0">Tìm thấy {{ $vouchers->total() }} mã giảm giá. Khách nhập mã ở trang Thanh toán để được trừ trực tiếp vào đơn hàng.</p>
        </div>
        <a href="{{ route('admin.vouchers.create') }}" class="btn btn-sm btn-rose">
            <i class="bi bi-plus-lg"></i> Tạo mã giảm giá
        </a>
    </div>

    <form method="GET" action="{{ route('admin.vouchers.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tìm theo mã hoặc tên voucher..." value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="col-6 col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Trạng thái --</option>
                <option value="running" @selected(($filters['status'] ?? '') === 'running')>Đang hiệu lực</option>
                <option value="upcoming" @selected(($filters['status'] ?? '') === 'upcoming')>Sắp diễn ra</option>
                <option value="exhausted" @selected(($filters['status'] ?? '') === 'exhausted')>Hết lượt</option>
                <option value="ended" @selected(($filters['status'] ?? '') === 'ended')>Hết hạn</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Đang tắt</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-sm btn-dark flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-outline-secondary">Xóa</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 48px;">#</th>
                    <th>Mã &amp; Tên</th>
                    <th class="text-center">Mức giảm</th>
                    <th class="text-end">Đơn tối thiểu</th>
                    <th class="text-center">Lượt dùng</th>
                    <th>Hiệu lực</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center" style="width: 170px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vouchers as $voucher)
                    <tr>
                        <td class="text-center">{{ $vouchers->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-dark font-monospace fs-6">{{ $voucher->code }}</span>
                            <div class="small text-secondary mt-1">{{ $voucher->name }}</div>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="badge bg-danger">{{ $voucher->discount_label }}</span>
                        </td>
                        <td class="text-end text-nowrap">{{ number_format($voucher->min_order_amount) }} đ</td>
                        <td class="text-center text-nowrap small">
                            @if ($voucher->usage_limit !== null)
                                <span class="fw-semibold">{{ $voucher->used_count }} / {{ $voucher->usage_limit }}</span>
                                <div class="text-secondary" style="font-size: 11px;">Còn {{ $voucher->remaining_uses }}</div>
                            @else
                                <span class="text-secondary">{{ $voucher->used_count }} / ∞</span>
                            @endif
                        </td>
                        <td class="small text-nowrap">
                            <div><i class="bi bi-play-circle text-success me-1"></i>{{ $voucher->start_at?->format('d/m/Y H:i') }}</div>
                            <div><i class="bi bi-stop-circle text-danger me-1"></i>{{ $voucher->end_at?->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="badge bg-{{ $voucher->status_color }}">{{ $voucher->status_label }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $voucher->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $voucher->is_active ? 'Tạm tắt' : 'Bật lại' }}">
                                        <i class="bi {{ $voucher->is_active ? 'bi-pause-fill' : 'bi-play-fill' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn btn-sm btn-outline-primary" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Xóa mã giảm giá &quot;{{ addslashes($voucher->code) }}&quot;?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            Chưa có mã giảm giá nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $vouchers->links() }}
    </div>
@endsection
