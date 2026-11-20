<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy ID category và brand từ DB
        $cat = fn(string $slug) => DB::table('categories')->where('slug', $slug)->value('id');
        $brd = fn(string $slug) => DB::table('brands')->where('slug', $slug)->value('id');

        $products = [
            // ─── Áo Thun ───
            [
                'name'           => 'Áo Thun Basic Trắng',
                'slug'           => 'ao-thun-basic-trang',
                'category_id'    => $cat('ao-thun'),
                'brand_id'       => $brd('basic-co'),
                'price'          => 199000,
                'original_price' => 249000,
                'stock'          => 50,
                'description'    => 'Áo thun basic cổ tròn, chất liệu cotton 100%, thoáng mát.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Áo Thun Oversize Đen',
                'slug'           => 'ao-thun-oversize-den',
                'category_id'    => $cat('ao-thun'),
                'brand_id'       => $brd('urban-style'),
                'price'          => 259000,
                'original_price' => 0,
                'stock'          => 35,
                'description'    => 'Áo thun oversize form rộng, phong cách streetwear.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Áo Thun Kẻ Sọc',
                'slug'           => 'ao-thun-ke-soc',
                'category_id'    => $cat('ao-thun'),
                'brand_id'       => $brd('hoang-bao'),
                'price'          => 220000,
                'original_price' => 280000,
                'stock'          => 40,
                'description'    => 'Áo thun kẻ sọc ngang phong cách Pháp, màu sắc tươi sáng.',
                'status'         => 'active',
            ],

            // ─── Áo Sơ Mi ───
            [
                'name'           => 'Sơ Mi Trắng Công Sở',
                'slug'           => 'so-mi-trang-cong-so',
                'category_id'    => $cat('ao-so-mi'),
                'brand_id'       => $brd('minimal'),
                'price'          => 350000,
                'original_price' => 420000,
                'stock'          => 25,
                'description'    => 'Áo sơ mi trắng dài tay, phù hợp môi trường văn phòng.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Sơ Mi Flannel Kẻ Ô',
                'slug'           => 'so-mi-flannel-ke-o',
                'category_id'    => $cat('ao-so-mi'),
                'brand_id'       => $brd('local-brand'),
                'price'          => 290000,
                'original_price' => 0,
                'stock'          => 30,
                'description'    => 'Áo sơ mi flannel kẻ ô form rộng, thích hợp mùa thu đông.',
                'status'         => 'active',
            ],

            // ─── Áo Khoác ───
            [
                'name'           => 'Áo Khoác Bomber Đen',
                'slug'           => 'ao-khoac-bomber-den',
                'category_id'    => $cat('ao-khoac'),
                'brand_id'       => $brd('urban-style'),
                'price'          => 590000,
                'original_price' => 720000,
                'stock'          => 15,
                'description'    => 'Áo khoác bomber unisex, chất liệu polyester chống gió nhẹ.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Áo Khoác Denim',
                'slug'           => 'ao-khoac-denim',
                'category_id'    => $cat('ao-khoac'),
                'brand_id'       => $brd('trendy'),
                'price'          => 480000,
                'original_price' => 0,
                'stock'          => 20,
                'description'    => 'Áo khoác jeans denim form vừa, phối đồ linh hoạt.',
                'status'         => 'active',
            ],

            // ─── Quần Jeans ───
            [
                'name'           => 'Quần Jeans Skinny Xanh',
                'slug'           => 'quan-jeans-skinny-xanh',
                'category_id'    => $cat('quan-jeans'),
                'brand_id'       => $brd('hoang-bao'),
                'price'          => 420000,
                'original_price' => 520000,
                'stock'          => 30,
                'description'    => 'Quần jeans skinny co giãn nhẹ, ôm dáng, màu xanh indigo.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Quần Jeans Baggy Trắng',
                'slug'           => 'quan-jeans-baggy-trang',
                'category_id'    => $cat('quan-jeans'),
                'brand_id'       => $brd('local-brand'),
                'price'          => 390000,
                'original_price' => 0,
                'stock'          => 22,
                'description'    => 'Quần jeans baggy form rộng màu trắng, phong cách Y2K.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Quần Jeans Straight Xám',
                'slug'           => 'quan-jeans-straight-xam',
                'category_id'    => $cat('quan-jeans'),
                'brand_id'       => $brd('minimal'),
                'price'          => 450000,
                'original_price' => 550000,
                'stock'          => 18,
                'description'    => 'Quần jeans straight màu xám đậm, phù hợp nhiều style.',
                'status'         => 'active',
            ],

            // ─── Quần Tây ───
            [
                'name'           => 'Quần Tây Đen Công Sở',
                'slug'           => 'quan-tay-den-cong-so',
                'category_id'    => $cat('quan-tay'),
                'brand_id'       => $brd('minimal'),
                'price'          => 380000,
                'original_price' => 450000,
                'stock'          => 28,
                'description'    => 'Quần tây đen dáng suông, chất liệu mềm mịn, không nhăn.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Quần Wide Leg Be',
                'slug'           => 'quan-wide-leg-be',
                'category_id'    => $cat('quan-tay'),
                'brand_id'       => $brd('trendy'),
                'price'          => 340000,
                'original_price' => 0,
                'stock'          => 24,
                'description'    => 'Quần ống rộng màu be, trendy và tôn dáng.',
                'status'         => 'active',
            ],

            // ─── Váy & Đầm ───
            [
                'name'           => 'Đầm Hoa Nhí Midi',
                'slug'           => 'dam-hoa-nhi-midi',
                'category_id'    => $cat('vay-dam'),
                'brand_id'       => $brd('hoang-bao'),
                'price'          => 490000,
                'original_price' => 590000,
                'stock'          => 20,
                'description'    => 'Đầm midi hoạ tiết hoa nhí, dáng xòe nhẹ, phù hợp đi chơi.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Váy Jean Mini',
                'slug'           => 'vay-jean-mini',
                'category_id'    => $cat('vay-dam'),
                'brand_id'       => $brd('urban-style'),
                'price'          => 320000,
                'original_price' => 0,
                'stock'          => 15,
                'description'    => 'Váy jean mini cạp cao, cá tính, năng động.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Đầm Trơn Màu Pastel',
                'slug'           => 'dam-tron-mau-pastel',
                'category_id'    => $cat('vay-dam'),
                'brand_id'       => $brd('basic-co'),
                'price'          => 420000,
                'original_price' => 500000,
                'stock'          => 18,
                'description'    => 'Đầm trơn màu pastel nhẹ nhàng, chất liệu linen thoáng mát.',
                'status'         => 'active',
            ],

            // ─── Đồ Thể Thao ───
            [
                'name'           => 'Set Áo Quần Tập Gym',
                'slug'           => 'set-ao-quan-tap-gym',
                'category_id'    => $cat('do-the-thao'),
                'brand_id'       => $brd('trendy'),
                'price'          => 580000,
                'original_price' => 680000,
                'stock'          => 12,
                'description'    => 'Bộ đồ tập gym co giãn 4 chiều, thấm hút mồ hôi tốt.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Quần Jogger Thể Thao',
                'slug'           => 'quan-jogger-the-thao',
                'category_id'    => $cat('do-the-thao'),
                'brand_id'       => $brd('urban-style'),
                'price'          => 270000,
                'original_price' => 0,
                'stock'          => 35,
                'description'    => 'Quần jogger thể thao form rộng thoải mái, có túi tiện lợi.',
                'status'         => 'active',
            ],

            // ─── Phụ Kiện ───
            [
                'name'           => 'Mũ Bucket Vải',
                'slug'           => 'mu-bucket-vai',
                'category_id'    => $cat('phu-kien'),
                'brand_id'       => $brd('local-brand'),
                'price'          => 149000,
                'original_price' => 199000,
                'stock'          => 60,
                'description'    => 'Mũ bucket vải canvas, che nắng tốt, unisex.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Túi Tote Canvas',
                'slug'           => 'tui-tote-canvas',
                'category_id'    => $cat('phu-kien'),
                'brand_id'       => $brd('hoang-bao'),
                'price'          => 189000,
                'original_price' => 0,
                'stock'          => 45,
                'description'    => 'Túi tote canvas in hoạ tiết, dung tích lớn, thân thiện môi trường.',
                'status'         => 'active',
            ],
            [
                'name'           => 'Thắt Lưng Da PU',
                'slug'           => 'that-lung-da-pu',
                'category_id'    => $cat('phu-kien'),
                'brand_id'       => $brd('minimal'),
                'price'          => 129000,
                'original_price' => 159000,
                'stock'          => 50,
                'description'    => 'Thắt lưng da PU cao cấp, khoá kim loại bền đẹp.',
                'status'         => 'active',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insertOrIgnore(array_merge($product, [
                'thumbnail'  => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
