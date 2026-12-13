<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Slug khớp với App\Models\Category::BANNERS để hiển thị banner trên trang chủ
        $categories = [
            ['name' => 'Son Môi',             'slug' => 'son-moi'],
            ['name' => 'Kem Chống Nắng',      'slug' => 'kem-chong-nang'],
            ['name' => 'Sữa Rửa Mặt',         'slug' => 'sua-rua-mat'],
            ['name' => 'Tinh Chất & Serum',   'slug' => 'tinh-chat'],
            ['name' => 'Kem Dưỡng Ẩm',        'slug' => 'kem-duong'],
            ['name' => 'Nước Tẩy Trang',      'slug' => 'tay-trang'],
            ['name' => 'Mặt Nạ Dưỡng Da',     'slug' => 'mat-na'],
            ['name' => 'Tẩy Tế Bào Chết',     'slug' => 'tay-da-chet'],
            ['name' => 'Phấn Nước Cushion',   'slug' => 'cushion'],
            ['name' => 'Kem Lót & Kem Nền',   'slug' => 'kem-lot-nen'],
            ['name' => 'Phấn Phủ Kiềm Dầu',   'slug' => 'phan-phu'],
            ['name' => 'Chăm Sóc Vùng Mắt',   'slug' => 'kem-duong-mat'],
            ['name' => 'Chăm Sóc Cơ Thể',     'slug' => 'cham-soc-co-the'],
            ['name' => 'Thực Phẩm Chức Năng', 'slug' => 'tpcn'],
            ['name' => 'Chăm Sóc Tóc',        'slug' => 'cham-soc-toc'],
            ['name' => 'Nước Hoa',            'slug' => 'nuoc-hoa'],
        ];

        $now = now();

        foreach ($categories as $cat) {
            DB::table('categories')->insertOrIgnore([
                'name'       => $cat['name'],
                'slug'       => $cat['slug'],
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
