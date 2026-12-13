<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $kemDuongId = Category::where('slug', 'kem-duong')->value('id');
        $tinhChatId = Category::where('slug', 'tinh-chat')->value('id');
        $cocoonId   = Brand::where('slug', 'cocoon')->value('id');

        if ($kemDuongId) {
            Promotion::firstOrCreate(
                ['slug' => 'flash-sale-cuoi-tuan'],
                [
                    'name'           => 'Flash Sale Cuối Tuần',
                    'description'    => 'Giảm ngay 25% cho các dòng Kem Dưỡng Ẩm chính hãng đang có sẵn.',
                    'discount_type'  => Promotion::TYPE_PERCENT,
                    'discount_value' => 25,
                    'scope'          => Promotion::SCOPE_CATEGORY,
                    'category_id'    => $kemDuongId,
                    'brand_id'       => null,
                    'start_at'       => now()->subHours(2),
                    'end_at'         => now()->addDays(2),
                    'is_active'      => true,
                    'max_uses'       => 50,
                ]
            );
        }

        if ($cocoonId) {
            Promotion::firstOrCreate(
                ['slug' => 'uu-dai-thuong-hieu-cocoon'],
                [
                    'name'           => 'Ưu Đãi Thuần Chay Cocoon',
                    'description'    => 'Giảm trực tiếp 30.000đ cho toàn bộ mỹ phẩm thiên nhiên Cocoon.',
                    'discount_type'  => Promotion::TYPE_FIXED,
                    'discount_value' => 30000,
                    'scope'          => Promotion::SCOPE_BRAND,
                    'category_id'    => null,
                    'brand_id'       => $cocoonId,
                    'start_at'       => now()->subDay(),
                    'end_at'         => now()->addDays(5),
                    'is_active'      => true,
                ]
            );
        }

        if ($tinhChatId) {
            Promotion::firstOrCreate(
                ['slug' => 'sieu-sale-tinh-chat-cuoi-thang'],
                [
                    'name'           => 'Siêu Sale Tinh Chất & Serum',
                    'description'    => 'Chương trình sắp mở bán — giảm sâu 30% cho toàn bộ Tinh Chất & Serum.',
                    'discount_type'  => Promotion::TYPE_PERCENT,
                    'discount_value' => 30,
                    'scope'          => Promotion::SCOPE_CATEGORY,
                    'category_id'    => $tinhChatId,
                    'brand_id'       => null,
                    'start_at'       => now()->addDays(4),
                    'end_at'         => now()->addDays(10),
                    'is_active'      => true,
                ]
            );
        }
    }
}
