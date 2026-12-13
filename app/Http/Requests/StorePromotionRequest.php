<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validate dữ liệu khi tạo / sửa Đợt sale */
class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $promotion   = $this->route('promotion');
        $minMaxUses  = max(1, (int) ($promotion?->used_count ?? 0));
        $maxDiscount = $this->input('discount_type') === Promotion::TYPE_PERCENT ? 90 : 100000000;

        return [
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'discount_type'  => ['required', Rule::in(array_keys(Promotion::DISCOUNT_TYPES))],
            'discount_value' => ['required', 'integer', 'min:1', 'max:' . $maxDiscount],
            'scope'          => ['required', Rule::in(array_keys(Promotion::SCOPES))],
            'category_id'    => ['nullable', 'required_if:scope,' . Promotion::SCOPE_CATEGORY, 'exists:categories,id'],
            'brand_id'       => ['nullable', 'required_if:scope,' . Promotion::SCOPE_BRAND, 'exists:brands,id'],
            'product_ids'    => ['nullable', 'required_if:scope,' . Promotion::SCOPE_PRODUCTS, 'array', 'min:1'],
            'product_ids.*'  => ['integer', 'exists:products,id'],
            'start_at'       => ['required', 'date'],
            'end_at'         => ['required', 'date', 'after:start_at'],
            'is_active'      => ['nullable', 'boolean'],
            'max_uses'       => ['nullable', 'integer', 'min:' . $minMaxUses, 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'            => 'Tên đợt sale không được để trống.',
            'name.max'                 => 'Tên đợt sale tối đa 255 ký tự.',
            'discount_type.required'   => 'Vui lòng chọn kiểu giảm giá.',
            'discount_type.in'         => 'Kiểu giảm giá không hợp lệ.',
            'discount_value.required'  => 'Vui lòng nhập mức giảm.',
            'discount_value.integer'   => 'Mức giảm phải là số nguyên.',
            'discount_value.min'       => 'Mức giảm phải lớn hơn 0.',
            'discount_value.max'       => $this->input('discount_type') === Promotion::TYPE_PERCENT
                ? 'Phần trăm giảm tối đa 90%.'
                : 'Số tiền giảm không hợp lệ.',
            'scope.required'           => 'Vui lòng chọn phạm vi áp dụng.',
            'scope.in'                 => 'Phạm vi áp dụng không hợp lệ.',
            'category_id.required_if'  => 'Vui lòng chọn danh mục áp dụng.',
            'category_id.exists'       => 'Danh mục đã chọn không tồn tại.',
            'brand_id.required_if'     => 'Vui lòng chọn thương hiệu áp dụng.',
            'brand_id.exists'          => 'Thương hiệu đã chọn không tồn tại.',
            'product_ids.required_if'  => 'Vui lòng chọn ít nhất 1 sản phẩm cho đợt sale.',
            'product_ids.min'          => 'Vui lòng chọn ít nhất 1 sản phẩm cho đợt sale.',
            'start_at.required'        => 'Vui lòng chọn thời gian bắt đầu.',
            'start_at.date'            => 'Thời gian bắt đầu không hợp lệ.',
            'end_at.required'          => 'Vui lòng chọn thời gian kết thúc.',
            'end_at.date'              => 'Thời gian kết thúc không hợp lệ.',
            'end_at.after'             => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
            'max_uses.integer'         => 'Giới hạn suất mua phải là số nguyên.',
            'max_uses.min'             => 'Giới hạn suất mua không được nhỏ hơn số suất đã dùng (:min).',
        ];
    }
}
