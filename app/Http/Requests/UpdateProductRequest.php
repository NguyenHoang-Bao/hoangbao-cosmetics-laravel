<?php

namespace App\Http\Requests;

/**
 * Validate dữ liệu khi SỬA sản phẩm.
 * Rules, messages, attributes giống hệt lúc thêm nên kế thừa lớp Store.
 * Không dùng Rule::unique cho tên sản phẩm: project cho phép trùng tên,
 * Controller tự thêm hậu tố vào slug (son-kem, son-kem-2, ...).
 */
class UpdateProductRequest extends StoreProductRequest
{
}
