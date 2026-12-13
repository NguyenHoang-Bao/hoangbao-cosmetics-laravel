@extends('layouts.admin')

@section('title', 'Giao dịch SePay')

@section('breadcrumb')
    <li class="breadcrumb-item active">Giao dịch SePay</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Lịch sử giao dịch SePay Webhook</h5>
            <p class="text-secondary small mb-0">Đối soát chuyển khoản VietQR tự động và xử lý các giao dịch lệch tiền / quá hạn.</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Tổng tiền đã khớp đơn</div>
                <div class="fs-5 fw-bold text-success">{{ number_format($summary['total_in']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Giao dịch thành công</div>
                <div class="fs-5 fw-bold">{{ $summary['processed'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="border p-3 bg-white">
                <div class="small text-secondary">Cần đối soát</div>
                <div class="fs-5 fw-bold {{ $summary['attention'] > 0 ? 'text-danger' : 'text-secondary' }}">{{ $summary['attention'] }}</div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.transactions.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-lg-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Mã đơn, mã tham chiếu, nội dung CK hoặc SePay ID..." value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="col-12 col-lg-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach (\App\Models\PaymentTransaction::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-lg-3 d-flex gap-2">
            <button class="btn btn-sm btn-dark flex-grow-1" type="submit"><i class="bi bi-search"></i> Lọc</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-secondary">Xóa</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>SePay ID</th>
                    <th>Thời gian</th>
                    <th>Ngân hàng / STK</th>
                    <th class="text-end">Số tiền</th>
                    <th>Nội dung CK</th>
                    <th>Đơn hàng</th>
                    <th class="text-center">Kết quả</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $tx)
                    <tr>
                        <td class="font-monospace fw-semibold">#{{ $tx->sepay_id }}</td>
                        <td class="text-nowrap">{{ ($tx->transaction_date ?? $tx->created_at)?->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-medium">{{ $tx->gateway ?: '—' }}</div>
                            <div class="text-secondary">{{ $tx->account_number ?: '—' }}</div>
                        </td>
                        <td class="text-end fw-bold text-nowrap {{ $tx->transfer_type === 'in' ? 'text-success' : 'text-secondary' }}">
                            {{ $tx->transfer_type === 'in' ? '+' : '-' }}{{ number_format($tx->transfer_amount) }} đ
                        </td>
                        <td style="max-width: 240px;">
                            <div class="text-break">{{ $tx->content ?: '—' }}</div>
                            @if ($tx->reference_code)
                                <div class="text-secondary font-monospace">Ref: {{ $tx->reference_code }}</div>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @if ($tx->order)
                                <a href="{{ route('admin.orders.show', $tx->order) }}" class="fw-semibold text-decoration-none">
                                    {{ $tx->order->order_code }}
                                </a>
                            @elseif ($tx->order_code_matched)
                                <span class="text-secondary font-monospace">{{ $tx->order_code_matched }}</span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $tx->status_color }}">{{ $tx->status_label }}</span>
                            @if ($tx->note)
                                <div class="text-secondary mt-1" style="max-width: 220px;">{{ $tx->note }}</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-secondary">Chưa có giao dịch SePay nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
@endsection
