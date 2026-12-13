<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\PromotionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $catSkincare;
    private Category $catMakeup;
    private Brand $brandCocoon;
    private Product $productA;
    private Product $productB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin',
            'username' => 'admin_promo',
            'email'    => 'admin_promo@test.vn',
            'password' => '123456',
            'role'     => User::ROLE_ADMIN,
            'status'   => 'active',
        ]);

        $this->catSkincare = Category::create(['name' => 'Kem Dưỡng', 'slug' => 'kem-duong', 'status' => 'active']);
        $this->catMakeup   = Category::create(['name' => 'Son Môi', 'slug' => 'son-moi', 'status' => 'active']);
        $this->brandCocoon = Brand::create(['name' => 'Cocoon', 'slug' => 'cocoon']);

        $this->productA = Product::create([
            'category_id'    => $this->catSkincare->id,
            'brand_id'       => $this->brandCocoon->id,
            'name'           => 'Kem dưỡng Cocoon',
            'slug'           => 'kem-duong-cocoon',
            'price'          => 200000,
            'original_price' => 200000,
            'stock'          => 15,
            'status'         => 'active',
        ]);

        $this->productB = Product::create([
            'category_id'    => $this->catMakeup->id,
            'brand_id'       => $this->brandCocoon->id,
            'name'           => 'Son dưỡng môi',
            'slug'           => 'son-duong-moi',
            'price'          => 100000,
            'original_price' => 100000,
            'stock'          => 10,
            'status'         => 'active',
        ]);
    }

    public function test_admin_can_crud_and_toggle_promotions(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.promotions.index'))->assertOk();
        $this->get(route('admin.promotions.create'))->assertOk();

        // Tạo đợt sale chọn sản phẩm cụ thể
        $this->post(route('admin.promotions.store'), [
            'name'           => 'Flash Sale 20%',
            'description'    => 'Giảm sâu cuối tuần',
            'discount_type'  => 'percent',
            'discount_value' => 20,
            'scope'          => 'products',
            'product_ids'    => [$this->productA->id],
            'start_at'       => now()->subHour()->format('Y-m-d H:i:s'),
            'end_at'         => now()->addDay()->format('Y-m-d H:i:s'),
            'is_active'      => 1,
        ])->assertRedirect(route('admin.promotions.index'))
            ->assertSessionHasNoErrors();

        $promo = Promotion::firstOrFail();
        $this->assertSame('running', $promo->status_key);
        $this->assertDatabaseHas('promotion_product', [
            'promotion_id' => $promo->id,
            'product_id'   => $this->productA->id,
        ]);

        // Mở form sửa & cập nhật sang scope category
        $this->get(route('admin.promotions.edit', $promo))->assertOk();
        $this->put(route('admin.promotions.update', $promo), [
            'name'           => 'Flash Sale Kem Dưỡng',
            'discount_type'  => 'fixed',
            'discount_value' => 50000,
            'scope'          => 'category',
            'category_id'    => $this->catSkincare->id,
            'start_at'       => now()->subHour()->format('Y-m-d H:i:s'),
            'end_at'         => now()->addDays(2)->format('Y-m-d H:i:s'),
            'is_active'      => 1,
        ])->assertRedirect(route('admin.promotions.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame(0, $promo->fresh()->products()->count());
        $this->assertSame($this->catSkincare->id, $promo->fresh()->category_id);

        // Bật / tắt nhanh
        $this->patch(route('admin.promotions.toggle', $promo))->assertRedirect();
        $this->assertFalse($promo->fresh()->is_active);
        $this->assertSame('inactive', $promo->fresh()->status_key);

        // Xóa đợt sale
        $this->delete(route('admin.promotions.destroy', $promo))
            ->assertRedirect(route('admin.promotions.index'));
        $this->assertDatabaseCount('promotions', 0);
    }

    public function test_promotion_validation_rejects_invalid_dates_discount_and_scope(): void
    {
        $this->actingAs($this->admin);

        // end_at trước start_at, giảm > 90%, thiếu category_id khi scope=category
        $this->post(route('admin.promotions.store'), [
            'name'           => 'Sale lỗi',
            'discount_type'  => 'percent',
            'discount_value' => 95,
            'scope'          => 'category',
            'start_at'       => now()->addDays(2)->format('Y-m-d H:i:s'),
            'end_at'         => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors(['discount_value', 'category_id', 'end_at']);

        // Thiếu product_ids khi scope=products
        $this->post(route('admin.promotions.store'), [
            'name'           => 'Sale thiếu SP',
            'discount_type'  => 'fixed',
            'discount_value' => 20000,
            'scope'          => 'products',
            'start_at'       => now()->format('Y-m-d H:i:s'),
            'end_at'         => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors(['product_ids']);

        $this->assertDatabaseCount('promotions', 0);
    }

    public function test_best_promotion_is_selected_and_inactive_or_expired_are_ignored(): void
    {
        // Đợt 1: Giảm 20% theo danh mục Kem Dưỡng -> 200k còn 160k
        Promotion::create([
            'name'           => 'Sale 20% Danh Mục',
            'slug'           => 'sale-20-danh-muc',
            'discount_type'  => 'percent',
            'discount_value' => 20,
            'scope'          => 'category',
            'category_id'    => $this->catSkincare->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
        ]);

        // Đợt 2: Giảm 80k theo thương hiệu Cocoon -> 200k còn 120k (tốt hơn!)
        $better = Promotion::create([
            'name'           => 'Sale 80k Cocoon',
            'slug'           => 'sale-80k-cocoon',
            'discount_type'  => 'fixed',
            'discount_value' => 80000,
            'scope'          => 'brand',
            'brand_id'       => $this->brandCocoon->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
        ]);

        // Đợt 3: Đã hết hạn (giảm 90% nhưng quá end_at -> phải bị bỏ qua)
        Promotion::create([
            'name'           => 'Sale Hết Hạn',
            'slug'           => 'sale-het-han',
            'discount_type'  => 'percent',
            'discount_value' => 90,
            'scope'          => 'all',
            'start_at'       => now()->subDays(5),
            'end_at'         => now()->subMinute(),
            'is_active'      => true,
        ]);

        app(PromotionService::class)->clearCache();

        $this->assertSame($better->id, $this->productA->active_promotion?->id);
        $this->assertSame(120000, $this->productA->final_price);
        $this->assertSame(200000, $this->productA->display_original_price);
        $this->assertSame(40, $this->productA->discount_percent);

        // Tắt đợt 2 -> tự rơi về đợt 1 (160k)
        $better->update(['is_active' => false]);
        app(PromotionService::class)->clearCache();

        $this->assertSame(160000, $this->productA->final_price);
        $this->assertSame(20, $this->productA->discount_percent);
    }

    public function test_cart_and_checkout_charge_active_promotional_price(): void
    {
        Promotion::create([
            'name'           => 'Flash Sale 25%',
            'slug'           => 'flash-sale-25',
            'discount_type'  => 'percent',
            'discount_value' => 25,
            'scope'          => 'category',
            'category_id'    => $this->catSkincare->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
        ]);

        // Thêm 2 sản phẩm A (200k - 25% = 150k × 2 = 300k)
        $this->post(route('cart.add', $this->productA), ['quantity' => 2])->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('150.000₫')
            ->assertSee('300.000₫')
            ->assertSee('Flash Sale 25%');

        // Đặt hàng -> lưu đúng giá sau khuyến mãi (150k / sp, tổng 300k)
        $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách Mua Sale',
            'customer_phone'   => '0912345678',
            'customer_address' => 'TP.HCM',
            'payment_method'   => 'COD',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(300000, $order->total_amount);
        $this->assertDatabaseHas('order_details', [
            'order_id'   => $order->id,
            'product_id' => $this->productA->id,
            'price'      => 150000,
            'quantity'   => 2,
        ]);
    }

    public function test_storefront_shows_real_countdown_and_filters_by_promotion_and_hides_out_of_stock(): void
    {
        $outOfStock = Product::create([
            'category_id'    => $this->catSkincare->id,
            'brand_id'       => $this->brandCocoon->id,
            'name'           => 'Kem Hết Hàng',
            'slug'           => 'kem-het-hang',
            'price'          => 300000,
            'original_price' => 500000,
            'stock'          => 0,
            'status'         => 'active',
        ]);

        $promo = Promotion::create([
            'name'           => 'Siêu Sale Dưỡng Ẩm',
            'slug'           => 'sieu-sale-duong-am',
            'discount_type'  => 'percent',
            'discount_value' => 30,
            'scope'          => 'category',
            'category_id'    => $this->catSkincare->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDays(2),
            'is_active'      => true,
        ]);

        // Trang chủ hiển thị đúng tên đợt sale, data-countdown-end thật, không hiển thị sản phẩm hết hàng trong Flash Sale
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Siêu Sale Dưỡng Ẩm')
            ->assertSee('data-countdown-end="' . $promo->end_at->toIso8601String() . '"', false)
            ->assertSee('Giảm đến 30%')
            ->assertSee('140.000₫'); // 200k - 30%

        // Trang danh sách lọc theo ?promotion=slug chỉ trả về sản phẩm thuộc đợt sale đó
        $this->get(route('products.index', ['promotion' => $promo->slug]))
            ->assertOk()
            ->assertSee($this->productA->name)
            ->assertDontSee($this->productB->name);

        // Kiểm tra trực tiếp Flash Sale service không bao giờ trả sản phẩm hết hàng
        $flashIds = app(PromotionService::class)->flashSaleProducts(10)->pluck('id')->all();
        $this->assertContains($this->productA->id, $flashIds);
        $this->assertNotContains($outOfStock->id, $flashIds);
    }
}
