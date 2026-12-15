<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

abstract class Controller
{
    use AuthorizesRequests; // cho phép gọi $this->authorize() trong Controller

    /**
     * Tạo slug không trùng cho model có cột `slug` (vd: "son-moi", trùng thì "son-moi-2", "son-moi-3"...).
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function makeUniqueSlug(string $modelClass, string $name, ?int $ignoreId = null, string $fallback = 'item'): string
    {
        $base = Str::slug($name) ?: $fallback;
        $slug = $base;
        $i = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Lưu file ảnh upload vào thư mục public/{$dir} và trả về đường dẫn tương đối để lưu DB.
     * Ví dụ: uploadImage($request->file('thumbnail'), 'uploads/products')
     *        => "uploads/products/1729312345_son-kem.jpg"
     * Lưu thẳng trong public/ nên không cần chạy php artisan storage:link.
     *
     * Khác với cách trong tài liệu môn học:
     *   - Tài liệu: $file->store('products', 'public') lưu vào storage/app/public/products,
     *     phải chạy php artisan storage:link để tạo liên kết public/storage, hiển thị bằng
     *     asset('storage/' . $path). Tên file do Laravel tự sinh ngẫu nhiên.
     *   - Project: $file->move(public_path(...)) chép thẳng vào public/uploads, trình duyệt
     *     truy cập được ngay, hiển thị bằng asset($path). Tên file = thời gian + tên gốc dạng slug.
     * Nhóm chọn cách này vì chạy trên máy khác không cần thêm bước storage:link (symlink trên
     * Windows hay lỗi quyền) và đường dẫn ảnh cũ trong DB đang theo dạng "uploads/...".
     * Đổi lại: file upload nằm chung với mã nguồn công khai, nên bắt buộc validate image + mimes.
     */
    protected function uploadImage(UploadedFile $file, string $dir): string
    {
        $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $ext  = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $fileName = time() . '_' . Str::lower(Str::random(6)) . '_' . $slug . '.' . $ext;

        $file->move(public_path($dir), $fileName);

        return $dir . '/' . $fileName;
    }

    /**
     * Xóa file ảnh cũ (chỉ xóa ảnh do mình upload trong public/uploads, không đụng ảnh Cloudinary).
     */
    protected function deleteUploadedImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
