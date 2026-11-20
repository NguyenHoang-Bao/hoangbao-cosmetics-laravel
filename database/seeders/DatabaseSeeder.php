<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Users ───
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@hoangbao.com'],
            [
                'name'     => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // Customer test
        User::firstOrCreate(
            ['email' => 'customer@hoangbao.com'],
            [
                'name'     => 'Khách Hàng Test',
                'username' => 'customer',
                'password' => Hash::make('password'),
                'role'     => 'customer',
                'status'   => 'active',
            ]
        );

        // ─── Dữ liệu danh mục, thương hiệu, sản phẩm ───
        $this->call([
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
