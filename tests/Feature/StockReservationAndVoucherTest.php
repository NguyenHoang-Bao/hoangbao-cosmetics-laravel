<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use App\Services\PromotionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockReservationAndVoucherTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer1;
    private User $customer2;
    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'admin_v', 'email' => 'admin_v@test.vn',
            'password' => '123456', 'role' => User::ROLE_ADMIN, 'status' => 'active',
        ]);
        $this->customer1 = User::create([
            'name' => 'Khách 1', 'username' => 'khach1', 'email' => 'khach1@test.vn',
            'password' => '123456', 'role' => User::ROLE_CUSTOMER, 'status' => 'active',
        ]);
        $this->customer2 = User::create([
            'name' => 'Khách 2', 'username' => 'khach2', 'email' => 'khach2@test.vn',
            'password' => '123456', 'role' => User::ROLE_CUSTOMER, 'status' => 'active',
        ]);

        $this->category = Category::create(['name' => 'Serum', 'slug' => 'serum', 'status' => 'active']);
        $this->product  = Product::create([
            'category_id'    => $this->category->id,
            'name'           => 'Serum B5 Cao Cấp',
            'slug'           => 'serum-b5-cao-cap',
            'price'          => 300000,
            'original_price' => 300000,
            'stock'          => 1,
            'status'         => 'active',
        ]);
    }

    public function test_second_customer_cannot_checkout_last_item_already_reserved_by_pending_order(): void
    {
        // Khách 1 đặt 1 sản phẩm cuối cùng -> thành công, giữ chỗ tồn kho
        $this->actingAs($this->customer1);
        $this->post(route('cart.add', $this->product), ['quantity' => 1])->assertRedirect();
        $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách 1',
            'customer_phone'   => '0911111111',
            'customer_address' => 'TP.HCM',
            'payment_method'   => 'COD',
        ])->assertRedirect();

        $order1 = Order::firstOrFail();
        $this->assertSame('pending', $order1->status);
        $this->assertSame(1, $this->product->fresh()->stock);          // chưa trừ stock thật cho đến khi duyệt
        $this->assertSame(0, $this->product->fresh()->availableStock()); // tồn khả dụng = 0

        // Khách 2 cố tình có sẵn hàng trong giỏ rồi bấm đặt -> bị chặn ngay ở checkout
        $this->actingAs($this->customer2)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách 2',
                'customer_phone'   => '0922222222',
                'customer_address' => 'Hà Nội',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 1);

        // Khách 1 hủy đơn -> tồn khả dụng trả về 1 -> Khách 2 đặt được bình thường
        $this->actingAs($this->customer1)
            ->patch(route('orders.cancel', $order1))
            ->assertSessionHas('success');

        $this->assertSame(1, $this->product->fresh()->availableStock());

        $this->actingAs($this->customer2)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách 2',
                'customer_phone'   => '0922222222',
                'customer_address' => 'Hà Nội',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('orders', 2);
    }

    public function test_promotion_quota_limits_purchases_and_refunds_when_order_is_cancelled(): void
    {
        $this->product->update(['stock' => 10]);

        $promo = Promotion::create([
            'name'           => 'Flash Sale Giới Hạn 2 Suất',
            'slug'           => 'flash-sale-2-suat',
            'discount_type'  => 'percent',
            'discount_value' => 20, // 300k -> 240k
            'scope'          => 'category',
            'category_id'    => $this->category->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
            'max_uses'       => 2,
        ]);

        // Mua 3 sản phẩm vượt quota 2 suất -> bị chặn
        $this->actingAs($this->customer1)
            ->withSession(['cart' => [$this->product->id => 3]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách 1',
                'customer_phone'   => '0911111111',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('error');

        $this->assertSame(0, $promo->fresh()->used_count);

        // Mua đúng 2 sản phẩm -> thành công, dùng hết 2/2 suất -> đợt sale chuyển sold_out
        $this->actingAs($this->customer1)
            ->withSession(['cart' => [$this->product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách 1',
                'customer_phone'   => '0911111111',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(480000, $order->total_amount); // 240k × 2
        $this->assertSame(2, $promo->fresh()->used_count);
        $this->assertSame('sold_out', $promo->fresh()->status_key);

        // Hết suất -> giá hiển thị tự quay về 300k
        app(PromotionService::class)->clearCache();
        $this->assertSame(300000, $this->product->fresh()->final_price);

        // Admin hủy đơn -> hoàn lại 2 suất sale -> đợt sale chạy lại bình thường
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'cancelled', 'cancel_reason' => 'Khách đổi ý'])
            ->assertSessionHas('success');

        $this->assertSame(0, $promo->fresh()->used_count);
        $this->assertSame('running', $promo->fresh()->status_key);
    }

    public function test_admin_can_manage_vouchers_and_checkout_applies_limits_and_refunds_on_cancel(): void
    {
        $this->product->update(['stock' => 10]);

        // Admin tạo mã giảm giá SHOP20 (-20%, tối đa 50k, đơn tối thiểu 250k, giới hạn 1 lượt)
        $this->actingAs($this->admin);
        $this->get(route('admin.vouchers.index'))->assertOk();
        $this->get(route('admin.vouchers.create'))->assertOk();

        $this->post(route('admin.vouchers.store'), [
            'code'             => 'shop20', // tự chuẩn hóa thành SHOP20
            'name'             => 'Giảm 20% tối đa 50K',
            'discount_type'    => 'percent',
            'discount_value'   => 20,
            'max_discount'     => 50000,
            'min_order_amount' => 250000,
            'usage_limit'      => 1,
            'start_at'         => now()->subHour()->format('Y-m-d H:i:s'),
            'end_at'           => now()->addDays(5)->format('Y-m-d H:i:s'),
            'is_active'        => 1,
        ])->assertRedirect(route('admin.vouchers.index'))
            ->assertSessionHasNoErrors();

        $voucher = Voucher::where('code', 'SHOP20')->firstOrFail();

        // Khách 1 áp dụng voucher trên giỏ 300k -> 20% = 60k nhưng cap tối đa 50k -> còn 250k
        $this->actingAs($this->customer1)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.voucher.apply'), ['voucher_code' => 'shop20'])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('success');

        $this->actingAs($this->customer1)
            ->withSession(['cart' => [$this->product->id => 1], 'checkout_voucher' => 'SHOP20'])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách 1',
                'customer_phone'   => '0911111111',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('SHOP20', $order->voucher_code);
        $this->assertSame(50000, $order->discount_amount);
        $this->assertSame(250000, $order->total_amount);
        $this->assertSame(1, $voucher->fresh()->used_count);
        $this->assertSame('exhausted', $voucher->fresh()->status_key);

        // Khách 2 dùng lại mã SHOP20 đã hết 1/1 lượt -> bị từ chối
        $this->actingAs($this->customer2)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.voucher.apply'), ['voucher_code' => 'SHOP20'])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('error');

        // Không cho Admin xóa voucher đã có đơn hàng sử dụng
        $this->actingAs($this->admin)
            ->delete(route('admin.vouchers.destroy', $voucher))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('vouchers', ['id' => $voucher->id]);

        // Khách 1 hủy đơn -> hoàn lại lượt dùng voucher (used_count về 0)
        $this->actingAs($this->customer1)
            ->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');

        $this->assertSame(0, $voucher->fresh()->used_count);
        $this->assertSame('running', $voucher->fresh()->status_key);
    }
}
