<?php

namespace App\Http\Requests;

use App\Rules\NoForbiddenWords;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validate dữ liệu khi THÊM danh mục */
class StoreCategoryRequest extends FormRequest
{
    /** Quyền truy cập đã được route kiểm tra bằng middleware auth + role:admin */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255', new NoForbiddenWords, Rule::unique('categories', 'name')],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    /** Thông báo lỗi tiếng Việt, khóa dạng "tên_trường.tên_rule" */
    public function messages(): array
    {
        return [
            'name.required'   => 'Tên danh mục không được để trống.',
            'name.unique'     => 'Tên danh mục đã tồn tại.',
            'status.required' => 'Vui lòng chọn trạng thái.',
        ];
    }

    /** Tên trường tiếng Việt, thay vào chỗ :attribute trong thông báo lỗi */
    public function attributes(): array
    {
        return [
            'name'   => 'tên danh mục',
            'status' => 'trạng thái',
        ];
    }
}
