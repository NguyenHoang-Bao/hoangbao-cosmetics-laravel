<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'code'             => 'SHOP10',
                'name'             => 'Giảm 10% tối đa 100K cho đơn từ 200K',
                'discount_type'    => Voucher::TYPE_PERCENT,
                'discount_value'   => 10,
                'max_discount'     => 100000,
                'min_order_amount' => 200000,
                'usage_limit'      => 100,
                'start_at'         => now()->subDay(),
                'end_at'           => now()->addDays(30),
                'is_active'        => true,
            ],
            [
                'code'             => 'GIAM50K',
                'name'             => 'Giảm thẳng 50.000đ cho đơn từ 400K',
                'discount_type'    => Voucher::TYPE_FIXED,
                'discount_value'   => 50000,
                'max_discount'     => null,
                'min_order_amount' => 400000,
                'usage_limit'      => 50,
                'start_at'         => now()->subDay(),
                'end_at'           => now()->addDays(30),
                'is_active'        => true,
            ],
            [
                'code'             => 'WELCOME20',
                'name'             => 'Ưu đãi thành viên mới - Giảm 20% tối đa 80K',
                'discount_type'    => Voucher::TYPE_PERCENT,
                'discount_value'   => 20,
                'max_discount'     => 80000,
                'min_order_amount' => 150000,
                'usage_limit'      => 30,
                'start_at'         => now()->subDay(),
                'end_at'           => now()->addDays(15),
                'is_active'        => true,
            ],
        ];

        foreach ($vouchers as $v) {
            Voucher::firstOrCreate(['code' => $v['code']], $v);
        }
    }
}
