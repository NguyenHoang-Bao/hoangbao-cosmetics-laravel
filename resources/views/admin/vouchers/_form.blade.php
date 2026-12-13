@php
    $currentType  = old('discount_type', $voucher->discount_type ?? \App\Models\Voucher::TYPE_PERCENT);
    $defaultStart = old('start_at', isset($voucher) && $voucher->start_at ? $voucher->start_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
    $defaultEnd   = old('end_at', isset($voucher) && $voucher->end_at ? $voucher->end_at->format('Y-m-d\TH:i') : now()->addDays(14)->format('Y-m-d\TH:i'));
@endphp

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="row">
            <div class="col-md-5">
                <x-input name="code" label="Mã voucher (chữ HOA, không dấu)" required
                         :value="$voucher->code ?? ''" placeholder="VD: SHOP10, GIAM50K"
                         help="Tự động chuyển thành chữ HOA." />
            </div>
            <div class="col-md-7">
                <x-input name="name" label="Tên chương trình" required
                         :value="$voucher->name ?? ''" placeholder="VD: Giảm 10% chào thành viên mới" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="discount_type" class="form-label">Kiểu giảm <span class="text-danger">*</span></label>
                <select name="discount_type" id="v-discount-type" class="form-select @error('discount_type') is-invalid @enderror">
                    @foreach (\App\Models\Voucher::DISCOUNT_TYPES as $key => $label)
                        <option value="{{ $key }}" @selected($currentType === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('discount_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="discount_value" class="form-label">Mức giảm <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" name="discount_value" id="discount_value" min="1"
                           value="{{ old('discount_value', $voucher->discount_value ?? 10) }}"
                           class="form-control @error('discount_value') is-invalid @enderror" required>
                    <span class="input-group-text" id="v-discount-unit">{{ $currentType === 'percent' ? '%' : 'VNĐ' }}</span>
                    @error('discount_value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-4 mb-3 {{ $currentType === 'percent' ? '' : 'd-none' }}" id="v-max-discount-wrap">
                <label for="max_discount" class="form-label">Giảm tối đa (VNĐ)</label>
                <input type="number" name="max_discount" id="max_discount" min="1000" step="1000"
                       value="{{ old('max_discount', $voucher->max_discount ?? '') }}"
                       class="form-control @error('max_discount') is-invalid @enderror" placeholder="VD: 100000">
                @error('max_discount')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Bỏ trống = không giới hạn mức giảm tối đa.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="min_order_amount" class="form-label">Đơn hàng tối thiểu (VNĐ)</label>
                <input type="number" name="min_order_amount" id="min_order_amount" min="0" step="1000"
                       value="{{ old('min_order_amount', $voucher->min_order_amount ?? 0) }}"
                       class="form-control @error('min_order_amount') is-invalid @enderror">
                @error('min_order_amount')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="usage_limit" class="form-label">Giới hạn lượt sử dụng</label>
                <input type="number" name="usage_limit" id="usage_limit" min="1"
                       value="{{ old('usage_limit', $voucher->usage_limit ?? '') }}"
                       class="form-control @error('usage_limit') is-invalid @enderror" placeholder="Bỏ trống = không giới hạn">
                @error('usage_limit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if(isset($voucher) && $voucher->used_count > 0)
                    <div class="form-text">Đã sử dụng: <strong>{{ $voucher->used_count }}</strong> lượt.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="border rounded p-3 bg-light">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock me-1"></i> Thời gian hiệu lực</h6>

            <div class="mb-3">
                <label for="start_at" class="form-label">Bắt đầu <span class="text-danger">*</span></label>
                <input type="datetime-local" name="start_at" id="start_at" value="{{ $defaultStart }}"
                       class="form-control @error('start_at') is-invalid @enderror" required>
                @error('start_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="end_at" class="form-label">Kết thúc <span class="text-danger">*</span></label>
                <input type="datetime-local" name="end_at" id="end_at" value="{{ $defaultEnd }}"
                       class="form-control @error('end_at') is-invalid @enderror" required>
                @error('end_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                       @checked(old('is_active', $voucher->is_active ?? true))>
                <label class="form-check-label fw-medium" for="is_active">Kích hoạt mã giảm giá</label>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const typeSel = document.getElementById('v-discount-type');
        const unitEl  = document.getElementById('v-discount-unit');
        const maxWrap = document.getElementById('v-max-discount-wrap');

        function sync() {
            const isPercent = typeSel.value === 'percent';
            if (unitEl) unitEl.textContent = isPercent ? '%' : 'VNĐ';
            if (maxWrap) maxWrap.classList.toggle('d-none', !isPercent);
        }
        typeSel?.addEventListener('change', sync);
    })();
</script>
@endpush
