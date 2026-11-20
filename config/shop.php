<?php

return [
    /*
    | Base URL ảnh sản phẩm / logo thương hiệu / banner danh mục.
    | Cột thumbnail trong SQL chỉ lưu đường dẫn tương đối, ví dụ:
    |   cham-soc-toc-ca-nhan/cetaphil/duong-am/hu-kem-....jpg
    | => URL đầy đủ = IMAGE_BASE_URL + '/' + thumbnail
    */
    'image_base_url' => env('IMAGE_BASE_URL', 'https://res.cloudinary.com/hb22fnuq/image/upload'),

    // Ảnh dự phòng khi sản phẩm chưa có ảnh
    'placeholder' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400&q=80&auto=format&fit=crop',

    // Mức cảnh báo tồn kho (dùng chung với Staff)
    'low_stock' => 5,

    // Số sản phẩm mỗi trang ở trang danh mục
    'per_page' => 12,
];
