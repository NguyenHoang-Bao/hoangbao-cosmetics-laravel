@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
        @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Giỏ hàng']]])

        @if($items->isEmpty())
            {{-- Giỏ trống (giống checkout.html bản HTML) --}}
            <div class="d-flex justify-content-center hb-py-16">
                <div class="hb-card hb-card-body text-center w-100" style="max-width: 448px;">
                    <div class="hb-w-16 hb-h-16 rounded-pill hb-bg-rose-50 hb-text-rose-500 d-flex align-items-center justify-content-center mx-auto hb-mb-4">
                        <i data-icon="ShoppingBag" data-size="30"></i>
                    </div>
                    <h2 class="hb-text-xl fw-bold hb-text-gray-900 hb-mb-2">Giỏ hàng của bạn đang trống</h2>
                    <p class="hb-text-sm hb-text-gray-500 hb-mb-6">Hãy lựa chọn những sản phẩm mỹ phẩm yêu thích trước khi tiến hành thanh toán nhé!</p>
                    <a href="{{ route('products.index') }}" class="hb-btn hb-btn-primary w-100">Khám Phá Sản Phẩm Ngay <i data-icon="ChevronRight" data-size="16"></i></a>
                </div>
            </div>
        @else
            <h1 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-mb-6">Giỏ hàng <span class="hb-text-gray-400 hb-text-lg fw-semibold">({{ $items->sum('quantity') }} sản phẩm)</span></h1>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="hb-card">
                        @foreach($items as $item)
                            <div class="d-flex gap-3 align-items-center hb-card-body {{ $loop->last ? '' : 'border-bottom' }}">
                                <a href="{{ route('products.show', $item->product) }}">
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="hb-thumb" onerror="imgFallback(this)">
                                </a>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    @if($item->product->brand)
                                        <div class="hb-text-11px fw-semibold hb-text-gray-400 text-uppercase">{{ $item->product->brand->name }}</div>
                                    @endif
                                    <a href="{{ route('products.show', $item->product) }}" class="d-block fw-semibold hb-text-gray-900 hb-hover-text-rose-600 text-truncate">{{ $item->product->name }}</a>
                                    <div class="hb-text-sm hb-text-rose-600 fw-bold mt-1 d-flex align-items-center flex-wrap gap-2">
                                        <span>{{ number_format($item->unit_price ?? $item->product->final_price, 0, ',', '.') }}₫</span>
                                        @if($item->product->on_sale)
                                            <span class="hb-text-gray-400 text-decoration-line-through fw-normal hb-text-xs">{{ number_format($item->product->display_original_price, 0, ',', '.') }}₫</span>
                                        @endif
                                        @if(!empty($item->promotion))
                                            <span class="badge bg-warning text-dark" style="font-size: 10px;">{{ $item->promotion->name }}</span>
                                        @endif
                                    </div>
                                    @if($item->quantity >= $item->product->stock)
                                        <div class="hb-text-xs text-danger mt-1">Tối đa {{ $item->product->stock }} sản phẩm trong kho</div>
                                    @endif

                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                                        <form action="{{ route('cart.update', $item->product) }}" method="POST" class="m-0">
                                            @csrf @method('PATCH')
                                            <div class="hb-qty" data-qty data-qty-submit>
                                                <button type="button" data-qty-step="-1" aria-label="Giảm">−</button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" onchange="this.form.submit()">
                                                <button type="button" data-qty-step="1" aria-label="Tăng">+</button>
                                            </div>
                                        </form>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fw-bold hb-text-gray-900">{{ number_format($item->subtotal, 0, ',', '.') }}₫</span>
                                            <form action="{{ route('cart.remove', $item->product) }}" method="POST" class="m-0">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="hb-btn hb-btn-ghost-danger" title="Xóa khỏi giỏ"><i data-icon="X" data-size="16"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('products.index') }}" class="hb-text-sm fw-semibold hb-text-gray-600 hb-hover-text-rose-600 d-flex align-items-center gap-1"><i data-icon="ArrowLeft" data-size="16"></i> Tiếp tục mua sắm</a>
                        <form action="{{ route('cart.clear') }}" method="POST" class="m-0" onsubmit="return confirm('Xóa toàn bộ giỏ hàng?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="hb-btn hb-btn-ghost-danger hb-text-sm">Xóa tất cả</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="hb-card hb-card-body position-sticky" style="top: 140px;">
                        <h2 class="hb-text-lg fw-bold hb-mb-4">Tóm tắt đơn hàng</h2>
                        <div class="hb-summary-row"><span>Tạm tính</span><span class="fw-semibold hb-text-gray-900">{{ number_format($total, 0, ',', '.') }}₫</span></div>
                        <div class="hb-summary-row"><span>Phí vận chuyển</span><span class="fw-semibold text-success">Miễn phí</span></div>
                        <div class="hb-summary-total">
                            <span class="fw-bold">Tổng cộng</span>
                            <span class="hb-text-2xl hb-font-extrabold hb-text-rose-600">{{ number_format($total, 0, ',', '.') }}₫</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="hb-btn hb-btn-primary w-100 mt-4">Tiến hành thanh toán <i data-icon="ChevronRight" data-size="16"></i></a>
                        <div class="d-flex align-items-center gap-2 hb-text-xs hb-text-gray-500 mt-3 justify-content-center">
                            <i data-icon="ShieldCheck" data-size="14" class="text-success"></i> Cam kết 100% chính hãng
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</main>
@endsection
