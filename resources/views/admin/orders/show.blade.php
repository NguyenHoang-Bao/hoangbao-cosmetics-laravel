@extends('layouts.admin')

@section('title', 'Đơn hàng ' . $order->order_code)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}" class="text-secondary text-decoration-none">Đơn hàng</a></li>
    <li class="breadcrumb-item active">{{ $order->order_code }}</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Đơn hàng {{ $order->order_code }}</h5>
            <div class="small text-secondary">Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge fs-6 bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Danh sách</a>
        </div>
    </div>

    <div class="row g-3">
        {{-- DANH SÁCH SẢN PHẨM TRONG ĐƠN --}}
        <div class="col-12 col-xl-8">
            <div class="border p-3">
                <h6 class="fw-bold mb-3">Sản phẩm trong đơn</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->details as $detail)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $detail->product?->thumbnail_url ?? \App\Models\Product::PLACEHOLDER_IMAGE }}" class="thumb-sm" alt="">
                                            <span>{{ $detail->display_name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">{{ number_format($detail->price) }} đ</td>
                                    <td class="text-center">{{ $detail->quantity }}</td>
                                    <td class="text-end fw-semibold text-nowrap">{{ number_format($detail->subtotal) }} đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            @if ($order->discount_amount > 0)
                                <tr>
                                    <th colspan="3" class="text-end text-secondary fw-normal">Tạm tính</th>
                                    <th class="text-end text-nowrap fw-normal">{{ number_format($order->details->sum('subtotal')) }} đ</th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end text-success fw-normal">Mã giảm giá ({{ $order->voucher_code }})</th>
                                    <th class="text-end text-success text-nowrap fw-normal">-{{ number_format($order->discount_amount) }} đ</th>
                                </tr>
                            @endif
                            <tr>
                                <th colspan="3" class="text-end">Tổng thanh toán</th>
                                <th class="text-end text-danger fs-6 text-nowrap">{{ number_format($order->total_amount) }} đ</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            {{-- THÔNG TIN KHÁCH HÀNG --}}
            <div class="border p-3 mb-3">
                <h6 class="fw-bold mb-3">Thông tin nhận hàng</h6>
                <dl class="row small mb-0">
                    <dt class="col-4 text-secondary">Người nhận</dt><dd class="col-8">{{ $order->customer_name }}</dd>
                    <dt class="col-4 text-secondary">Điện thoại</dt><dd class="col-8">{{ $order->customer_phone }}</dd>
                    <dt class="col-4 text-secondary">Địa chỉ</dt><dd class="col-8">{{ $order->customer_address }}</dd>
                    <dt class="col-4 text-secondary">Thanh toán</dt><dd class="col-8">{{ $order->payment_label }}</dd>
                    <dt class="col-4 text-secondary">Trạng thái TT</dt>
                    <dd class="col-8">
                        <span class="badge bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                        @if ($order->paid_at)
                            <div class="text-secondary mt-1">{{ $order->paid_at->format('d/m/Y H:i') }}</div>
                        @endif
                    </dd>
                    <dt class="col-4 text-secondary">Tài khoản</dt>
                    <dd class="col-8">
                        @if ($order->user)
                            <a href="{{ route('admin.users.show', $order->user) }}" class="text-decoration-none">{{ $order->user->email }}</a>
                        @else
                            <span class="text-secondary">Khách vãng lai</span>
                        @endif
                    </dd>
                    <dt class="col-4 text-secondary">Ghi chú</dt><dd class="col-8 mb-0">{{ $order->note ?: '—' }}</dd>
                </dl>
            </div>

            {{-- CẬP NHẬT TRẠNG THÁI --}}
            <div class="border p-3">
                <h6 class="fw-bold mb-3">Cập nhật trạng thái</h6>
                @if (count($order->nextStatuses()) > 0)
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="status" id="admin-order-status" class="form-select form-select-sm mb-2 @error('status') is-invalid @enderror">
                            @foreach ($order->nextStatuses() as $next)
                                <option value="{{ $next }}" @selected(old('status') === $next)>{{ \App\Models\Order::STATUSES[$next] }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                        @enderror
                        <div id="admin-cancel-reason-wrap" class="mb-2 {{ old('status') === 'cancelled' ? '' : 'd-none' }}">
                            <input type="text" name="cancel_reason" value="{{ old('cancel_reason') }}"
                                   class="form-control form-control-sm" placeholder="Nhập lý do hủy đơn (tùy chọn)..." maxlength="255">
                        </div>
                        <button type="submit" class="btn btn-sm btn-rose w-100"
                                onclick="return confirm('Xác nhận cập nhật trạng thái đơn hàng?')">
                            <i class="bi bi-arrow-repeat"></i> Cập nhật
                        </button>
                    </form>
                    <script>
                        (function () {
                            const sel = document.getElementById('admin-order-status');
                            const box = document.getElementById('admin-cancel-reason-wrap');
                            const sync = () => box && box.classList.toggle('d-none', sel.value !== 'cancelled');
                            sel?.addEventListener('change', sync);
                            sync();
                        })();
                    </script>
                    <div class="form-text">Quy trình: Chờ xác nhận → Đang xử lý → Đang giao → Hoàn thành (có thể Hủy trước khi hoàn thành).</div>
                    @if ($order->status === 'pending' && $order->isBankTransfer() && !$order->isPaid())
                        <div class="alert alert-warning small py-2 mt-2 mb-0">
                            Đơn VietQR chưa thanh toán: hệ thống sẽ <strong>tự động duyệt</strong> ngay khi SePay nhận đủ tiền.
                        </div>
                    @endif
                @else
                    <p class="small text-secondary mb-0">Đơn hàng đã <strong>{{ mb_strtolower($order->status_label) }}</strong>, không thể thay đổi trạng thái.</p>
                @endif

                @if ($order->payment_status === \App\Models\Order::PAYMENT_REFUND_PENDING)
                    <hr>
                    <form action="{{ route('admin.orders.refund', $order) }}" method="POST"
                          onsubmit="return confirm('Xác nhận đã hoàn tiền {{ number_format($order->total_amount) }}đ cho khách?')">
                        @csrf
                        @method('PATCH')
                        <div class="small fw-semibold text-danger mb-2">Đơn đã thanh toán cần hoàn tiền</div>
                        <input type="text" name="refund_note" class="form-control form-control-sm mb-2"
                               placeholder="Mã giao dịch hoàn tiền / ghi chú..." maxlength="255">
                        <button type="submit" class="btn btn-sm btn-outline-success w-100">
                            <i class="bi bi-cash-coin"></i> Xác nhận đã hoàn tiền
                        </button>
                    </form>
                @endif
            </div>

            @if ($order->paymentTransactions->isNotEmpty())
                <div class="border p-3 mt-3">
                    <h6 class="fw-bold mb-2">Giao dịch SePay</h6>
                    @foreach ($order->paymentTransactions as $tx)
                        <div class="small border-top pt-2 mt-2">
                            <div class="d-flex justify-content-between">
                                <span class="font-monospace fw-semibold">#{{ $tx->sepay_id }}</span>
                                <span class="badge bg-{{ $tx->status_color }}">{{ $tx->status_label }}</span>
                            </div>
                            <div class="fw-bold text-success">{{ number_format($tx->transfer_amount) }} đ · {{ $tx->gateway }}</div>
                            @if ($tx->note)<div class="text-secondary">{{ $tx->note }}</div>@endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
