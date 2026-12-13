<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'    => "Công ty TNHH L'Oréal Việt Nam",
                'phone'   => '02839103000',
                'email'   => 'ncc1@shopcosmetics.vn',
                'address' => 'Tầng 10, Tòa nhà Vincom Center, 72 Lê Thánh Tôn, P. Bến Nghé, Quận 1, TP. Hồ Chí Minh',
            ],
            [
                'name'    => 'Công ty Cổ phần Mỹ phẩm Cocoon Việt Nam',
                'phone'   => '02838328228',
                'email'   => 'ncc2@shopcosmetics.vn',
                'address' => '14D1 Đường Thảo Điền, Thảo Điền, TP. Thủ Đức, TP. Hồ Chí Minh',
            ],
            [
                'name'    => 'Công ty TNHH DKSH Việt Nam',
                'phone'   => '02838125848',
                'email'   => 'ncc3@shopcosmetics.vn',
                'address' => 'Tòa nhà Viettel, 285 Cách Mạng Tháng Tám, Phường 12, Quận 10, TP. Hồ Chí Minh',
            ],
            [
                'name'    => 'Công ty TNHH Amorepacific Việt Nam',
                'phone'   => '02838246232',
                'email'   => 'ncc4@shopcosmetics.vn',
                'address' => 'Lầu 4A, Vincom Center, 72 Lê Thánh Tôn, P. Bến Nghé, Quận 1, TP. Hồ Chí Minh',
            ],
            [
                'name'    => 'Công ty TNHH Rohto-Mentholatum Việt Nam',
                'phone'   => '02743743631',
                'email'   => 'ncc5@shopcosmetics.vn',
                'address' => 'Số 16 VSIP, Đường số 5, KCN Việt Nam - Singapore, Thuận An, Bình Dương',
            ],
            [
                'name'    => 'Công ty TNHH Quốc tế Unilever Việt Nam',
                'phone'   => '02854135686',
                'email'   => 'ncc6@shopcosmetics.vn',
                'address' => 'A2-3 Khu đô thị mới Phú Mỹ Hưng, Tân Phong, Quận 7, TP. Hồ Chí Minh',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
                ['email' => $supplier['email']],
                $supplier
            );
        }
    }
}
