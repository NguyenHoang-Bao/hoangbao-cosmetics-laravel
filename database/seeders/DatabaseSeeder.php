<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Tài khoản mẫu (khớp với 3 nút đăng nhập nhanh trong auth/login.blade.php, MK: 123456) ───
        $users = [
            [
                'username' => 'hoangbao_admin',
                'name'     => 'Quản Trị Viên (Shop Cosmetics)',
                'email'    => 'admin@shopcosmetics.vn',
                'phone'    => '0901234568',
                'password' => '123456',
                'role'     => User::ROLE_ADMIN,
                'status'   => 'active',
            ],
            [
                'username' => 'kho_hoangbao',
                'name'     => 'Nhân Viên Kho (Shop Cosmetics)',
                'email'    => 'kho@shopcosmetics.vn',
                'phone'    => '0902345678',
                'password' => '123456',
                'role'     => User::ROLE_STAFF,
                'status'   => 'active',
            ],
            [
                'username' => 'khach_an',
                'name'     => 'Nguyễn Văn An',
                'email'    => 'nguyenvanan@gmail.com',
                'phone'    => '0912345671',
                'password' => '123456',
                'role'     => User::ROLE_CUSTOMER,
                'status'   => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                $user
            );
        }

        // ─── Dữ liệu mỹ phẩm: danh mục, thương hiệu, nhà cung cấp, sản phẩm, đợt sale, voucher ───
        $this->call([
            CategorySeeder::class,
            BrandSeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            PromotionSeeder::class,
            VoucherSeeder::class,
        ]);
    }
}
