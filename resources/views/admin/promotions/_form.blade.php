@php
    $currentScope = old('scope', $promotion->scope ?? \App\Models\Promotion::SCOPE_CATEGORY);
    $currentType  = old('discount_type', $promotion->discount_type ?? \App\Models\Promotion::TYPE_PERCENT);
    $pickedIds    = array_map('intval', (array) old('product_ids', $selectedProductIds ?? []));
    $defaultStart = old('start_at', isset($promotion) && $promotion->start_at ? $promotion->start_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
    $defaultEnd   = old('end_at', isset($promotion) && $promotion->end_at ? $promotion->end_at->format('Y-m-d\TH:i') : now()->addDays(3)->format('Y-m-d\TH:i'));
@endphp

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <x-input name="name" label="Tên đợt sale" required
                 :value="$promotion->name ?? ''" placeholder="VD: Flash Sale Cuối Tuần – Chăm Sóc Da" />

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả ngắn</label>
            <textarea name="description" id="description" rows="2"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Ghi chú chương trình khuyến mãi hiển thị cho khách hàng...">{{ old('description', $promotion->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="discount_type" class="form-label">Kiểu giảm giá <span class="text-danger">*</span></label>
                <select name="discount_type" id="discount_type" class="form-select @error('discount_type') is-invalid @enderror">
                    @foreach (\App\Models\Promotion::DISCOUNT_TYPES as $key => $label)
                        <option value="{{ $key }}" @selected($currentType === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('discount_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="discount_value" class="form-label">Mức giảm <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" name="discount_value" id="discount_value" min="1"
                           value="{{ old('discount_value', $promotion->discount_value ?? 20) }}"
                           class="form-control @error('discount_value') is-invalid @enderror" required>
                    <span class="input-group-text" id="discount-unit">{{ $currentType === 'percent' ? '%' : 'VNĐ' }}</span>
                    @error('discount_value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-text">Giảm theo % tối đa 90%. Giá sau giảm không bao giờ thấp hơn 1.000đ.</div>
            </div>
        </div>

        <div class="mb-3">
            <label for="scope" class="form-label">Phạm vi áp dụng <span class="text-danger">*</span></label>
            <select name="scope" id="scope" class="form-select @error('scope') is-invalid @enderror">
                @foreach (\App\Models\Promotion::SCOPES as $key => $label)
                    <option value="{{ $key }}" @selected($currentScope === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('scope')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Chọn Danh mục --}}
        <div id="scope-category-box" class="mb-3 {{ $currentScope === 'category' ? '' : 'd-none' }}">
            <label for="category_id" class="form-label">Chọn danh mục áp dụng <span class="text-danger">*</span></label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Chọn danh mục --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $promotion->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Chọn Thương hiệu --}}
        <div id="scope-brand-box" class="mb-3 {{ $currentScope === 'brand' ? '' : 'd-none' }}">
            <label for="brand_id" class="form-label">Chọn thương hiệu áp dụng <span class="text-danger">*</span></label>
            <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                <option value="">-- Chọn thương hiệu --</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(old('brand_id', $promotion->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
            @error('brand_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Chọn Sản phẩm cụ thể --}}
        <div id="scope-products-box" class="mb-3 {{ $currentScope === 'products' ? '' : 'd-none' }}">
            <label class="form-label">Chọn sản phẩm áp dụng <span class="text-danger">*</span></label>
            <input type="text" id="promo-product-filter" class="form-control form-control-sm mb-2" placeholder="Gõ tên để tìm nhanh sản phẩm...">
            <div class="border rounded p-2 bg-light" style="max-height: 260px; overflow-y: auto;">
                @foreach ($products as $prod)
                    <label class="d-flex align-items-center justify-content-between gap-2 py-1 px-2 border-bottom promo-prod-row"
                           data-name="{{ mb_strtolower($prod->name) }}" style="cursor: pointer;">
                        <span class="d-flex align-items-center gap-2 small">
                            <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}"
                                   class="form-check-input m-0" @checked(in_array($prod->id, $pickedIds, true))>
                            <span>{{ $prod->name }}</span>
                        </span>
                        <span class="small text-secondary text-nowrap">{{ number_format($prod->price) }}đ (Tồn: {{ $prod->stock }})</span>
                    </label>
                @endforeach
            </div>
            @error('product_ids')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="border rounded p-3 bg-light">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock me-1"></i> Lịch chạy &amp; Trạng thái</h6>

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

            <div class="mb-3">
                <label for="max_uses" class="form-label">Giới hạn suất mua (tùy chọn)</label>
                <input type="number" name="max_uses" id="max_uses" min="1"
                       value="{{ old('max_uses', $promotion->max_uses ?? '') }}"
                       class="form-control @error('max_uses') is-invalid @enderror"
                       placeholder="Bỏ trống = không giới hạn">
                @error('max_uses')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">
                    Tổng số lượng sản phẩm tối đa được hưởng giá sale. Hết suất hệ thống tự ngưng giảm giá.
                    @if(isset($promotion) && $promotion->used_count > 0)
                        <br><strong>Đã dùng: {{ $promotion->used_count }} suất.</strong>
                    @endif
                </div>
            </div>

            <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                       @checked(old('is_active', $promotion->is_active ?? true))>
                <label class="form-check-label fw-medium" for="is_active">Kích hoạt đợt sale</label>
                <div class="form-text">Tắt công tắc nếu muốn tạm dừng ngay mà không cần xóa.</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const scopeSel = document.getElementById('scope');
        const typeSel  = document.getElementById('discount_type');
        const unitEl   = document.getElementById('discount-unit');
        const boxes    = {
            category: document.getElementById('scope-category-box'),
            brand:    document.getElementById('scope-brand-box'),
            products: document.getElementById('scope-products-box'),
        };

        function syncScope() {
            const val = scopeSel.value;
            Object.entries(boxes).forEach(([k, el]) => el && el.classList.toggle('d-none', k !== val));
        }
        function syncUnit() {
            if (unitEl) unitEl.textContent = typeSel.value === 'percent' ? '%' : 'VNĐ';
        }
        scopeSel?.addEventListener('change', syncScope);
        typeSel?.addEventListener('change', syncUnit);

        const filterInput = document.getElementById('promo-product-filter');
        filterInput?.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.promo-prod-row').forEach(function (row) {
                row.classList.toggle('d-none', q !== '' && !(row.dataset.name || '').includes(q));
            });
        });
    })();
</script>
@endpush
