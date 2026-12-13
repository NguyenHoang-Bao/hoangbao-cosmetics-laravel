@extends('layouts.app')

@section('title', $currentPromotion->name ?? $currentCat->name ?? ($sale ? 'Đang sale' : 'Sản phẩm'))

@php
    // Giữ lại các bộ lọc khác khi đổi 1 bộ lọc: $filterUrl(['category' => 'son-moi'])
    $filterUrl = function (array $change) {
        $params = array_merge(request()->except('page'), $change);
        $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
        return route('products.index', $params);
    };

    $crumbs = [];
    if ($currentCat || $currentPromotion || $keyword !== '' || $sale) {
        $crumbs[] = ['label' => 'Sản phẩm', 'url' => route('products.index')];
    }
    if ($currentPromotion) $crumbs[] = ['label' => $currentPromotion->name];
    elseif ($sale)         $crumbs[] = ['label' => 'Đang sale'];
    if ($currentCat)       $crumbs[] = ['label' => $currentCat->name];
    if ($keyword !== '')   $crumbs[] = ['label' => 'Tìm kiếm: "' . $keyword . '"'];
    if (empty($crumbs))    $crumbs[] = ['label' => 'Sản phẩm'];

    $hasFilter = $currentCat || $currentBrand || $currentPromotion || $price || $sale || $keyword !== '';
@endphp

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">

        @include('layouts.partials.breadcrumb', ['items' => $crumbs])

        <div class="d-flex hb-flex-col hb-lg-flex-row hb-gap-8 hb-mt-4">

            {{-- ===== Cột trái: Danh mục & lọc giá ===== --}}
            <aside class="hb-w-full hb-lg-w-1-4 hb-lg-sticky hb-lg-top-90px align-self-start">
                <h5 class="hb-font-bold text-uppercase hb-mb-4 hb-tracking-wide hb-text-gray-900">Danh Mục</h5>
                <a href="{{ $filterUrl(['category' => null]) }}" class="d-block w-100 text-start hb-font-bold hb-mb-4 py-2 hb-border-b hb-transition-colors {{ !$currentCat ? 'hb-text-rose-600 hb-border-rose-600' : 'hb-text-gray-900 hb-border-gray-200 hb-hover-text-rose-600' }}">
                    TẤT CẢ SẢN PHẨM
                </a>

                <div class="hb-mb-8 hb-border hb-border-gray-200 hb-bg-white hb-rounded-md">
                    <button type="button" data-accordion="cats" class="w-100 d-flex justify-content-between align-items-center hb-py-3 hb-px-4 fw-bold text-uppercase hb-text-gray-900 hb-hover-text-rose-600 hb-transition-colors hb-cursor-pointer">
                        Loại sản phẩm
                        <i data-icon="BsChevronDown" data-size="14" class="hb-transition-transform hb-duration-300 hb-rotate-180"></i>
                    </button>
                    <div data-accordion-body="cats" class="overflow-hidden hb-transition-all hb-duration-300 hb-max-h-800px">
                        <ul class="hb-px-4 hb-pb-3 hb-space-y-2 list-unstyled mb-0">
                            @foreach($categories as $cat)
                                @php $active = $currentCat && $currentCat->id === $cat->id; @endphp
                                <li>
                                    <a href="{{ $filterUrl(['category' => $cat->slug]) }}" class="d-flex justify-content-between align-items-center fw-medium hb-transition-colors hb-cursor-pointer text-start {{ $active ? 'hb-text-rose-600 fw-bold' : 'hb-text-gray-600 hb-hover-text-rose-600' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="hb-text-xs {{ $active ? 'hb-text-rose-500' : 'hb-text-gray-400' }}">({{ $cat->products_count }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <h5 class="hb-font-bold text-uppercase hb-mb-4 hb-tracking-wide hb-text-gray-900">Lọc Thêm</h5>
                <div class="hb-border hb-border-gray-200 hb-bg-white hb-rounded-md">
                    <button type="button" data-accordion="price" class="w-100 d-flex justify-content-between align-items-center hb-py-3 hb-px-4 fw-bold text-uppercase hb-text-gray-900 hb-hover-text-rose-600 hb-transition-colors hb-cursor-pointer">
                        Mức Giá
                        <i data-icon="BsChevronDown" data-size="14" class="hb-transition-transform hb-duration-300 hb-rotate-180"></i>
                    </button>
                    <div data-accordion-body="price" class="overflow-hidden hb-transition-all hb-duration-300 hb-max-h-800px">
                        <div class="px-3 pb-3 hb-space-y-3">
                            @foreach(['' => ['label' => 'Tất cả']] + $priceRanges as $key => $range)
                                @php $active = ($price ?? '') === $key; @endphp
                                <a href="{{ $filterUrl(['price' => $key]) }}" class="d-flex align-items-center text-decoration-none">
                                    <input type="radio" tabindex="-1" {{ $active ? 'checked' : '' }} class="hb-w-4 hb-h-4 hb-accent-rose-600 hb-cursor-pointer pe-none">
                                    <span class="hb-ml-2 hb-cursor-pointer hb-transition-colors {{ $active ? 'hb-text-rose-600 fw-bold' : 'hb-text-gray-600 hb-hover-text-gray-900' }}">{{ $range['label'] }}</span>
                                </a>
                            @endforeach
                            <a href="{{ $filterUrl(['sale' => $sale ? null : 1]) }}" class="d-flex align-items-center text-decoration-none pt-2 hb-border-t hb-border-gray-100">
                                <input type="checkbox" tabindex="-1" {{ $sale ? 'checked' : '' }} class="hb-w-4 hb-h-4 hb-accent-rose-600 hb-cursor-pointer pe-none">
                                <span class="hb-ml-2 hb-cursor-pointer hb-transition-colors {{ $sale ? 'hb-text-rose-600 fw-bold' : 'hb-text-gray-600 hb-hover-text-gray-900' }}">Chỉ sản phẩm đang giảm giá</span>
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- ===== Cột phải: Danh sách sản phẩm ===== --}}
            <div class="hb-w-full hb-lg-w-3-4">

                {{-- Banner đợt sale khi đang lọc theo ?promotion=... --}}
                @if($currentPromotion)
                    <div class="hb-bg-pink-50 hb-border hb-border-rose-200 hb-rounded-2xl p-4 hb-mb-6 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 hb-mb-1">
                                <span class="badge bg-danger">{{ $currentPromotion->discount_label }}</span>
                                <h2 class="hb-text-xl hb-font-extrabold hb-text-rose-600 mb-0 text-uppercase">{{ $currentPromotion->name }}</h2>
                            </div>
                            @if($currentPromotion->description)
                                <p class="hb-text-sm hb-text-gray-600 mb-1">{{ $currentPromotion->description }}</p>
                            @endif
                            <p class="hb-text-xs hb-text-gray-500 mb-0">
                                Thời gian áp dụng: <strong>{{ $currentPromotion->start_at?->format('d/m/Y H:i') }}</strong> – <strong>{{ $currentPromotion->end_at?->format('d/m/Y H:i') }}</strong>
                            </p>
                        </div>
                        <a href="{{ $filterUrl(['promotion' => null]) }}" class="hb-chip">Bỏ lọc đợt sale <i data-icon="X" data-size="12"></i></a>
                    </div>
                @endif

                {{-- Thanh lọc thương hiệu + sắp xếp (GET form, giữ lại các bộ lọc khác) --}}
                <form method="GET" action="{{ route('products.index') }}" class="d-flex flex-wrap hb-justify-between align-items-center hb-gap-4 hb-sm-gap-6 hb-mb-6 pb-3 hb-border-b hb-border-gray-200">
                    @foreach(['q' => $keyword, 'category' => $currentCat?->slug, 'promotion' => $currentPromotion?->slug, 'price' => $price, 'sale' => $sale ? 1 : null] as $name => $val)
                        @if($val !== null && $val !== '')
                            <input type="hidden" name="{{ $name }}" value="{{ $val }}">
                        @endif
                    @endforeach

                    <p class="mb-0 hb-text-sm hb-text-gray-600 me-auto">
                        Tìm thấy <strong class="hb-text-gray-900">{{ $products->total() }}</strong> sản phẩm
                    </p>

                    <div class="d-flex align-items-center hb-gap-2 hb-sm-gap-3">
                        <label class="hb-text-gray-600 fw-medium text-nowrap hb-text-sm" for="brandSelect">Thương hiệu:</label>
                        <select id="brandSelect" name="brand" data-autosubmit class="hb-border hb-border-gray-300 hb-text-gray-700 hb-text-sm hb-rounded-md hb-focus-ring-rose-500 hb-focus-border-rose-500 d-block p-2 hb-cursor-pointer hb-outline-none hb-bg-white hb-min-w-150px">
                            <option value="">Tất cả thương hiệu</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->id }}" @selected($currentBrand && $currentBrand->id === $b->id)>{{ $b->name }} ({{ $b->products_count }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center hb-gap-2 hb-sm-gap-3">
                        <label class="hb-text-gray-600 fw-medium text-nowrap hb-text-sm" for="sortSelect">Sắp xếp:</label>
                        <select id="sortSelect" name="sort" data-autosubmit class="hb-border hb-border-gray-300 hb-text-gray-700 hb-text-sm hb-rounded-md hb-focus-ring-rose-500 hb-focus-border-rose-500 d-block p-2 hb-cursor-pointer hb-outline-none hb-bg-white">
                            @foreach($sorts as $key => $label)
                                <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <noscript><button class="btn btn-sm btn-dark">Lọc</button></noscript>
                </form>

                {{-- Các bộ lọc đang áp dụng (bấm để bỏ) --}}
                @if($hasFilter)
                    <div class="d-flex flex-wrap align-items-center gap-2 hb-mb-6">
                        <span class="hb-text-xs hb-text-gray-500 fw-semibold text-uppercase">Đang lọc:</span>
                        @if($keyword !== '')
                            <a href="{{ $filterUrl(['q' => null]) }}" class="hb-chip">Từ khóa: "{{ $keyword }}" <i data-icon="X" data-size="12"></i></a>
                        @endif
                        @if($currentCat)
                            <a href="{{ $filterUrl(['category' => null]) }}" class="hb-chip">{{ $currentCat->name }} <i data-icon="X" data-size="12"></i></a>
                        @endif
                        @if($currentBrand)
                            <a href="{{ $filterUrl(['brand' => null]) }}" class="hb-chip">{{ $currentBrand->name }} <i data-icon="X" data-size="12"></i></a>
                        @endif
                        @if($price)
                            <a href="{{ $filterUrl(['price' => null]) }}" class="hb-chip">{{ $priceRanges[$price]['label'] }} <i data-icon="X" data-size="12"></i></a>
                        @endif
                        @if($currentPromotion)
                            <a href="{{ $filterUrl(['promotion' => null]) }}" class="hb-chip">Đợt sale: {{ $currentPromotion->name }} <i data-icon="X" data-size="12"></i></a>
                        @endif
                        @if($sale)
                            <a href="{{ $filterUrl(['sale' => null]) }}" class="hb-chip">Đang giảm giá <i data-icon="X" data-size="12"></i></a>
                        @endif
                        <a href="{{ route('products.index') }}" class="hb-text-xs fw-semibold hb-text-rose-600 text-decoration-underline ms-1">Xóa tất cả</a>
                    </div>
                @endif

                @if($products->count())
                    <div class="d-grid hb-grid-cols-2 hb-lg-grid-cols-3 gap-4">
                        @foreach($products as $product)
                            @include('layouts.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    {{ $products->onEachSide(1)->links('vendor.pagination.hb') }}
                @else
                    <div class="hb-bg-white hb-border hb-border-gray-200 hb-rounded-2xl p-5 text-center">
                        <div class="hb-w-16 hb-h-16 rounded-pill hb-bg-rose-50 hb-text-rose-500 d-flex align-items-center justify-content-center mx-auto hb-mb-4">
                            <i data-icon="Search" data-size="28"></i>
                        </div>
                        <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-2">Không tìm thấy sản phẩm phù hợp</h3>
                        <p class="hb-text-sm hb-text-gray-500 hb-mb-6">Thử đổi từ khóa, chọn danh mục hoặc thương hiệu khác nhé.</p>
                        <a href="{{ route('products.index') }}" class="d-inline-flex align-items-center gap-2 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-px-6 hb-py-3 hb-rounded-lg fw-bold hb-text-sm hb-transition-colors">
                            Xem tất cả sản phẩm <i data-icon="ChevronRight" data-size="16"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
