<?php

namespace App\Http\Requests;

use App\Models\Voucher;
use App\Services\VoucherService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validate dữ liệu khi tạo / sửa Mã giảm giá (Voucher) */
class StoreVoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge(['code' => VoucherService::normalizeCode($this->input('code'))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $voucher     = $this->route('voucher');
        $minLimit    = max(1, (int) ($voucher?->used_count ?? 0));
        $maxDiscount = $this->input('discount_type') === Voucher::TYPE_PERCENT ? 90 : 100000000;

        return [
            'code'             => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('vouchers', 'code')->ignore($voucher)],
            'name'             => ['required', 'string', 'max:255'],
            'discount_type'    => ['required', Rule::in(array_keys(Voucher::DISCOUNT_TYPES))],
            'discount_value'   => ['required', 'integer', 'min:1', 'max:' . $maxDiscount],
            'max_discount'     => ['nullable', 'integer', 'min:1000'],
            'min_order_amount' => ['nullable', 'integer', 'min:0'],
            'usage_limit'      => ['nullable', 'integer', 'min:' . $minLimit, 'max:1000000'],
            'start_at'         => ['required', 'date'],
            'end_at'           => ['required', 'date', 'after:start_at'],
            'is_active'        => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'          => 'Mã giảm giá không được để trống.',
            'code.regex'             => 'Mã giảm giá chỉ gồm chữ không dấu, số, gạch ngang (-) hoặc gạch dưới (_).',
            'code.unique'            => 'Mã giảm giá này đã tồn tại.',
            'name.required'          => 'Tên chương trình voucher không được để trống.',
            'discount_type.required' => 'Vui lòng chọn kiểu giảm.',
            'discount_value.required'=> 'Vui lòng nhập mức giảm.',
            'discount_value.min'     => 'Mức giảm phải lớn hơn 0.',
            'discount_value.max'     => $this->input('discount_type') === Voucher::TYPE_PERCENT
                ? 'Phần trăm giảm tối đa 90%.'
                : 'Số tiền giảm không hợp lệ.',
            'max_discount.min'       => 'Mức giảm tối đa phải từ 1.000đ trở lên.',
            'min_order_amount.min'   => 'Giá trị đơn tối thiểu không được âm.',
            'usage_limit.min'        => 'Giới hạn lượt dùng không được nhỏ hơn số lượt đã sử dụng (:min).',
            'start_at.required'      => 'Vui lòng chọn thời gian bắt đầu.',
            'end_at.required'        => 'Vui lòng chọn thời gian kết thúc.',
            'end_at.after'           => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
        ];
    }
}
