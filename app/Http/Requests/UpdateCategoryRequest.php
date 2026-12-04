<?php

namespace App\Http\Requests;

use App\Rules\NoForbiddenWords;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/** Validate dữ liệu khi SỬA danh mục (dùng lại messages() và attributes() của lớp Store) */
class UpdateCategoryRequest extends StoreCategoryRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // ignore(): không tính bản ghi đang sửa, để giữ nguyên tên cũ không bị báo trùng.
            // route('category') là model lấy từ tham số {category} trên URL.
            'name'   => ['required', 'string', 'max:255', new NoForbiddenWords, Rule::unique('categories', 'name')->ignore($this->route('category'))],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
