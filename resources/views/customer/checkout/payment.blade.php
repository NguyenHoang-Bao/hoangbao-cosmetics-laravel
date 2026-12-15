@extends('layouts.app')

@section('title', 'Thanh toán VietQR - ' . $order->order_code)

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6" style="max-width: 960px;">
        @include('layouts.partials.breadcrumb', [
            'items' => [
                ['label' => 'Thanh toán', 'url' => route('checkout.index')],
                ['label' => 'VietQR · ' . $order->order_code],
            ]
        ])

        @if($order->status === 'cancelled' || $order->payment_status === \App\Models\Order::PAYMENT_EXPIRED)
            <div class="hb-card hb-card-body text-center py-5">
                <div class="hb-w-16 hb-h-16 rounded-pill d-flex align-items-center justify-content-center mx-auto hb-mb-4" style="background:#fee2e2;color:#dc2626">
                    <i data-icon="AlertCircle" data-size="32"></i>
                </div>
                <h1 class="hb-text-2xl fw-bold mb-2">
                    {{ $order->payment_status === \App\Models\Order::PAYMENT_EXPIRED ? 'Phiên thanh toán đã hết hạn' : 'Đơn hàng đã bị hủy' }}
                </h1>
                <p class="hb-text-gray-500 mb-4">
                    Đơn hàng <strong>{{ $order->order_code }}</strong> hiện ở trạng thái
                    <strong>{{ $order->status_label }}</strong> ({{ $order->payment_status_label }}).
                    Vui lòng không chuyển khoản cho đơn hàng này.
                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="{{ route('products.index') }}" class="hb-btn hb-btn-primary">Đặt đơn hàng mới</a>
                    <a href="{{ route('orders.history') }}" class="hb-btn hb-btn-outline">Tra cứu đơn hàng</a>
                </div>
            </div>
        @else
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="hb-text-2xl fw-bold mb-1">Thanh toán chuyển khoản VietQR</h1>
                    <p class="hb-text-sm hb-text-gray-500 mb-0">
                        Quét mã bằng ứng dụng ngân hàng bất kỳ — hệ thống tự động xác nhận &amp; duyệt đơn trong vài giây.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 bg-white border rounded-pill px-3 py-2 shadow-sm">
                    <span class="spinner-grow spinner-grow-sm text-danger" role="status" aria-hidden="true"></span>
                    <span class="hb-text-sm">Còn lại: <strong id="qr-countdown" class="hb-text-rose-600 font-monospace">--:--</strong></span>
                </div>
            </div>

            <div class="row g-4">
                {{-- Cột mã QR --}}
                <div class="col-lg-6">
                    <div class="hb-card hb-card-body text-center h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 mb-3">
                                Tự động xác nhận qua SePay
                            </span>
                            <div class="p-3 bg-white border rounded-4 d-inline-block mb-3 shadow-sm">
                                <img src="{{ $qrUrl }}"
                                     alt="Mã VietQR thanh toán đơn {{ $order->order_code }}"
                                     class="img-fluid rounded-3"
                                     style="max-width: 280px; width: 100%; height: auto;">
                            </div>
                            <p class="hb-text-xs hb-text-gray-500 mb-2">
                                Mở app Ngân hàng / Ví điện tử hỗ trợ VietQR và quét mã trên.
                                Hệ thống đã điền sẵn <strong>số tiền</strong> và <strong>nội dung chuyển khoản</strong>.
                            </p>
                        </div>

                        <div id="payment-poll-status" class="alert alert-light border small mb-0 mt-3 d-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm text-secondary" role="status" aria-hidden="true"></span>
                            <span>Đang chờ hệ thống ghi nhận chuyển khoản...</span>
                        </div>
                    </div>
                </div>

                {{-- Cột thông tin CK thủ công + tóm tắt đơn --}}
                <div class="col-lg-6">
                    <div class="hb-card mb-4">
                        <div class="hb-card-head">
                            <h2 class="hb-text-lg fw-bold mb-0">Thông tin chuyển khoản</h2>
                        </div>
                        <div class="hb-card-body hb-text-sm d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center gap-2 pb-2 border-bottom">
                                <span class="hb-text-gray-500">Ngân hàng</span>
                                <strong>{{ $bankName }} ({{ $bankCode }})</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 pb-2 border-bottom">
                                <span class="hb-text-gray-500">Chủ tài khoản</span>
                                <strong>{{ $accountName }}</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 pb-2 border-bottom">
                                <span class="hb-text-gray-500">Số tài khoản</span>
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="font-monospace fs-6">{{ $accountNo }}</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-copy="{{ $accountNo }}">Copy</button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 pb-2 border-bottom">
                                <span class="hb-text-gray-500">Số tiền chính xác</span>
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="hb-text-rose-600 fs-5">{{ number_format($order->total_amount, 0, ',', '.') }}₫</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-copy="{{ $order->total_amount }}">Copy</button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="hb-text-gray-500">Nội dung CK <span class="text-danger">*</span></span>
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="font-monospace bg-warning-subtle px-2 py-1 rounded text-dark">{{ $order->transfer_content }}</strong>
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2" data-copy="{{ $order->transfer_content }}">Copy</button>
                                </div>
                            </div>
                            <div class="hb-bg-rose-50 hb-border hb-border-rose-200 rounded-3 p-2 hb-text-xs">
                                <strong>Lưu ý quan trọng:</strong> Giữ nguyên nội dung chuyển khoản
                                <strong class="font-monospace">{{ $order->transfer_content }}</strong> và chuyển đúng số tiền
                                <strong>{{ number_format($order->total_amount, 0, ',', '.') }}₫</strong> để hệ thống tự động xác nhận ngay lập tức.
                            </div>
                        </div>
                    </div>

                    <div class="hb-card hb-card-body hb-text-sm">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="hb-text-gray-500">Mã đơn hàng</span>
                            <strong>{{ $order->order_code }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="hb-text-gray-500">Người nhận</span>
                            <span>{{ $order->customer_name }} · {{ $order->customer_phone }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="hb-text-gray-500">Sản phẩm</span>
                            <span>{{ $order->details->sum('quantity') }} sản phẩm</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                            <button type="button" id="btn-check-now" class="hb-btn hb-btn-dark flex-grow-1 py-2">
                                Tôi đã chuyển khoản
                            </button>
                            <form action="{{ route('checkout.payment.cancel', $order) }}" method="POST" class="m-0"
                                  onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn {{ $order->order_code }}?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="hb-btn hb-btn-outline text-danger py-2">Hủy đơn</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    let remaining = {{ (int) $remainingSeconds }};
                    // Dùng đường dẫn tương đối để luôn khớp đúng giao thức HTTPS & domain đang mở (tránh Mixed Content / CORS)
                    const statusUrl = @json(route('checkout.payment.status', $order, false));
                    const successFallbackUrl = @json(route('checkout.success', $order, false));
                    const countdownEl = document.getElementById('qr-countdown');
                    const statusBox = document.getElementById('payment-poll-status');
                    const checkBtn = document.getElementById('btn-check-now');
                    let stopped = false;

                    // Nút copy nhanh
                    document.querySelectorAll('[data-copy]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            const text = btn.getAttribute('data-copy');
                            if (navigator.clipboard && text) {
                                navigator.clipboard.writeText(text).then(function () {
                                    const old = btn.textContent;
                                    btn.textContent = 'Đã copy';
                                    setTimeout(function () { btn.textContent = old; }, 1500);
                                });
                            }
                        });
                    });

                    function formatTime(sec) {
                        const s = Math.max(0, sec);
                        const mm = String(Math.floor(s / 60)).padStart(2, '0');
                        const ss = String(s % 60).padStart(2, '0');
                        return mm + ':' + ss;
                    }

                    function tickCountdown() {
                        if (countdownEl) {
                            countdownEl.textContent = formatTime(remaining);
                        }
                        if (remaining <= 0 && !stopped) {
                            checkStatus(false);
                        } else if (remaining > 0) {
                            remaining -= 1;
                        }
                    }

                    function setStatusMessage(className, text, withSpinner) {
                        if (!statusBox) return;
                        statusBox.className = className;
                        statusBox.textContent = '';
                        if (withSpinner) {
                            const spinner = document.createElement('span');
                            spinner.className = 'spinner-border spinner-border-sm text-secondary';
                            spinner.setAttribute('role', 'status');
                            spinner.setAttribute('aria-hidden', 'true');
                            statusBox.appendChild(spinner);
                        }
                        const span = document.createElement('span');
                        span.textContent = text;
                        statusBox.appendChild(span);
                    }

                    async function checkStatus(manual) {
                        if (stopped) return;
                        try {
                            const res = await fetch(statusUrl, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                credentials: 'same-origin',
                                cache: 'no-store'
                            });
                            if (!res.ok) {
                                if (manual) {
                                    setStatusMessage(
                                        'alert alert-warning border small mb-0 mt-3 d-flex align-items-center justify-content-center gap-2',
                                        'Không thể kiểm tra trạng thái lúc này (HTTP ' + res.status + '). Vui lòng thử lại sau vài giây.',
                                        false
                                    );
                                }
                                return;
                            }
                            const data = await res.json();

                            if (typeof data.remaining_seconds === 'number') {
                                remaining = data.remaining_seconds;
                            }

                            if (data.is_paid) {
                                stopped = true;
                                setStatusMessage(
                                    'alert alert-success small mb-0 mt-3 fw-semibold',
                                    'Thanh toán thành công! Đang chuyển trang...',
                                    false
                                );
                                window.location.href = successFallbackUrl;
                                return;
                            }

                            if (data.is_expired) {
                                stopped = true;
                                window.location.reload();
                                return;
                            }

                            if (manual) {
                                setStatusMessage(
                                    'alert alert-light border small mb-0 mt-3 d-flex align-items-center justify-content-center gap-2',
                                    'Chưa ghi nhận giao dịch mới — hệ thống sẽ tiếp tục tự động kiểm tra...',
                                    true
                                );
                            }
                        } catch (e) {
                            if (manual) {
                                setStatusMessage(
                                    'alert alert-warning border small mb-0 mt-3 d-flex align-items-center justify-content-center gap-2',
                                    'Kết nối tạm gián đoạn, hệ thống sẽ tự động thử lại...',
                                    false
                                );
                            }
                        }
                    }

                    tickCountdown();
                    setInterval(tickCountdown, 1000);
                    setInterval(function () { checkStatus(false); }, 3000);

                    if (checkBtn) {
                        checkBtn.addEventListener('click', function () {
                            checkBtn.disabled = true;
                            checkBtn.textContent = 'Đang kiểm tra...';
                            checkStatus(true).finally(function () {
                                if (!stopped) {
                                    checkBtn.disabled = false;
                                    checkBtn.textContent = 'Tôi đã chuyển khoản';
                                }
                            });
                        });
                    }
                })();
            </script>
        @endif
    </div>
</main>
@endsection
