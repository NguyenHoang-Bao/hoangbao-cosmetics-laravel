@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá')

@section('breadcrumb')
    <li class="breadcrumb-item active">Đánh giá</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý đánh giá sản phẩm</h5>
            <p class="text-secondary small mb-0">Xem, phản hồi hoặc xóa đánh giá của khách hàng.</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Tổng đánh giá</div>
                <div class="fs-5 fw-bold">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Điểm trung bình</div>
                <div class="fs-5 fw-bold text-warning">{{ number_format($stats['average'], 1) }} / 5 ★</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Chưa phản hồi</div>
                <div class="fs-5 fw-bold {{ $stats['unreplied'] > 0 ? 'text-danger' : 'text-secondary' }}">{{ $stats['unreplied'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Đánh giá thấp (1–2 sao)</div>
                <div class="fs-5 fw-bold {{ $stats['low'] > 0 ? 'text-danger' : 'text-secondary' }}">{{ $stats['low'] }}</div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Sản phẩm, khách hàng hoặc nội dung đánh giá..." value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="col-6 col-md-3">
            <select name="rating" class="form-select form-select-sm">
                <option value="">-- Tất cả số sao --</option>
                @for ($star = 5; $star >= 1; $star--)
                    <option value="{{ $star }}" @selected(($filters['rating'] ?? '') == $star)>{{ $star }} sao</option>
                @endfor
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex gap-2">
            <button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-search"></i> Tìm</button>
            @if (array_filter($filters, fn ($v) => $v !== null && $v !== ''))
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Sản phẩm</th>
                    <th>Khách hàng</th>
                    <th class="text-center">Đánh giá</th>
                    <th>Nội dung &amp; Phản hồi</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td style="min-width: 180px;">
                            @if ($review->product)
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $review->product->thumbnail_url }}" alt="{{ $review->product->name }}"
                                         width="42" height="42" class="rounded border object-fit-cover flex-shrink-0"
                                         onerror="this.onerror=null;this.src='{{ \App\Models\Product::PLACEHOLDER_IMAGE }}'">
                                    <a href="{{ route('admin.products.show', $review->product) }}"
                                       class="fw-semibold text-dark text-decoration-none">
                                        {{ $review->product->name }}
                                    </a>
                                </div>
                            @else
                                <span class="text-secondary">Sản phẩm đã xóa</span>
                            @endif
                        </td>
                        <td>
                            @if ($review->user)
                                <a href="{{ route('admin.users.show', $review->user) }}"
                                   class="fw-medium text-dark text-decoration-none">{{ $review->user->name }}</a>
                                <div class="text-secondary">{{ $review->user->email }}</div>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'text-warning' : 'text-secondary opacity-25' }}">★</span>
                            @endfor
                            <div class="mt-1">
                                <span @class([
                                    'badge',
                                    'bg-danger' => $review->rating <= 2,
                                    'bg-warning text-dark' => $review->rating === 3,
                                    'bg-success' => $review->rating >= 4,
                                ])>{{ $review->rating }} sao</span>
                            </div>
                            <div class="text-secondary mt-1">{{ $review->created_at?->format('d/m/Y H:i') }}</div>
                        </td>
                        <td style="min-width: 280px; max-width: 420px;">
                            <p class="mb-2 text-break">{!! nl2br(e($review->comment)) !!}</p>
                            <form action="{{ route('admin.reviews.reply', $review) }}" method="POST">
                                @csrf
                                <textarea name="admin_reply" class="form-control form-control-sm mb-2" rows="2" maxlength="1000"
                                          placeholder="Nhập phản hồi của shop..." required>{{ $review->admin_reply }}</textarea>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <button type="submit" class="btn btn-sm btn-dark py-0">
                                        <i class="bi bi-chat-left-text"></i>
                                        {{ $review->admin_reply ? 'Cập nhật phản hồi' : 'Gửi phản hồi' }}
                                    </button>
                                    @if ($review->replied_at)
                                        <span class="text-secondary">{{ $review->replied_at->format('d/m/Y H:i') }}</span>
                                    @endif
                                </div>
                            </form>
                        </td>
                        <td class="text-center text-nowrap">
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa đánh giá này? Hành động không thể hoàn tác.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0" title="Xóa đánh giá">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Không có đánh giá nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $reviews->links() }}
    </div>
@endsection
