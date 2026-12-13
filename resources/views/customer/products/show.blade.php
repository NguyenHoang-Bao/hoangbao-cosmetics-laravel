@extends('layouts.app')

@section('title', $product->name)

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

                <div class="d-flex align-items-center gap-2 hb-mb-5 hb-text-sm">
                    <div class="d-flex hb-text-amber-400">
                        @for($i = 0; $i < 5; $i++)<i data-icon="BsStarFill" data-size="14"></i>@endfor
                    </div>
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
