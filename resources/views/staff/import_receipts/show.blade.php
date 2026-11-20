@extends('layouts.staff')
@section('title', 'Phiếu nhập ' . $importReceipt->receipt_code)

@push('styles')
<style>
    @media print {
        .staff-sidebar, .no-print, .alert { display: none !important; }
        body { background: #fff; }
        .card { box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ route('staff.import_receipts.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Danh sách phiếu nhập</a>
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> In phiếu</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between mb-4">
            <div>
                <h4 class="mb-0">PHIẾU NHẬP KHO</h4>
                <div class="text-muted">Hoàng Bảo Cosmetics</div>
            </div>
            <div class="text-end">
                <div class="fs-5 fw-bold">{{ $importReceipt->receipt_code }}</div>
                <div class="small text-muted">Ngày nhập: {{ $importReceipt->created_at?->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="row mb-4 small">
            <div class="col-md-6">
                <div class="fw-semibold mb-1">Nhà cung cấp</div>
                <div>{{ $importReceipt->supplier->name ?? '—' }}</div>
                <div class="text-muted">{{ $importReceipt->supplier->address ?? '' }}</div>
                <div class="text-muted">ĐT: {{ $importReceipt->supplier->phone ?? '—' }}</div>
            </div>
            <div class="col-md-6">
                <div class="fw-semibold mb-1">Người lập phiếu</div>
                <div>{{ $importReceipt->staff->name ?? '—' }}</div>
                @if($importReceipt->note)
                    <div class="fw-semibold mt-2 mb-1">Ghi chú</div>
                    <div>{{ $importReceipt->note }}</div>
                @endif
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>#</th><th>Sản phẩm</th><th class="text-center">Số lượng</th><th class="text-end">Giá nhập</th><th class="text-end">Thành tiền</th></tr>
            </thead>
            <tbody>
                @foreach($importReceipt->details as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product->name ?? 'Sản phẩm #' . $item->product_id }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->import_price, 0, ',', '.') }}đ</td>
                        <td class="text-end">{{ number_format($item->quantity * $item->import_price, 0, ',', '.') }}đ</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Tổng cộng</th>
                    <th class="text-center">{{ $importReceipt->details->sum('quantity') }}</th>
                    <th></th>
                    <th class="text-end text-danger">{{ number_format($importReceipt->total_cost, 0, ',', '.') }}đ</th>
                </tr>
            </tfoot>
        </table>

        <div class="row text-center mt-5 small">
            <div class="col">Người lập phiếu<br><em>(Ký, ghi rõ họ tên)</em></div>
            <div class="col">Người giao hàng<br><em>(Ký, ghi rõ họ tên)</em></div>
            <div class="col">Thủ kho<br><em>(Ký, ghi rõ họ tên)</em></div>
        </div>
    </div>
</div>
@endsection
