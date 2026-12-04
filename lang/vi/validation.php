<?php

// Bản dịch thông báo validation (Lab 9 BT06), dùng khi APP_LOCALE=vi.
// Thông báo khai báo riêng trong Form Request / Controller vẫn được ưu tiên hơn file này.
// Rule nào không có ở đây sẽ dùng tiếng Anh mặc định (APP_FALLBACK_LOCALE=en).
return [
    'required'  => 'Vui lòng nhập :attribute.',
    'email'     => ':Attribute không đúng định dạng email.',
    'string'    => ':Attribute phải là chuỗi ký tự.',
    'numeric'   => ':Attribute phải là số.',
    'integer'   => ':Attribute phải là số nguyên.',
    'in'        => ':Attribute không hợp lệ.',
    'exists'    => ':Attribute không tồn tại.',
    'unique'    => ':Attribute đã tồn tại.',
    'confirmed' => ':Attribute nhập lại không khớp.',
    'regex'     => ':Attribute không đúng định dạng.',
    'image'     => ':Attribute phải là hình ảnh.',
    'mimes'     => ':Attribute chỉ chấp nhận định dạng: :values.',
    'uploaded'  => 'Tải :attribute lên thất bại.',

    // max / min / gte có câu riêng theo kiểu dữ liệu
    'max' => [
        'array'   => ':Attribute không được quá :max phần tử.',
        'file'    => ':Attribute không được lớn hơn :max KB.',
        'numeric' => ':Attribute không được lớn hơn :max.',
        'string'  => ':Attribute không được dài quá :max ký tự.',
    ],
    'min' => [
        'array'   => ':Attribute phải có ít nhất :min phần tử.',
        'file'    => ':Attribute phải từ :min KB trở lên.',
        'numeric' => ':Attribute phải từ :min trở lên.',
        'string'  => ':Attribute phải có ít nhất :min ký tự.',
    ],
    'gte' => [
        'array'   => ':Attribute phải có từ :value phần tử trở lên.',
        'file'    => ':Attribute phải từ :value KB trở lên.',
        'numeric' => ':Attribute phải lớn hơn hoặc bằng :value.',
        'string'  => ':Attribute phải có từ :value ký tự trở lên.',
    ],

    // Tên trường tiếng Việt cho các form không khai báo attributes() riêng
    'attributes' => [
        'name'     => 'tên',
        'username' => 'tên đăng nhập',
        'email'    => 'email',
        'phone'    => 'số điện thoại',
        'password' => 'mật khẩu',
        'status'   => 'trạng thái',
    ],
];
