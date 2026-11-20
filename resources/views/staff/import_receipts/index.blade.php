@extends('layouts.staff')
@section('title', 'Phiếu nhập kho')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Phiếu nhập kho</h3>
    <a href="{{ route('staff.import_receipts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tạo phiếu nhập</a>
</div>

<form method="GET" class="card card-body border-0 shadow-sm mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small mb-1">Mã phiếu</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="VD: PNK-2026-001">
        </div>
        <div class="col-md-5">
            <label class="form-label small mb-1">Nhà cung cấp</label>
            <select name="supplier_id" class="form-select">
                <option value="">Tất cả nhà cung cấp</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Lọc</button>
            <a href="{{ route('staff.import_receipts.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã phiếu</th>
                    <th>Nhà cung cấp</th>
                    <th>Người lập</th>
                    <th class="text-center">Số mặt hàng</th>
                    <th class="text-center">Tổng SL</th>
                    <th class="text-end">Tổng tiền nhập</th>
                    <th>Ngày nhập</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($receipts as $receipt)
                    <tr>
                        <td class="fw-semibold">{{ $receipt->receipt_code }}</td>
                        <td>{{ $receipt->supplier->name ?? '—' }}</td>
                        <td><small>{{ $receipt->staff->name ?? '—' }}</small></td>
                        <td class="text-center">{{ $receipt->details_count }}</td>
                        <td class="text-center">{{ number_format((int) $receipt->total_quantity) }}</td>
                        <td class="text-end">{{ number_format($receipt->total_cost, 0, ',', '.') }}đ</td>
                        <td><small>{{ $receipt->created_at?->format('d/m/Y H:i') }}</small></td>
                        <td class="text-end">
                            <a href="{{ route('staff.import_receipts.show', $receipt) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Chưa có phiếu nhập nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $receipts->links('pagination::bootstrap-5') }}
</div>
@endsection
