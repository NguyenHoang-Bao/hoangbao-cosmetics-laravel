@extends('layouts.staff')
@section('title', 'Tạo phiếu nhập kho')
@section('content')
@php
    // Dòng sản phẩm: lấy lại dữ liệu cũ nếu validate lỗi, nếu không thì 1 dòng (chọn sẵn sản phẩm nếu có ?product_id=)
    $rows = old('items', [['product_id' => $preselectProductId, 'quantity' => 10, 'import_price' => '']]);
@endphp

<a href="{{ route('staff.import_receipts.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Danh sách phiếu nhập</a>
<h3 class="mb-3 mt-1">Tạo phiếu nhập kho</h3>

<form method="POST" action="{{ route('staff.import_receipts.store') }}" id="receipt-form">
    @csrf

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Nhà cung cấp <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
                @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Ghi chú</label>
                <input type="text" name="note" value="{{ old('note') }}" maxlength="255" class="form-control" placeholder="VD: Nhập bổ sung lô kem chống nắng tháng 10">
            </div>
            <div class="col-12 small text-muted">
                <i class="bi bi-info-circle"></i> Người lập phiếu: <strong>{{ auth()->user()->name }}</strong> · Mã phiếu được tạo tự động (PNK-{{ now()->year }}-xxx).
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Danh sách sản phẩm nhập</strong>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-row"><i class="bi bi-plus"></i> Thêm dòng</button>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45%;">Sản phẩm</th>
                        <th style="width: 12%;">Số lượng</th>
                        <th style="width: 18%;">Giá nhập (đ)</th>
                        <th class="text-end" style="width: 18%;">Thành tiền</th>
                        <th style="width: 7%;"></th>
                    </tr>
                </thead>
                <tbody id="item-rows">
                    @foreach($rows as $i => $row)
                        <tr class="item-row">
                            <td>
                                <select name="items[{{ $i }}][product_id]" class="form-select form-select-sm product-select @error("items.$i.product_id") is-invalid @enderror" required>
                                    <option value="">-- Chọn sản phẩm --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" @selected(($row['product_id'] ?? null) == $product->id)>
                                            #{{ $product->id }} - {{ $product->name }} (tồn: {{ $product->stock }})
                                        </option>
                                    @endforeach
                                </select>
                                @error("items.$i.product_id")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </td>
                            <td>
                                <input type="number" name="items[{{ $i }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" min="1" class="form-control form-control-sm qty @error("items.$i.quantity") is-invalid @enderror" required>
                            </td>
                            <td>
                                <input type="number" name="items[{{ $i }}][import_price]" value="{{ $row['import_price'] ?? '' }}" min="0" step="1000" class="form-control form-control-sm price @error("items.$i.import_price") is-invalid @enderror" required>
                            </td>
                            <td class="text-end subtotal align-middle">0đ</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Xóa dòng"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Tổng tiền nhập</th>
                        <th class="text-end text-danger fs-5" id="grand-total">0đ</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-success"><i class="bi bi-save me-1"></i>Lưu phiếu & cộng tồn kho</button>
        <a href="{{ route('staff.import_receipts.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div>
</form>

{{-- Mẫu 1 dòng sản phẩm để JS nhân bản --}}
<template id="row-template">
    <tr class="item-row">
        <td>
            <select name="items[__INDEX__][product_id]" class="form-select form-select-sm product-select" required>
                <option value="">-- Chọn sản phẩm --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">#{{ $product->id }} - {{ $product->name }} (tồn: {{ $product->stock }})</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="items[__INDEX__][quantity]" value="1" min="1" class="form-control form-control-sm qty" required></td>
        <td><input type="number" name="items[__INDEX__][import_price]" min="0" step="1000" class="form-control form-control-sm price" required></td>
        <td class="text-end subtotal align-middle">0đ</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Xóa dòng"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
(function () {
    const tbody = document.getElementById('item-rows');
    const template = document.getElementById('row-template').innerHTML;
    let nextIndex = {{ count($rows) }};
    const fmt = n => new Intl.NumberFormat('vi-VN').format(n) + 'đ';

    function recalc() {
        let total = 0;
        tbody.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            row.querySelector('.subtotal').textContent = fmt(qty * price);
            total += qty * price;
        });
        document.getElementById('grand-total').textContent = fmt(total);
    }

    document.getElementById('add-row').addEventListener('click', () => {
        tbody.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', nextIndex++));
        recalc();
    });

    tbody.addEventListener('click', e => {
        const btn = e.target.closest('.remove-row');
        if (!btn) return;
        if (tbody.querySelectorAll('.item-row').length === 1) {
            alert('Phiếu nhập phải có ít nhất 1 sản phẩm.');
            return;
        }
        btn.closest('.item-row').remove();
        recalc();
    });

    tbody.addEventListener('input', recalc);
    recalc();
})();
</script>
@endpush
