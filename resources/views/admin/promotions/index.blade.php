@extends('layouts.admin')

@section('title', 'Quản lý Đợt sale')

@section('breadcrumb')
    <li class="breadcrumb-item active">Đợt sale</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý đợt sale &amp; khuyến mãi</h5>
            <p class="text-secondary small mb-0">Tìm thấy {{ $promotions->total() }} đợt sale. Khi nhiều đợt cùng áp dụng, hệ thống tự chọn giá tốt nhất cho khách.</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-sm btn-rose">
            <i class="bi bi-plus-lg"></i> Tạo đợt sale
        </a>
    </div>

    {{-- BỘ LỌC --}}
    <form method="GET" action="{{ route('admin.promotions.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-4">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tìm theo tên đợt sale..." value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Trạng thái --</option>
                <option value="running" @selected(($filters['status'] ?? '') === 'running')>Đang diễn ra</option>
                <option value="upcoming" @selected(($filters['status'] ?? '') === 'upcoming')>Sắp diễn ra</option>
                <option value="sold_out" @selected(($filters['status'] ?? '') === 'sold_out')>Hết suất</option>
                <option value="ended" @selected(($filters['status'] ?? '') === 'ended')>Đã kết thúc</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Đang tắt</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="scope" class="form-select form-select-sm">
                <option value="">-- Phạm vi áp dụng --</option>
                @foreach (\App\Models\Promotion::SCOPES as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['scope'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button class="btn btn-sm btn-dark flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-sm btn-outline-secondary">Xóa</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 48px;">#</th>
                    <th>Tên đợt sale</th>
                    <th class="text-center">Mức giảm</th>
                    <th class="text-center">Suất mua</th>
                    <th>Phạm vi áp dụng</th>
                    <th>Thời gian áp dụng</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center" style="width: 170px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promotions as $promo)
                    <tr>
                        <td class="text-center">{{ $promotions->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $promo->name }}</div>
                            @if ($promo->description)
                                <div class="text-secondary small">{{ \Illuminate\Support\Str::limit($promo->description, 70) }}</div>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="badge bg-danger fs-6">{{ $promo->discount_label }}</span>
                        </td>
                        <td class="text-center text-nowrap small">
                            @if ($promo->max_uses !== null)
                                <span class="fw-semibold">{{ $promo->used_count }} / {{ $promo->max_uses }}</span>
                                <div class="text-secondary" style="font-size: 11px;">Còn {{ $promo->remaining_uses }}</div>
                            @else
                                <span class="text-secondary">{{ $promo->used_count }} / ∞</span>
                            @endif
                        </td>
                        <td>{{ $promo->scope_label }}</td>
                        <td class="small text-nowrap">
                            <div><i class="bi bi-play-circle text-success me-1"></i>{{ $promo->start_at?->format('d/m/Y H:i') }}</div>
                            <div><i class="bi bi-stop-circle text-danger me-1"></i>{{ $promo->end_at?->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="badge bg-{{ $promo->status_color }}">{{ $promo->status_label }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <form action="{{ route('admin.promotions.toggle', $promo) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $promo->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $promo->is_active ? 'Tạm tắt đợt sale' : 'Bật lại đợt sale' }}">
                                        <i class="bi {{ $promo->is_active ? 'bi-pause-fill' : 'bi-play-fill' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-sm btn-outline-primary" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.promotions.destroy', $promo) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Xóa đợt sale &quot;{{ addslashes($promo->name) }}&quot;?')">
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
                            Chưa có đợt sale nào. Hãy bấm <strong>Tạo đợt sale</strong> để bắt đầu chương trình khuyến mãi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $promotions->links() }}
    </div>
@endsection
