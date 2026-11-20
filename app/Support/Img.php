<?php

namespace App\Support;

/**
 * Ghép đường dẫn ảnh trong CSDL với baseURL Cloudinary.
 *   Img::url('home-img/son-moi/soi-moi.webp')
 *   => https://res.cloudinary.com/hb22fnuq/image/upload/home-img/son-moi/soi-moi.webp
 *
 *   Img::url('uploads/products/xxx.jpg')
 *   => http://127.0.0.1:8000/uploads/products/xxx.jpg  (ảnh local – không qua Cloudinary)
 */
class Img
{
    public static function url(?string $path): string
    {
        if (blank($path)) {
            return config('shop.placeholder');
        }

        // Đã là URL đầy đủ thì giữ nguyên (ảnh Cloudinary đang lưu dạng full URL)
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Ảnh upload lên local (public/uploads/...) → dùng asset() để lấy đúng URL
        if (str_starts_with($path, 'uploads/')) {
            return asset($path);
        }

        // Còn lại → đây là public_id Cloudinary, ghép base URL
        return rtrim(config('shop.image_base_url'), '/') . '/' . ltrim($path, '/');
    }
}
