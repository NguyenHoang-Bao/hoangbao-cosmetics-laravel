<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Hoàng Bảo',   'slug' => 'hoang-bao'],
            ['name' => 'Local Brand',  'slug' => 'local-brand'],
            ['name' => 'Urban Style',  'slug' => 'urban-style'],
            ['name' => 'Basic & Co',   'slug' => 'basic-co'],
            ['name' => 'Trendy',       'slug' => 'trendy'],
            ['name' => 'Minimal',      'slug' => 'minimal'],
        ];

        foreach ($brands as $brand) {
            DB::table('brands')->insertOrIgnore([
                'name'       => $brand['name'],
                'slug'       => $brand['slug'],
                'logo_url'   => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
