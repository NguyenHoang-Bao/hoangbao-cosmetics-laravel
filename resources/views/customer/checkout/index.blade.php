@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
        @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Giỏ hàng', 'url' => route('cart.index')], ['label' => 'Thanh toán']]])

        <h1 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-mb-6">Thanh toán</h1>

        @guest
            <div class="hb-card hb-card-body mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="hb-text-sm hb-text-gray-600 d-flex align-items-center gap-2"><i data-icon="User" data-size="16" class="hb-text-rose-500 flex-shrink-0"></i><span> Bạn đang đặt hàng với tư cách <strong>khách vãng lai</strong>. Đăng nhập để theo dõi đơn dễ hơn.</span></div>
                <a href="{{ route('login') }}" class="hb-btn hb-btn-outline py-2">Đăng nhập</a>
            </div>
        @endguest

        <div class="row g-4">
            <div class="col-lg-7">
                <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" novalidate>
                    @csrf
                    @if(!empty($voucher))
                        <input type="hidden" name="voucher_code" value="{{ $voucher->code }}">
                    @endif
                    <div class="hb-card">
                        <div class="hb-card-head"><h2 class="hb-text-lg fw-bold mb-0 d-flex align-items-center gap-2"><i data-icon="MapPin" data-size="18" class="hb-text-rose-500"></i> Thông tin nhận hàng</h2></div>
                        <div class="hb-card-body">
                            @if($errors->any())
                                <div class="hb-form-errors mb-3">
                                    @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="hb-label" for="customer_name">Họ và tên <span class="text-danger">*</span></label>
                                    <input id="customer_name" name="customer_name" class="hb-field @error('customer_name') hb-input-invalid @enderror" value="{{ old('customer_name', $user?->name) }}" placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="hb-label" for="customer_phone">Số điện thoại <span class="text-danger">*</span></label>
                                    <input id="customer_phone" name="customer_phone" type="tel" class="hb-field @error('customer_phone') hb-input-invalid @enderror" value="{{ old('customer_phone', $user?->phone) }}" placeholder="0912345678" required>
                                </div>
                                <div class="col-12">
                                    <label class="hb-label" for="customer_email">Email nhận xác nhận đơn hàng <span class="hb-text-gray-400 fw-normal">(không bắt buộc)</span></label>
                                    <input id="customer_email" name="customer_email" type="email" class="hb-field @error('customer_email') hb-input-invalid @enderror" value="{{ old('customer_email', $user?->email) }}" placeholder="example@gmail.com">
                                </div>
                                <div class="col-12">
                                    <label class="hb-label" for="customer_address">Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                                    <input id="customer_address" name="customer_address" class="hb-field @error('customer_address') hb-input-invalid @enderror" value="{{ old('customer_address') }}" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required>
                                </div>
                                <div class="col-12">
                                    <label class="hb-label" for="note">Ghi chú</label>
                                    <textarea id="note" name="note" rows="3" class="hb-field" placeholder="VD: Giao giờ hành chính, gọi trước khi giao...">{{ old('note') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hb-card mt-4">
                        <div class="hb-card-head"><h2 class="hb-text-lg fw-bold mb-0 d-flex align-items-center gap-2"><i data-icon="CreditCard" data-size="18" class="hb-text-rose-500"></i> Phương thức thanh toán</h2></div>
                        <div class="hb-card-body d-flex flex-column gap-3">
                            <label class="hb-pay-option">
                                <input type="radio" name="payment_method" value="COD" @checked(old('payment_method', 'COD') === 'COD')>
                                <span>
                                    <span class="d-block fw-bold hb-text-gray-900 d-flex align-items-center gap-2"><i data-icon="Truck" data-size="16"></i> Thanh toán khi nhận hàng (COD)</span>
                                    <span class="d-block hb-text-sm hb-text-gray-500">Kiểm tra hàng rồi thanh toán tiền mặt cho shipper.</span>
                                </span>
                            </label>
                            <label class="hb-pay-option">
                                <input type="radio" name="payment_method" value="BANK_TRANSFER" @checked(old('payment_method') === 'BANK_TRANSFER')>
                                <span>
                                    <span class="d-block fw-bold hb-text-gray-900 d-flex align-items-center gap-2"><i data-icon="QrCode" data-size="16"></i> Chuyển khoản VietQR (Xác nhận tự động)</span>
                                    <span class="d-block hb-text-sm hb-text-gray-500">{{ config('sepay.bank_name') }} – STK {{ config('sepay.account_no') }} – {{ config('sepay.account_name') }}. Quét mã QR, hệ thống tự duyệt đơn qua SePay.</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="hb-card position-sticky" style="top: 140px;">
                    <div class="hb-card-head d-flex justify-content-between align-items-center">
                        <h2 class="hb-text-lg fw-bold mb-0">Đơn hàng ({{ $items->sum('quantity') }})</h2>
                        <a href="{{ route('cart.index') }}" class="hb-text-sm fw-semibold hb-text-rose-600">Sửa giỏ</a>
                    </div>
                    <div class="hb-card-body">
                        <div class="d-flex flex-column gap-3 mb-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($items as $item)
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="position-relative">
                                        <img src="{{ $item->product->image_url }}" alt="" class="hb-thumb" style="width:56px;height:56px" onerror="imgFallback(this)">
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">{{ $item->quantity }}</span>
                                    </div>
                                    <div class="flex-grow-1 hb-text-sm" style="min-width:0">
                                        <div class="fw-semibold text-truncate">{{ $item->product->name }}</div>
                                        <div class="hb-text-gray-500 hb-text-xs">{{ number_format($item->unit_price ?? $item->product->final_price, 0, ',', '.') }}₫ × {{ $item->quantity }}</div>
                                    </div>
                                    <div class="fw-bold hb-text-sm">{{ number_format($item->subtotal, 0, ',', '.') }}₫</div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Nhập mã giảm giá (Voucher) --}}
                        <div class="border-top border-bottom py-3 mb-3">
                            <label class="hb-label" for="voucher-code-input">Mã giảm giá (Voucher)</label>
                            @if(!empty($voucherWarning))
                                <div class="hb-text-xs text-danger mb-2">{{ $voucherWarning }}</div>
                            @endif

                            @if(!empty($voucher))
                                <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 hb-bg-rose-50 hb-border hb-border-rose-200">
                                    <div class="hb-text-xs">
                                        <span class="badge bg-danger font-monospace me-1">{{ $voucher->code }}</span>
                                        <strong class="hb-text-rose-700">-{{ number_format($voucherDiscount, 0, ',', '.') }}₫</strong>
                                        <div class="hb-text-gray-600 mt-1">{{ $voucher->name }}</div>
                                    </div>
                                    <form action="{{ route('checkout.voucher.remove') }}" method="POST" class="m-0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="hb-btn hb-btn-ghost-danger hb-text-xs px-2 py-1">Gỡ</button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('checkout.voucher.apply') }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input id="voucher-code-input" type="text" name="voucher_code" class="hb-field py-2 text-uppercase" placeholder="Nhập mã (VD: SHOP10)" required>
                                    <button type="submit" class="hb-btn hb-btn-dark py-2 px-3 text-nowrap">Áp dụng</button>
                                </form>

                                @if(!empty($availableVouchers) && $availableVouchers->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        @foreach($availableVouchers as $v)
                                            <form action="{{ route('checkout.voucher.apply') }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="voucher_code" value="{{ $v->code }}">
                                                <button type="submit" class="hb-chip border-0" style="cursor: pointer;" title="{{ $v->name }} (Đơn tối thiểu {{ number_format($v->min_order_amount, 0, ',', '.') }}₫)">
                                                    {{ $v->code }} · {{ $v->discount_label }}
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="hb-summary-row"><span>Tạm tính</span><span class="fw-semibold hb-text-gray-900">{{ number_format($total, 0, ',', '.') }}₫</span></div>
                        @if(!empty($voucherDiscount) && $voucherDiscount > 0)
                            <div class="hb-summary-row">
                                <span class="hb-text-rose-600">Giảm giá ({{ $voucher->code }})</span>
                                <span class="fw-semibold hb-text-rose-600">-{{ number_format($voucherDiscount, 0, ',', '.') }}₫</span>
                            </div>
                        @endif
                        <div class="hb-summary-row"><span>Phí vận chuyển</span><span class="fw-semibold text-success">Miễn phí</span></div>
                        <div class="hb-summary-total">
                            <span class="fw-bold">Tổng thanh toán</span>
                            <span class="hb-text-2xl hb-font-extrabold hb-text-rose-600">{{ number_format($grandTotal ?? $total, 0, ',', '.') }}₫</span>
                        </div>
                        <button id="checkout-submit-btn" type="submit" form="checkout-form" class="hb-btn hb-btn-primary w-100 mt-4 py-3 text-uppercase">
                            {{ old('payment_method', 'COD') === 'BANK_TRANSFER' ? 'Thanh toán & hiện mã QR' : 'Đặt hàng' }}
                        </button>
                        <p class="hb-text-xs hb-text-gray-500 text-center mt-3 mb-0">Đơn hàng sẽ ở trạng thái <strong>Chờ xác nhận</strong> và giữ chỗ tồn kho ngay cho tới khi nhân viên duyệt.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('checkout-submit-btn');
    if (!form || !submitBtn) return;

    const getMethod = () => {
        const checked = form.querySelector('input[name="payment_method"]:checked');
        return checked ? checked.value : 'COD';
    };

    const syncLabel = () => {
        if (submitBtn.disabled) return;
        submitBtn.textContent = getMethod() === 'BANK_TRANSFER'
            ? 'Thanh toán & hiện mã QR'
            : 'Đặt hàng';
    };

    form.querySelectorAll('input[name="payment_method"]').forEach((radio) => {
        radio.addEventListener('change', syncLabel);
    });
    syncLabel();

    form.addEventListener('submit', function (event) {
        if (submitBtn.dataset.submitting === '1') {
            event.preventDefault();
            return;
        }
        submitBtn.dataset.submitting = '1';
        submitBtn.disabled = true;
        submitBtn.textContent = getMethod() === 'BANK_TRANSFER'
            ? 'Đang tạo mã VietQR...'
            : 'Đang xử lý đơn hàng...';
    });
})();
</script>
@endpush
