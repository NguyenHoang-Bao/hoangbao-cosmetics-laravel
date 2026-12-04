<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Seeder demo dùng Factory (Lab 8). KHÔNG được gọi trong DatabaseSeeder.
 * Chỉ chạy khi chủ động muốn thêm dữ liệu giả:
 *   php artisan db:seed --class=DemoFactorySeeder
 */
class DemoFactorySeeder extends Seeder
{
    public function run(): void
    {
        $brand = Brand::factory()->create();

        // 3 danh mục, mỗi danh mục 4 sản phẩm cùng một thương hiệu
        Category::factory()
            ->count(3)
            ->has(Product::factory()->count(4)->for($brand))
            ->create();
    }
}
