<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => DB::table('categories')->where('slug', $slug)->value('id');
        $brd = fn (string $slug) => DB::table('brands')->where('slug', $slug)->value('id');

        $products = [
            // ─── Kem Dưỡng Ẩm ───
            [
                'name'           => 'Hũ Kem Dưỡng Ẩm Chuyên Sâu Cho Da Khô Cetaphil Moisturizing Cream',
                'slug'           => 'hu-kem-duong-am-chuyen-sau-cho-da-kho-cetaphil-moisturizing-cream',
                'category_id'    => $cat('kem-duong'),
                'brand_id'       => $brd('cetaphil'),
                'price'          => 435000,
                'original_price' => 500000,
                'stock'          => 50,
                'thumbnail'      => 'cham-soc-toc-ca-nhan/cetaphil/duong-am/hu-kem-duong-am-cetaphil-soothing-moisturizing-cream-2.jpg',
                'description'    => 'Hũ kem dưỡng ẩm Cetaphil Moisturizing Cream giàu dầu hạnh nhân và Vitamin E, khóa ẩm suốt 48 giờ cho da khô và da nhạy cảm.',
                'usage'          => 'Thoa đều lên vùng da khô sáng và tối sau khi làm sạch.',
                'ingredients'    => 'Glycerin, Sweet Almond Oil, Niacinamide, Panthenol, Vitamin E',
            ],
            [
                'name'           => 'Kem Dưỡng Ẩm Chuyên Sâu Cho Da Khô Đến Rất Khô CeraVe Moisturizing Cream',
                'slug'           => 'kem-duong-am-chuyen-sau-cho-da-kho-den-rat-kho-cerave-moisturizing-cream',
                'category_id'    => $cat('kem-duong'),
                'brand_id'       => $brd('cerave'),
                'price'          => 420000,
                'original_price' => 483000,
                'stock'          => 45,
                'thumbnail'      => 'chamsocda-anh/cerave/kem-duong-am/cerave-cong-dung-chuyen-sau-01.jpg',
                'description'    => 'Công nghệ MVE giải phóng dưỡng chất suốt 24 giờ, chứa 3 Ceramides thiết yếu và Hyaluronic Acid giúp phục hồi hàng rào bảo vệ da.',
                'usage'          => 'Lấy lượng vừa đủ thoa nhẹ nhàng lên mặt và cơ thể mỗi ngày.',
                'ingredients'    => 'Ceramide NP, Ceramide AP, Ceramide EOP, Hyaluronic Acid, Glycerin',
            ],
            [
                'name'           => 'Thạch Hoa Hồng Dưỡng Ẩm Cấp Nước Cocoon True Rose Hydro Cream 50ml',
                'slug'           => 'thach-hoa-hong-duong-am-cap-nuoc-cocoon-true-rose-hydro-cream-50ml',
                'category_id'    => $cat('kem-duong'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 195000,
                'original_price' => 224000,
                'stock'          => 40,
                'thumbnail'      => 'chamsocda-anh/cocoon/kem-duong-am/cocoon-kem-duong-am-chiet-xuat-hoa-hong-1.jpg',
                'description'    => 'Kết cấu thạch mọng nước chứa nước hoa hồng hữu cơ chưng cất và axit amin tự nhiên giúp cấp ẩm sâu suốt 24h.',
                'usage'          => 'Thoa một lượng vừa đủ lên da mặt sau bước serum.',
                'ingredients'    => 'Rosa Damascena Flower Water, Pentavitin, Amino Acids, Hyaluronic Acid',
            ],
            [
                'name'           => 'Kem Dưỡng Sáng Da Mờ Vết Thâm Căng Mọng Laneige Radian-C Cream 50ml',
                'slug'           => 'kem-duong-sang-da-mo-vet-tham-cang-mong-laneige-radian-c-cream-50ml',
                'category_id'    => $cat('kem-duong'),
                'brand_id'       => $brd('laneige'),
                'price'          => 850000,
                'original_price' => 977000,
                'stock'          => 20,
                'thumbnail'      => 'chamsocda-anh/laneige/kem-duong-am/kem-duong-am-sang-da-mo-tham/laneige-kem-duong-sang-da-mo-tham-01.webp',
                'description'    => 'Chứa 8.5% dẫn xuất Vitamin C EAE và hoạt chất Melasolv giúp làm mờ đốm thâm và dưỡng da sáng khỏe.',
                'usage'          => 'Dùng sáng và tối sau bước tinh chất; kết hợp kem chống nắng vào ban ngày.',
                'ingredients'    => '3-O-Ethyl Ascorbic Acid, Melasolv, Vitamin E, Madecassoside',
            ],

            // ─── Sữa Rửa Mặt ───
            [
                'name'           => 'Sữa Rửa Mặt Dịu Nhẹ Cho Da Nhạy Cảm Cetaphil Gentle Skin Cleanser',
                'slug'           => 'sua-rua-mat-diu-nhe-cho-da-nhay-cam-cetaphil-gentle-skin-cleanser',
                'category_id'    => $cat('sua-rua-mat'),
                'brand_id'       => $brd('cetaphil'),
                'price'          => 360000,
                'original_price' => 414000,
                'stock'          => 60,
                'thumbnail'      => 'cham-soc-toc-ca-nhan/cetaphil/sua-rua-mat/sua-rua-mat-diu-nhe-cetaphil-gentle-skin-cleanser-1.jpg',
                'description'    => 'Công thức làm sạch không xà phòng được bác sĩ da liễu khuyên dùng, giữ nguyên độ ẩm tự nhiên của da.',
                'usage'          => 'Massage nhẹ lên da ẩm và rửa sạch lại với nước.',
                'ingredients'    => 'Niacinamide, Panthenol, Glycerin',
            ],
            [
                'name'           => 'Sữa Rửa Mặt Tạo Bọt Làm Sạch Sâu CeraVe Foaming Facial Cleanser',
                'slug'           => 'sua-rua-mat-tao-bot-lam-sach-sau-cerave-foaming-facial-cleanser',
                'category_id'    => $cat('sua-rua-mat'),
                'brand_id'       => $brd('cerave'),
                'price'          => 370000,
                'original_price' => 425000,
                'stock'          => 55,
                'thumbnail'      => 'chamsocda-anh/cerave/sua-rua-mat/cerave-giay-chung-nhan.jpg',
                'description'    => 'Cuốn trôi dầu thừa và bụi bẩn sâu trong lỗ chân lông mà không làm khô căng hàng rào ẩm tự nhiên.',
                'usage'          => 'Tạo bọt với nước, massage 30–60 giây rồi rửa sạch.',
                'ingredients'    => 'Ceramides, Niacinamide, Hyaluronic Acid',
            ],
            [
                'name'           => 'Gel Rửa Mặt Bí Đao Giảm Dầu Mụn Cocoon Winter Melon Gel Cleanser',
                'slug'           => 'gel-rua-mat-bi-dao-giam-dau-mun-cocoon-winter-melon-gel-cleanser',
                'category_id'    => $cat('sua-rua-mat'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 195000,
                'original_price' => 224000,
                'stock'          => 48,
                'thumbnail'      => 'chamsocda-anh/cocoon/sua-rua-mat/sua-rua-mat-bi-dao/cocoon-sua-rua-mat-bi-dao-140ml-1.jpg',
                'description'    => 'Độ pH 5.5 lý tưởng kết hợp chiết xuất bí đao, rau má, tràm trà và BHA hỗ trợ giảm dầu mụn hiệu quả.',
                'usage'          => 'Sử dụng sáng và tối trên làn da đã làm ướt.',
                'ingredients'    => 'Chiết xuất bí đao, Rau má, Tinh dầu tràm trà, Salicylic Acid (BHA)',
            ],

            // ─── Kem Chống Nắng ───
            [
                'name'           => 'Sữa Chống Nắng Bí Đao Quang Phổ Rộng Cocoon Winter Melon Sun Fluid SPF 50+ PA++++ 50ml',
                'slug'           => 'sua-chong-nang-bi-dao-quang-pho-rong-cocoon-winter-melon-sun-fluid-spf-50-pa-50ml',
                'category_id'    => $cat('kem-chong-nang'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 395000,
                'original_price' => 454000,
                'stock'          => 35,
                'thumbnail'      => 'chamsocda-anh/cocoon/sua-chong-nang/sua-chong-nang-bi-dao/cocoon-kem-chong-nang-bi-dao-1.webp',
                'description'    => 'Màng lọc chống nắng thế hệ mới bảo vệ quang phổ rộng, lớp finish ráo mịn không bóng dầu cho da dầu mụn.',
                'usage'          => 'Thoa đủ lượng trước khi ra nắng 15 phút, thoa lại sau mỗi 2–3 giờ.',
                'ingredients'    => 'Tinosorb S, Tinosorb M, Uvinul A+, Chiết xuất bí đao, Niacinamide',
            ],
            [
                'name'           => 'Kem Chống Nắng Dưỡng Ẩm Hàng Ngày Innisfree Daily UV Defense Sunscreen SPF 50+ PA++++',
                'slug'           => 'kem-chong-nang-duong-am-hang-ngay-innisfree-daily-uv-defense-sunscreen-spf-50-pa',
                'category_id'    => $cat('kem-chong-nang'),
                'brand_id'       => $brd('innisfree'),
                'price'          => 360000,
                'original_price' => 414000,
                'stock'          => 40,
                'thumbnail'      => 'chamsocda-anh/innisfree/kem-chong-nang/innisfree-kem-chong-nang-01.jpg',
                'description'    => 'Công thức gốc nước mỏng nhẹ chiết xuất thực vật đảo Jeju, thấm nhanh không để lại vệt trắng.',
                'usage'          => 'Thoa đều lên mặt và cổ ở bước cuối chu trình dưỡng da buổi sáng.',
                'ingredients'    => 'Green Tea Extract, Centella Asiatica, Sunflower Seed Oil',
            ],
            [
                'name'           => 'Sữa Chống Nắng Khoáng Chất Vật Lý CeraVe Hydrating Mineral Sunscreen SPF 50',
                'slug'           => 'sua-chong-nang-khoang-chat-vat-ly-cerave-hydrating-mineral-sunscreen-spf-50',
                'category_id'    => $cat('kem-chong-nang'),
                'brand_id'       => $brd('cerave'),
                'price'          => 395000,
                'original_price' => 454000,
                'stock'          => 30,
                'thumbnail'      => 'chamsocda-anh/cerave/sua-chong-nang/cerave-sua-chong-nang-1.jpg',
                'description'    => 'Chống nắng 100% khoáng chất vật lý với Zinc Oxide & Titanium Dioxide kết hợp 3 Ceramides làm dịu da nhạy cảm.',
                'usage'          => 'Lắc đều trước khi dùng, thoa 15 phút trước khi tiếp xúc ánh nắng.',
                'ingredients'    => 'Zinc Oxide, Titanium Dioxide, Ceramide NP/AP/EOP, Niacinamide',
            ],

            // ─── Nước Tẩy Trang ───
            [
                'name'           => 'Nước Tẩy Trang Bí Đao Làm Sạch Dầu Mụn Cocoon Winter Melon Micellar Water',
                'slug'           => 'nuoc-tay-trang-bi-dao-lam-sach-dau-mun-cocoon-winter-melon-micellar-water',
                'category_id'    => $cat('tay-trang'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 275000,
                'original_price' => 316000,
                'stock'          => 55,
                'thumbnail'      => 'chamsocda-anh/cocoon/nuoc-tay-trang/nuoc-tay-trang-bi-dao/coccoon-nuoc-tay-trang-bi-dao-140ml-1.jpg',
                'description'    => 'Công nghệ Micellar kết hợp bí đao, rau má và tràm trà làm sạch sâu lớp trang điểm và kiểm soát bã nhờn.',
                'usage'          => 'Thấm đều ra bông tẩy trang và lau nhẹ khắp mặt, mắt, môi.',
                'ingredients'    => 'Chiết xuất bí đao, Rau má, Tinh dầu tràm trà, Betaine',
            ],
            [
                'name'           => 'Nước Tẩy Trang Cấp Ẩm & Dịu Nhẹ CeraVe Micellar Cleansing Water 295ml',
                'slug'           => 'nuoc-tay-trang-cap-am-diu-nhe-cerave-micellar-cleansing-water-295ml',
                'category_id'    => $cat('tay-trang'),
                'brand_id'       => $brd('cerave'),
                'price'          => 340000,
                'original_price' => 391000,
                'stock'          => 40,
                'thumbnail'      => 'chamsocda-anh/cerave/nuoc-tay-trang/cerave-nuoc-tay-trang-1.png',
                'description'    => 'Nước tẩy trang 3 trong 1 dịu nhẹ giúp làm sạch trang điểm và bụi bẩn mà vẫn bảo vệ màng ẩm tự nhiên.',
                'usage'          => 'Thấm ra bông tẩy trang, lau nhẹ nhàng cho đến khi da sạch hoàn toàn.',
                'ingredients'    => 'Ceramides, Niacinamide, Glycerin',
            ],

            // ─── Tinh Chất & Serum ───
            [
                'name'           => 'Tinh Chất Dưỡng Ẩm Trà Xanh Cải Tiến Innisfree Green Tea Seed Hyaluronic Serum 80ml',
                'slug'           => 'tinh-chat-duong-am-tra-xanh-cai-tien-innisfree-green-tea-seed-hyaluronic-serum-80ml',
                'category_id'    => $cat('tinh-chat'),
                'brand_id'       => $brd('innisfree'),
                'price'          => 650000,
                'original_price' => 748000,
                'stock'          => 25,
                'thumbnail'      => 'chamsocda-anh/innisfree/serum/innisfree-serum-duong-am-da-tra-xanh-1.webp',
                'description'    => 'Kết hợp Beauty Green Tea đảo Jeju và 5 loại Hyaluronic Acid phân tử nano cấp ẩm sâu tức thì.',
                'usage'          => 'Nhỏ 2–3 giọt thoa đều lên mặt sau bước toner.',
                'ingredients'    => 'Beauty Green Tea, 5x Hyaluronic Acid, Niacinamide, Panthenol',
            ],
            [
                'name'           => 'Nước Bí Đao Cân Bằng Da Giảm Dầu Mụn Cocoon Winter Melon Toner',
                'slug'           => 'nuoc-bi-dao-can-bang-da-giam-dau-mun-cocoon-winter-melon-toner',
                'category_id'    => $cat('tinh-chat'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 195000,
                'original_price' => 224000,
                'stock'          => 50,
                'thumbnail'      => 'chamsocda-anh/cocoon/toner/toner-bi-dao/cocoon-toner-bi-dao-140ml-1.jpg',
                'description'    => 'Toner bí đao chứa 7% Niacinamide, rau má và tràm trà giúp cân bằng pH và se khít lỗ chân lông.',
                'usage'          => 'Dùng bông tẩy trang hoặc vỗ nhẹ trực tiếp lên da sau khi rửa mặt.',
                'ingredients'    => 'Chiết xuất bí đao, 7% Niacinamide, HA, Chiết xuất cam thảo',
            ],

            // ─── Son Môi ───
            [
                'name'           => 'Son Dưỡng Ẩm Môi Chiết Xuất Mật Ong Hoa Cải Innisfree Canola Honey Lip Balm 3.5g',
                'slug'           => 'son-duong-am-moi-chiet-xuat-mat-ong-hoa-cai-innisfree-canola-honey-lip-balm-35g',
                'category_id'    => $cat('son-moi'),
                'brand_id'       => $brd('innisfree'),
                'price'          => 150000,
                'original_price' => 173000,
                'stock'          => 45,
                'thumbnail'      => 'chamsocda-anh/innisfree/son-duong/innisfree-son-duong-1.jpg',
                'description'    => 'Chiết xuất mật ong hoa cải nguyên chất đảo Jeju giúp dưỡng môi mềm mịn, giảm khô nứt tự nhiên.',
                'usage'          => 'Thoa trực tiếp lên môi bất cứ khi nào thấy khô hoặc trước khi đánh son màu.',
                'ingredients'    => 'Canola Honey Extract, Canola Seed Oil, Mango Seed Butter',
            ],

            // ─── Mặt Nạ & Tẩy Da Chết & Phấn Phủ ───
            [
                'name'           => 'Mặt Nạ Đất Sét Tro Núi Lửa Hút Dầu Se Lỗ Chân Lông Innisfree Super Volcanic Pore Clay Mask 2X 100ml',
                'slug'           => 'mat-na-dat-set-tro-nui-lua-hut-dau-se-lo-chan-long-innisfree-super-volcanic-pore-clay-mask-2x-100ml',
                'category_id'    => $cat('mat-na'),
                'brand_id'       => $brd('innisfree'),
                'price'          => 360000,
                'original_price' => 414000,
                'stock'          => 32,
                'thumbnail'      => 'chamsocda-anh/innisfree/mat-na/mat-na-dat-set-tu-da-tro-nui-lua-cham-soc-lo-chan-long/innisfree-mat-na-cham-soc-lo-chan-long-1.jpg',
                'description'    => 'Mặt nạ tro núi lửa Jeju 2X kết hợp AHA giúp hút sạch bã nhờn, thu nhỏ lỗ chân lông và làm mịn bề mặt da.',
                'usage'          => 'Thoa đều lên da khô 1–2 lần/tuần, để 10 phút rồi rửa sạch với nước ấm.',
                'ingredients'    => 'Jeju Volcanic Clusters, Walnut Shell Powder, Lactic Acid (AHA)',
            ],
            [
                'name'           => 'Cà Phê Đắk Lắk Làm Sạch Da Chết Cơ Thể Cocoon Dak Lak Coffee Body Polish 200ml',
                'slug'           => 'ca-phe-dak-lak-lam-sach-da-chet-co-the-cocoon-dak-lak-coffee-body-polish-200ml',
                'category_id'    => $cat('tay-da-chet'),
                'brand_id'       => $brd('cocoon'),
                'price'          => 135000,
                'original_price' => 155000,
                'stock'          => 60,
                'thumbnail'      => 'chamsocda-anh/cocoon/tay-da-chet/tay-da-chet-toan-than/cocoon-tay-da-chet-toan-than-1.jpg',
                'description'    => 'Hạt cà phê Đắk Lắk nguyên chất hòa quyện bơ ca cao Tiền Giang giúp loại bỏ tế bào chết cho da cơ thể mịn màng.',
                'usage'          => 'Massage nhẹ nhàng lên da ẩm 2–3 lần/tuần rồi tắm sạch lại với nước.',
                'ingredients'    => 'Hạt cà phê Robusta Đắk Lắk, Bơ ca cao Tiền Giang',
            ],
            [
                'name'           => 'Phấn Phủ Bột Khoáng Kiềm Dầu Quốc Dân Innisfree No-Sebum Mineral Powder 5g',
                'slug'           => 'phan-phu-bot-khoang-kiem-dau-quoc-dan-innisfree-no-sebum-mineral-powder-5g',
                'category_id'    => $cat('phan-phu'),
                'brand_id'       => $brd('innisfree'),
                'price'          => 135000,
                'original_price' => 155000,
                'stock'          => 4,
                'thumbnail'      => 'chamsocda-anh/innisfree/phan-phu/innisfree-phan-phu-kiem-dau-1.webp',
                'description'    => 'Khoáng chất tự nhiên đảo Jeju kết hợp bạc hà hút sạch bã nhờn tức thì, giữ lớp trang điểm ráo mịn suốt 8 giờ.',
                'usage'          => 'Dùng bông phấn dặm nhẹ lên vùng chữ T hoặc toàn mặt sau bước kem nền.',
                'ingredients'    => 'Jeju Natural Minerals, Natural Mint Extract',
            ],

            // ─── Chăm Sóc Cơ Thể & Chăm Sóc Tóc ───
            [
                'name'           => 'Serum Dưỡng Thể Sáng Da Vaseline Gluta-Hya Flawless Bright / Dewy Radiance',
                'slug'           => 'serum-duong-the-chong-lao-hoa-sang-da-vaseline-gluta-hya-flawless-bright-dewy-radiance',
                'category_id'    => $cat('cham-soc-co-the'),
                'brand_id'       => $brd('vaseline'),
                'price'          => 195000,
                'original_price' => 224000,
                'stock'          => 42,
                'thumbnail'      => 'cham-soc-toc-ca-nhan/vaseline/serum-duong-am/serum-duong-the-vaseline-gluta-hya.jpg',
                'description'    => 'Công nghệ GlutaGlow sáng da gấp 10 lần Vitamin C kết hợp Hyaluronic Acid giúp da toàn thân căng bóng rạng ngời.',
                'usage'          => 'Thoa đều toàn thân sáng và tối sau khi tắm.',
                'ingredients'    => 'GlutaGlow, Hyaluronic Acid, 10x Niacinamide, Vaseline Jelly',
            ],
            [
                'name'           => 'Dầu Gội TRESemmé Keratin Smooth Tinh Dầu Argan Vào Nếp Suôn Mượt',
                'slug'           => 'dau-goi-tresemme-keratin-smooth-tinh-dau-argan-vao-nep-suon-muot',
                'category_id'    => $cat('cham-soc-toc'),
                'brand_id'       => $brd('tresemme'),
                'price'          => 215000,
                'original_price' => 247000,
                'stock'          => 3,
                'thumbnail'      => 'cham-soc-toc-ca-nhan/tresemme/dau-goi/dau-goi-tresemme-vao-nep-suon-muot.jpg',
                'description'    => 'Bổ sung tinh dầu Argan từ Maroc và Keratin giúp mái tóc suôn mượt, giảm xơ rối chuẩn salon.',
                'usage'          => 'Làm ướt tóc, thoa đều dầu gội, massage nhẹ da đầu và xả sạch với nước.',
                'ingredients'    => 'Hydrolyzed Keratin, Argan Oil',
            ],
        ];

        $now = now();

        foreach ($products as $p) {
            DB::table('products')->insertOrIgnore(array_merge($p, [
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
