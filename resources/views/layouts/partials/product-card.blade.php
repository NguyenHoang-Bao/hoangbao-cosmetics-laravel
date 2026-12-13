{{-- Thẻ sản phẩm dùng ở trang danh mục / sản phẩm liên quan. Biến: $product --}}
<a href="{{ route('products.show', $product) }}" class="hb-bg-white hb-rounded-lg overflow-hidden hb-border hb-border-gray-200 hb-hover-shadow-lg hb-transition-shadow hb-group d-flex flex-column position-relative text-decoration-none">
    <div class="position-relative overflow-hidden hb-aspect-3-4 hb-bg-gray-100 flex-shrink-0">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="position-absolute hb-inset-0 w-100 h-100 object-fit-cover hb-transition-transform hb-duration-500 hb-ease-in-out hb-group-hover-scale-105" onerror="imgFallback(this)">
        @if($product->discount_percent > 0)
            <span class="position-absolute hb-top-2_5 hb-right-2_5 hb-bg-rose-500 text-white hb-text-11px hb-font-extrabold hb-px-2 hb-py-0_5 rounded-pill hb-shadow-md hb-z-10">-{{ $product->discount_percent }}%</span>
        @endif
        @if($product->active_promotion)
            <span class="position-absolute hb-top-2_5 hb-left-2_5 bg-warning text-dark hb-text-10px hb-font-extrabold hb-px-2 hb-py-0_5 rounded-pill hb-shadow-sm hb-z-10">SALE</span>
        @elseif(!$product->in_stock)
            <span class="position-absolute hb-top-2_5 hb-left-2_5 bg-dark text-white hb-text-11px hb-font-bold hb-px-2 hb-py-0_5 rounded-pill hb-z-10">Hết hàng</span>
        @endif
    </div>
    <div class="p-3 hb-flex-1 d-flex flex-column">
        @if($product->brand)
            <span class="hb-text-11px fw-semibold hb-text-gray-400 text-uppercase hb-tracking-wider hb-mb-1">{{ $product->brand->name }}</span>
        @endif
        <h3 class="hb-font-bold hb-text-gray-900 hb-mb-2 text-truncate hb-text-sm text-uppercase hb-tracking-wide" title="{{ $product->name }}">{{ $product->name }}</h3>
        <div class="d-flex align-items-baseline gap-2 hb-mb-4 flex-wrap">
            <span class="hb-text-rose-600 hb-font-extrabold hb-text-lg">{{ number_format($product->final_price, 0, ',', '.') }}₫</span>
            @if($product->on_sale)
                <span class="hb-text-gray-400 text-decoration-line-through hb-text-xs fw-medium">{{ number_format($product->display_original_price, 0, ',', '.') }}₫</span>
            @endif
        </div>
        @if($product->in_stock)
            <button type="button" data-add-url="{{ route('cart.add', $product) }}" class="hb-mt-auto w-100 hb-bg-gray-900 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-2_5 hb-rounded text-uppercase hb-text-sm hb-tracking-wider hb-transition-colors d-flex align-items-center justify-content-center gap-2 hb-cursor-pointer">
                <i data-icon="BsCart" data-size="16"></i> Thêm
            </button>
        @else
            <button type="button" disabled class="hb-mt-auto w-100 bg-secondary-subtle text-secondary hb-font-bold hb-py-2_5 hb-rounded text-uppercase hb-text-sm hb-tracking-wider d-flex align-items-center justify-content-center gap-2">
                Tạm hết hàng
            </button>
        @endif
    </div>
</a>
