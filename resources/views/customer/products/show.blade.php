@extends('layouts.app')

@section('title', $product->name)

@push('styles')
<style>
    .hb-review-stars { display: inline-flex; flex-direction: row-reverse; gap: 2px; }
    .hb-review-stars input { position: absolute; opacity: 0; width: 0; height: 0; }
    .hb-review-stars label { font-size: 30px; line-height: 1; color: #d1d5db; cursor: pointer; transition: color .15s; }
    .hb-review-stars input:checked ~ label,
    .hb-review-stars label:hover,
    .hb-review-stars label:hover ~ label { color: #f59e0b; }
    .hb-review-avatar {
        width: 38px; height: 38px; border-radius: 50%;
        background: #fff1f2; color: #e11d48; font-weight: 700;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<main class="hb-bg-white hb-text-gray-900 min-vh-100 hb-py-10">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8 hb-max-w-7xl">

        @include('layouts.partials.breadcrumb', ['items' => array_filter([
            ['label' => 'Sản phẩm', 'url' => route('products.index')],
            $product->category ? ['label' => $product->category->name, 'url' => route('products.index', ['category' => $product->category->slug])] : null,
            ['label' => $product->name],
        ])])

        <div class="d-flex hb-flex-col hb-lg-flex-row hb-gap-10 hb-lg-gap-14">
            {{-- Ảnh sản phẩm --}}
            <div class="hb-lg-w-1-2 d-flex flex-column gap-3">
                <div class="position-relative w-100 hb-aspect-square hb-bg-gray-50 hb-rounded-2xl hb-border hb-border-gray-200 d-flex align-items-center justify-content-center p-3 overflow-hidden">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-contain hb-transition-transform hb-duration-300 hb-hover-scale-105" onerror="imgFallback(this)">
                    @if($product->discount_percent > 0)
                        <span class="position-absolute hb-top-4 hb-left-4 hb-bg-rose-500 text-white hb-font-bold hb-text-xs text-uppercase hb-px-2_5 hb-py-1 hb-rounded-md hb-shadow-sm">-{{ $product->discount_percent }}%</span>
                    @endif
                    @if($product->in_stock)
                        <span class="position-absolute hb-top-4 hb-right-4 hb-bg-emerald-50 hb-text-emerald-700 hb-font-medium hb-text-xs hb-px-2_5 hb-py-1 hb-rounded-md hb-border hb-border-emerald-200">Còn hàng</span>
                    @else
                        <span class="position-absolute hb-top-4 hb-right-4 bg-dark text-white hb-font-medium hb-text-xs hb-px-2_5 hb-py-1 hb-rounded-md">Hết hàng</span>
                    @endif
                </div>
            </div>

            {{-- Thông tin & mua hàng --}}
            <div class="hb-lg-w-1-2 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center hb-gap-3 hb-mb-2">
                    @if($product->brand)
                        <a href="{{ route('products.index', ['brand' => $product->brand->id]) }}" class="hb-text-xs hb-font-bold text-uppercase hb-tracking-wider hb-text-rose-600 hb-bg-rose-50 hb-px-3 hb-py-1 rounded-pill hb-border hb-border-rose-100">{{ $product->brand->name }}</a>
                    @endif
                    <span class="hb-text-xs hb-text-gray-400 hb-font-mono">Mã SP: HB-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <h1 class="hb-text-2xl hb-sm-text-3xl hb-font-bold hb-text-gray-900 hb-leading-snug hb-mb-3">{{ $product->name }}</h1>

                <div class="d-flex align-items-center gap-2 hb-mb-5 hb-text-sm flex-wrap">
                    <div class="d-flex hb-gap-0_5">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-icon="BsStarFill" data-size="14" class="{{ $i <= round($averageRating) ? 'hb-text-amber-400' : 'hb-text-gray-300' }}"></i>
                        @endfor
                    </div>
                    <a href="#reviews" class="hb-text-gray-500 hb-hover-text-rose-600 hb-text-xs text-decoration-none">
                        @if($reviewCount > 0)
                            {{ number_format($averageRating, 1) }} ({{ $reviewCount }} đánh giá)
                        @else
                            Chưa có đánh giá
                        @endif
                    </a>
                    <span class="hb-text-gray-400">|</span>
                    @if($product->category)
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hb-text-gray-500 hb-hover-text-rose-600">{{ $product->category->name }}</a>
                        <span class="hb-text-gray-400">|</span>
                    @endif
                    <span class="hb-text-emerald-600 hb-text-xs fw-medium hb-bg-emerald-50 hb-px-2 hb-py-0_5 hb-rounded">Chính hãng 100%</span>
                </div>

                <div class="hb-bg-rose-50-40 p-3 hb-rounded-xl hb-border hb-border-rose-100 hb-mb-6">
                    @if($product->active_promotion)
                        <div class="d-flex flex-wrap align-items-center gap-2 hb-mb-2">
                            <span class="badge bg-danger text-uppercase">{{ $product->active_promotion->name }}</span>
                            @if($product->active_promotion->max_uses !== null)
                                <span class="badge bg-warning text-dark">Còn {{ $product->active_promotion->remaining_uses }}/{{ $product->active_promotion->max_uses }} suất</span>
                            @endif
                            <span class="hb-text-xs hb-text-rose-600 fw-semibold">
                                Áp dụng đến {{ $product->active_promotion->end_at?->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    @endif
                    <div class="d-flex flex-wrap align-items-baseline hb-gap-3">
                        <span class="hb-text-3xl hb-font-extrabold hb-text-rose-600">{{ number_format($product->final_price, 0, ',', '.') }}₫</span>
                        @if($product->on_sale)
                            <span class="hb-text-base hb-text-gray-400 text-decoration-line-through">{{ number_format($product->display_original_price, 0, ',', '.') }}₫</span>
                            <span class="hb-text-xs fw-bold hb-text-rose-700 hb-bg-rose-100 hb-px-2 hb-py-0_5 rounded-pill">Tiết kiệm {{ $product->discount_percent }}%</span>
                        @endif
                    </div>
                </div>

                @if($product->description)
                    <div class="hb-mb-6 p-3 hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200">
                        <h4 class="hb-text-xs text-uppercase hb-font-bold hb-text-gray-800 hb-tracking-wider hb-mb-2 d-flex align-items-center hb-gap-1_5">
                            <i data-icon="Sparkles" data-size="14" class="hb-text-rose-500"></i> Mô tả nhanh:
                        </h4>
                        <p class="hb-text-xs hb-sm-text-sm hb-text-gray-600 mb-0">{{ \Illuminate\Support\Str::limit($product->description, 220) }}</p>
                    </div>
                @endif

                @if($product->in_stock)
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="hb-mb-6">
                            <label class="d-block hb-text-xs hb-font-bold text-uppercase hb-tracking-wider hb-text-gray-700 hb-mb-2" for="qty-input">Số lượng:</label>
                            <div class="d-flex align-items-center gap-3">
                                <div data-qty class="d-flex align-items-center hb-border hb-border-gray-300 hb-rounded-lg overflow-hidden hb-bg-white hb-shadow-2xs">
                                    <button type="button" data-qty-step="-1" class="hb-w-10 hb-h-10 d-flex align-items-center justify-content-center hb-text-lg fw-bold hb-text-gray-600 hb-hover-bg-gray-100 hb-transition-colors">-</button>
                                    <input id="qty-input" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="hb-w-12 hb-h-10 text-center hb-text-sm hb-font-semibold hb-border-x hb-border-gray-200 hb-focus-outline-none border-0">
                                    <button type="button" data-qty-step="1" class="hb-w-10 hb-h-10 d-flex align-items-center justify-content-center hb-text-lg fw-bold hb-text-gray-600 hb-hover-bg-gray-100 hb-transition-colors">+</button>
                                </div>
                                @php $avail = $product->availableStock(); @endphp
                                <span class="hb-text-xs hb-text-gray-500">
                                    @if($avail <= 0)
                                        <span class="text-danger fw-semibold">Tạm hết suất đặt (đang có đơn chờ duyệt)</span>
                                    @elseif($avail < config('shop.low_stock'))
                                        <span class="text-danger fw-semibold">Chỉ còn {{ $avail }} sản phẩm khả dụng</span>
                                    @else
                                        (Còn {{ $avail }} sản phẩm khả dụng)
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="d-grid hb-grid-cols-1 hb-sm-grid-cols-2 hb-gap-3 hb-mb-6">
                            <button type="submit" class="w-100 hb-bg-rose-50 hb-hover-bg-rose-100 hb-text-rose-600 hb-border hb-border-rose-300 hb-font-bold hb-py-3_5 hb-px-4 hb-rounded-xl text-uppercase hb-tracking-wider hb-transition-all d-flex justify-content-center align-items-center gap-2 hb-text-sm hb-shadow-sm">
                                <i data-icon="BsCartPlus" data-size="18"></i> Thêm Vào Giỏ
                            </button>
                            <button type="submit" name="buy_now" value="1" class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-3_5 hb-px-4 hb-rounded-xl text-uppercase hb-tracking-wider hb-transition-all d-flex justify-content-center align-items-center gap-2 hb-text-sm hb-shadow-md hb-shadow-rose-200 border-0">
                                <i data-icon="Zap" data-size="18"></i> Mua Ngay
                            </button>
                        </div>
                    </form>
                @else
                    <div class="hb-mb-6 p-3 hb-rounded-xl bg-light border text-center">
                        <p class="fw-bold hb-text-gray-800 mb-1">Sản phẩm tạm hết hàng</p>
                        <p class="hb-text-sm hb-text-gray-500 mb-0">Vui lòng quay lại sau hoặc <a href="{{ route('contact') }}" class="hb-text-rose-600 fw-semibold">liên hệ</a> để được báo khi có hàng.</p>
                    </div>
                @endif

                <div class="d-grid hb-grid-cols-3 gap-2 pt-3 hb-border-t hb-border-gray-200 text-center">
                    <div class="p-2">
                        <i data-icon="ShieldCheck" data-size="22" class="hb-text-rose-500 mx-auto hb-mb-1 d-block"></i>
                        <p class="hb-text-11px fw-semibold hb-text-gray-800 mb-0">100% Chính Hãng</p>
                    </div>
                    <div class="p-2 hb-border-x hb-border-gray-100">
                        <i data-icon="Truck" data-size="22" class="hb-text-rose-500 mx-auto hb-mb-1 d-block"></i>
                        <p class="hb-text-11px fw-semibold hb-text-gray-800 mb-0">Giao Toàn Quốc</p>
                    </div>
                    <div class="p-2">
                        <i data-icon="RotateCcw" data-size="22" class="hb-text-rose-500 mx-auto hb-mb-1 d-block"></i>
                        <p class="hb-text-11px fw-semibold hb-text-gray-800 mb-0">Đổi Trả 7 Ngày</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mô tả, Công dụng & Thành phần chi tiết --}}
        <div class="hb-mt-16 hb-pt-8 hb-border-t hb-border-gray-200">
            <div class="hb-max-w-4xl mx-auto hb-text-gray-700 hb-leading-relaxed d-flex flex-column gap-4">
                <div>
                    <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-3 d-flex align-items-center gap-2">
                        <i data-icon="BookOpen" data-size="20" class="hb-text-rose-500"></i> Mô tả sản phẩm
                    </h3>
                    <p class="hb-text-sm hb-sm-text-base hb-text-gray-600 hb-leading-relaxed hb-whitespace-pre-line hb-bg-gray-50-60 hb-p-5 hb-rounded-xl hb-border hb-border-gray-200 mb-0">{{ $product->description ?: 'Đang cập nhật mô tả cho sản phẩm này.' }}</p>
                </div>
                @if($product->usage)
                    <div>
                        <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-3 d-flex align-items-center gap-2">
                            <i data-icon="Sparkles" data-size="20" class="hb-text-rose-500"></i> Công dụng &amp; Hướng dẫn sử dụng
                        </h3>
                        <p class="hb-text-sm hb-sm-text-base hb-text-gray-600 hb-leading-relaxed hb-whitespace-pre-line hb-bg-gray-50-60 hb-p-5 hb-rounded-xl hb-border hb-border-gray-200 mb-0">{{ $product->usage }}</p>
                    </div>
                @endif
                @if($product->ingredients)
                    <div>
                        <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-3 d-flex align-items-center gap-2">
                            <i data-icon="ShieldCheck" data-size="20" class="hb-text-rose-500"></i> Thành phần chính
                        </h3>
                        <p class="hb-text-sm hb-sm-text-base hb-text-gray-600 hb-leading-relaxed hb-whitespace-pre-line hb-bg-gray-50-60 hb-p-5 hb-rounded-xl hb-border hb-border-gray-200 mb-0">{{ $product->ingredients }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Đánh giá sản phẩm --}}
        <div id="reviews" class="hb-mt-16 hb-pt-8 hb-border-t hb-border-gray-200">
            <div class="hb-max-w-4xl mx-auto">
                <div class="d-flex flex-wrap justify-content-between align-items-center hb-gap-3 hb-mb-6">
                    <h2 class="hb-text-xl hb-sm-text-2xl hb-font-bold hb-text-gray-900 mb-0 d-flex align-items-center gap-2">
                        <i data-icon="BsStarFill" data-size="20" class="hb-text-amber-400"></i> Đánh giá sản phẩm
                    </h2>
                    @if($reviewCount > 0)
                        <div class="d-flex align-items-center gap-2">
                            <span class="hb-text-2xl hb-font-extrabold hb-text-gray-900">{{ number_format($averageRating, 1) }}</span>
                            <div class="d-flex hb-gap-0_5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-icon="BsStarFill" data-size="16" class="{{ $i <= round($averageRating) ? 'hb-text-amber-400' : 'hb-text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="hb-text-sm hb-text-gray-500">({{ $reviewCount }} đánh giá)</span>
                        </div>
                    @endif
                </div>

                {{-- Form gửi đánh giá --}}
                @if($hasReviewed)
                    <div class="p-4 hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200 hb-mb-6 hb-text-sm hb-text-gray-600">
                        <i data-icon="BsCheckCircleFill" data-size="16" class="hb-text-emerald-600 me-1"></i>
                        Bạn đã đánh giá sản phẩm này rồi. Cảm ơn bạn!
                    </div>
                @elseif($canReview)
                    <div class="p-4 hb-sm-p-5 hb-rounded-xl hb-bg-white hb-border hb-border-gray-200 hb-shadow-2xs hb-mb-6">
                        <h3 class="hb-text-base hb-font-bold hb-text-gray-900 hb-mb-3">Viết đánh giá của bạn</h3>

                        @if($errors->any())
                            <div class="hb-form-errors hb-mb-4">
                                @foreach($errors->all() as $error)
                                    <div>• {{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('reviews.store', $product) }}" method="POST">
                            @csrf
                            <div class="hb-mb-4">
                                <label class="d-block hb-text-xs hb-font-bold hb-text-gray-700 hb-mb-2">
                                    Chọn số sao <span class="text-danger">*</span>
                                </label>
                                <div class="hb-review-stars">
                                    @for($star = 5; $star >= 1; $star--)
                                        <input type="radio" id="review-star-{{ $star }}" name="rating" value="{{ $star }}"
                                               @checked((int) old('rating') === $star) required>
                                        <label for="review-star-{{ $star }}" title="{{ $star }} sao">★</label>
                                    @endfor
                                </div>
                            </div>

                            <div class="hb-mb-4">
                                <label for="review-comment" class="d-block hb-text-xs hb-font-bold hb-text-gray-700 hb-mb-2">
                                    Nội dung đánh giá <span class="text-danger">*</span>
                                </label>
                                <textarea id="review-comment" name="comment" rows="4" required maxlength="1000"
                                          class="form-control hb-text-sm"
                                          placeholder="Chia sẻ cảm nhận của bạn về sản phẩm...">{{ old('comment') }}</textarea>
                            </div>

                            <button type="submit" class="hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-2_5 hb-px-5 hb-rounded-lg hb-text-sm hb-border-0 hb-transition-colors d-inline-flex align-items-center gap-2">
                                <i data-icon="BsStarFill" data-size="15"></i> Gửi đánh giá
                            </button>
                        </form>
                    </div>
                @elseif(!auth()->check())
                    <div class="p-4 hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200 hb-mb-6 hb-text-sm hb-text-gray-600">
                        Vui lòng <a href="{{ route('login') }}" class="hb-text-rose-600 hb-font-semibold">đăng nhập</a> và mua sản phẩm này để viết đánh giá.
                    </div>
                @elseif(auth()->user()->isCustomer())
                    <div class="p-4 hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200 hb-mb-6 hb-text-sm hb-text-gray-600">
                        Bạn cần có <strong>đơn hàng đã hoàn thành</strong> chứa sản phẩm này để viết đánh giá.
                    </div>
                @else
                    <div class="p-4 hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200 hb-mb-6 hb-text-sm hb-text-gray-600">
                        Chỉ khách hàng đã mua sản phẩm mới được viết đánh giá.
                    </div>
                @endif

                {{-- Danh sách đánh giá --}}
                @forelse($reviews as $review)
                    <div @class([
                        'p-4 hb-rounded-xl hb-border hb-mb-3',
                        'hb-bg-rose-50 hb-border-rose-200' => auth()->id() === $review->user_id,
                        'hb-bg-white hb-border-gray-200' => auth()->id() !== $review->user_id,
                    ])>
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap hb-mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="hb-review-avatar">{{ mb_strtoupper(mb_substr($review->user?->name ?? 'K', 0, 1)) }}</div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="hb-text-sm hb-font-bold hb-text-gray-900">{{ $review->user?->name ?? 'Khách hàng' }}</span>
                                        <span class="hb-text-10px fw-semibold hb-text-emerald-700 hb-bg-emerald-50 hb-px-2 hb-py-0_5 rounded-pill hb-border hb-border-emerald-200">Đã mua hàng</span>
                                        @if(auth()->id() === $review->user_id)
                                            <span class="hb-text-10px fw-semibold hb-text-rose-600">Đánh giá của bạn</span>
                                        @endif
                                    </div>
                                    <div class="hb-text-xs hb-text-gray-400">{{ $review->created_at?->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            <div class="d-flex hb-gap-0_5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-icon="BsStarFill" data-size="14" class="{{ $i <= $review->rating ? 'hb-text-amber-400' : 'hb-text-gray-300' }}"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="hb-text-sm hb-text-gray-700 hb-mb-0 hb-whitespace-pre-line">{!! nl2br(e($review->comment)) !!}</p>

                        @if($review->admin_reply)
                            <div class="hb-mt-3 p-3 hb-rounded-lg hb-bg-gray-50 hb-border hb-border-gray-200">
                                <div class="d-flex align-items-center gap-2 hb-mb-1">
                                    <span class="hb-text-xs hb-font-bold hb-text-rose-600">Phản hồi từ Shop</span>
                                    @if($review->replied_at)
                                        <span class="hb-text-10px hb-text-gray-400">• {{ $review->replied_at->format('d/m/Y H:i') }}</span>
                                    @endif
                                </div>
                                <p class="hb-text-sm hb-text-gray-600 hb-mb-0 hb-whitespace-pre-line">{!! nl2br(e($review->admin_reply)) !!}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-5 text-center hb-rounded-xl hb-bg-gray-50 hb-border hb-border-gray-200">
                        <i data-icon="BsStarFill" data-size="28" class="hb-text-gray-300 d-block mx-auto hb-mb-2"></i>
                        <p class="hb-text-sm hb-text-gray-500 mb-0">Chưa có đánh giá nào cho sản phẩm này.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Sản phẩm liên quan --}}
        @if($related->count())
            <div class="hb-mt-16">
                <div class="d-flex align-items-end justify-content-between hb-mb-6">
                    <h2 class="hb-text-xl hb-sm-text-2xl hb-font-bold text-uppercase hb-tracking-wide mb-0">Sản phẩm liên quan</h2>
                    <a href="{{ route('products.index', ['category' => $product->category?->slug]) }}" class="hb-text-sm fw-semibold hb-text-rose-600 d-flex align-items-center gap-1">Xem thêm <i data-icon="ChevronRight" data-size="14"></i></a>
                </div>
                <div class="d-grid hb-grid-cols-2 hb-lg-grid-cols-4 gap-4">
                    @foreach($related as $p)
                        @include('layouts.partials.product-card', ['product' => $p])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</main>
@endsection
