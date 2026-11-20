<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Áo Thun',       'slug' => 'ao-thun'],
            ['name' => 'Áo Sơ Mi',      'slug' => 'ao-so-mi'],
            ['name' => 'Áo Khoác',      'slug' => 'ao-khoac'],
            ['name' => 'Quần Jeans',    'slug' => 'quan-jeans'],
            ['name' => 'Quần Tây',      'slug' => 'quan-tay'],
            ['name' => 'Váy & Đầm',     'slug' => 'vay-dam'],
            ['name' => 'Đồ Thể Thao',   'slug' => 'do-the-thao'],
            ['name' => 'Phụ Kiện',      'slug' => 'phu-kien'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insertOrIgnore([
                'name'       => $cat['name'],
                'slug'       => $cat['slug'],
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
