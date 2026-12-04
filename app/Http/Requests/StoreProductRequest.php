<?php

namespace App\Http\Requests;

use App\Rules\NoForbiddenWords;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/** Validate dữ liệu khi THÊM sản phẩm */
class StoreProductRequest extends FormRequest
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
            'name'           => ['required', 'string', 'max:255', new NoForbiddenWords],
            'category_id'    => ['required', 'exists:categories,id'],
            'brand_id'       => ['required', 'exists:brands,id'],
            'price'          => ['required', 'numeric', 'min:1000'],
            'original_price' => ['nullable', 'numeric', 'gte:price'],
            'stock'          => ['required', 'integer', 'min:0'],
            'status'         => ['required', 'in:active,inactive'],
            'description'    => ['nullable', 'string'],
            'usage'          => ['nullable', 'string'],
            'ingredients'    => ['nullable', 'string'],
            'thumbnail'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // max tính bằng KB
            'thumbnail_url'  => ['nullable', 'string', 'max:255'],
        ];
    }

    /** Thông báo lỗi tiếng Việt, khóa dạng "tên_trường.tên_rule" */
    public function messages(): array
    {
        return [
            'name.required'          => 'Tên sản phẩm không được để trống.',
            'name.max'               => 'Tên sản phẩm tối đa 255 ký tự.',
            'category_id.required'   => 'Vui lòng chọn danh mục.',
            'category_id.exists'     => 'Danh mục không hợp lệ.',
            'brand_id.required'      => 'Vui lòng chọn thương hiệu.',
            'brand_id.exists'        => 'Thương hiệu không hợp lệ.',
            'price.required'         => 'Vui lòng nhập giá bán.',
            'price.numeric'          => 'Giá bán phải là số.',
            'price.min'              => 'Giá bán tối thiểu 1.000 đ.',
            'original_price.numeric' => 'Giá gốc phải là số.',
            'original_price.gte'     => 'Giá gốc phải lớn hơn hoặc bằng giá bán.',
            'stock.required'         => 'Vui lòng nhập số lượng tồn kho.',
            'stock.integer'          => 'Tồn kho phải là số nguyên.',
            'stock.min'              => 'Tồn kho không được âm.',
            'status.required'        => 'Vui lòng chọn trạng thái.',
            'status.in'              => 'Trạng thái không hợp lệ.',
            'thumbnail.image'        => 'File tải lên phải là hình ảnh.',
            'thumbnail.mimes'        => 'Ảnh chỉ chấp nhận jpg, jpeg, png, webp.',
            'thumbnail.max'          => 'Ảnh tối đa 2MB.',
        ];
    }

    /** Tên trường tiếng Việt, thay vào chỗ :attribute trong thông báo lỗi */
    public function attributes(): array
    {
        return [
            'name'           => 'tên sản phẩm',
            'category_id'    => 'danh mục',
            'brand_id'       => 'thương hiệu',
            'price'          => 'giá bán',
            'original_price' => 'giá gốc',
            'stock'          => 'tồn kho',
            'status'         => 'trạng thái',
            'description'    => 'mô tả sản phẩm',
            'usage'          => 'công dụng',
            'ingredients'    => 'thành phần',
            'thumbnail'      => 'ảnh đại diện',
            'thumbnail_url'  => 'đường dẫn ảnh',
        ];
    }
}
