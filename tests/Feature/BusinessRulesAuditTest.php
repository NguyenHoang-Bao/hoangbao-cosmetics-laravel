<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessRulesAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $customer;
    private Category $category;
    private Brand $brand;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'admin_ba', 'email' => 'admin_ba@test.vn',
            'phone' => '0900000001', 'password' => '123456', 'role' => User::ROLE_ADMIN, 'status' => 'active',
        ]);
        $this->staff = User::create([
            'name' => 'Staff', 'username' => 'staff_ba', 'email' => 'staff_ba@test.vn',
            'phone' => '0900000002', 'password' => '123456', 'role' => User::ROLE_STAFF, 'status' => 'active',
        ]);
        $this->customer = User::create([
            'name' => 'Khách BA', 'username' => 'customer_ba', 'email' => 'customer_ba@test.vn',
            'phone' => '0900000003', 'password' => '123456', 'role' => User::ROLE_CUSTOMER, 'status' => 'active',
        ]);

        $this->category = Category::create(['name' => 'Chống nắng', 'slug' => 'chong-nang', 'status' => 'active']);
        $this->brand    = Brand::create(['name' => 'Anessa', 'slug' => 'anessa']);
        $this->product  = Product::create([
            'category_id'    => $this->category->id,
            'brand_id'       => $this->brand->id,
            'name'           => 'Kem chống nắng Anessa',
            'slug'           => 'kem-chong-nang-anessa',
            'price'          => 350000,
            'original_price' => 400000,
            'stock'          => 5,
            'status'         => 'active',
        ]);
    }

    public function test_blocked_customer_and_staff_or_admin_cannot_access_cart_or_checkout(): void
    {
        // Customer bị khóa không thể vào cart hay checkout, tự động bị đăng xuất
        $this->customer->update(['status' => 'blocked']);

        $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách bị khóa',
                'customer_phone'   => '0912345678',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertDatabaseCount('orders', 0);

        // Admin / Staff không được phép mua hàng ở /cart hoặc /checkout
        $this->actingAs($this->admin)
            ->get(route('cart.index'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->staff)
            ->post(route('cart.add', $this->product), ['quantity' => 1])
            ->assertRedirect(route('staff.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_cart_add_and_update_respect_available_stock_after_pending_reservations(): void
    {
        // Có 1 đơn pending đang giữ 3/5 sản phẩm -> khả dụng còn 2
        $pending = Order::create([
            'order_code'       => 'HBC-2612130001',
            'user_id'          => $this->customer->id,
            'customer_name'    => 'Khách A',
            'customer_phone'   => '0911111111',
            'customer_address' => 'TP.HCM',
            'total_amount'     => 1050000,
            'payment_method'   => 'COD',
            'payment_status'   => Order::PAYMENT_UNPAID,
            'status'           => 'pending',
        ]);
        OrderDetail::create([
            'order_id'     => $pending->id,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'price'        => 350000,
            'quantity'     => 3,
        ]);

        // Bấm thêm vào giỏ 2 lần (mỗi lần 2) -> tổng trong giỏ vẫn bị chặn tối đa 2 (availableStock)
        $this->post(route('cart.add', $this->product), ['quantity' => 2])->assertRedirect();
        $this->post(route('cart.add', $this->product), ['quantity' => 2])->assertRedirect();
        $this->assertSame(2, session('cart')[$this->product->id]);

        // Cập nhật số lượng lên 5 -> bị chặn lại về 2
        $this->patch(route('cart.update', $this->product), ['quantity' => 5])->assertRedirect(route('cart.index'));
        $this->assertSame(2, session('cart')[$this->product->id]);
    }

    public function test_checkout_snapshots_product_name_and_marks_cod_paid_when_completed(): void
    {
        $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách BA',
                'customer_phone'   => '0900000003',
                'customer_address' => 'Quận 1, TP.HCM',
                'payment_method'   => 'COD',
            ])
            ->assertRedirect();

        $order  = Order::firstOrFail();
        $detail = $order->details()->firstOrFail();

        $this->assertSame(Order::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame('Kem chống nắng Anessa', $detail->product_name);

        // Đổi tên sản phẩm sau khi đặt -> hóa đơn cũ vẫn giữ nguyên tên snapshot
        $this->product->update(['name' => 'Tên mới đã đổi']);
        $this->assertSame('Kem chống nắng Anessa', $detail->fresh()->display_name);

        // Admin xử lý hết vòng đời COD -> tự động ghi nhận đã thanh toán khi completed
        $this->actingAs($this->admin);
        foreach (['processing', 'shipping', 'completed'] as $status) {
            $this->patch(route('admin.orders.updateStatus', $order), ['status' => $status])
                ->assertSessionHasNoErrors();
        }

        $order->refresh();
        $this->assertSame('completed', $order->status);
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_promotion_with_orders_cannot_be_deleted_and_limits_cannot_be_below_used_count(): void
    {
        $promo = Promotion::create([
            'name'           => 'Sale BA',
            'slug'           => 'sale-ba',
            'discount_type'  => 'percent',
            'discount_value' => 10,
            'scope'          => 'all',
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
            'max_uses'       => 5,
            'used_count'     => 3,
        ]);

        $order = Order::create([
            'order_code'       => 'HBC-2612130002',
            'user_id'          => $this->customer->id,
            'customer_name'    => 'Khách A',
            'customer_phone'   => '0911111111',
            'customer_address' => 'TP.HCM',
            'total_amount'     => 315000,
            'payment_method'   => 'COD',
            'payment_status'   => Order::PAYMENT_UNPAID,
            'status'           => 'pending',
        ]);
        OrderDetail::create([
            'order_id'     => $order->id,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'promotion_id' => $promo->id,
            'price'        => 315000,
            'quantity'     => 1,
        ]);

        $voucher = Voucher::create([
            'code'             => 'BA50K',
            'name'             => 'Giảm 50K',
            'discount_type'    => 'fixed',
            'discount_value'   => 50000,
            'min_order_amount' => 100000,
            'usage_limit'      => 10,
            'used_count'       => 4,
            'start_at'         => now()->subHour(),
            'end_at'           => now()->addDay(),
            'is_active'        => true,
        ]);

        $this->actingAs($this->admin);

        // Không xóa được Promotion đã có đơn hàng tham chiếu
        $this->delete(route('admin.promotions.destroy', $promo))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('promotions', ['id' => $promo->id]);

        // Không đặt max_uses < used_count (2 < 3)
        $this->put(route('admin.promotions.update', $promo), [
            'name'           => 'Sale BA',
            'discount_type'  => 'percent',
            'discount_value' => 10,
            'scope'          => 'all',
            'start_at'       => now()->subHour()->format('Y-m-d H:i:s'),
            'end_at'         => now()->addDay()->format('Y-m-d H:i:s'),
            'max_uses'       => 2,
        ])->assertSessionHasErrors('max_uses');

        // Không đặt usage_limit < used_count (3 < 4)
        $this->put(route('admin.vouchers.update', $voucher), [
            'code'             => 'BA50K',
            'name'             => 'Giảm 50K',
            'discount_type'    => 'fixed',
            'discount_value'   => 50000,
            'min_order_amount' => 100000,
            'usage_limit'      => 3,
            'start_at'         => now()->subHour()->format('Y-m-d H:i:s'),
            'end_at'           => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('usage_limit');
    }

    public function test_admin_cannot_reduce_product_stock_below_reserved_or_create_duplicate_phone(): void
    {
        // Đơn pending giữ 3 sản phẩm
        $order = Order::create([
            'order_code'       => 'HBC-2612130003',
            'user_id'          => $this->customer->id,
            'customer_name'    => 'Khách A',
            'customer_phone'   => '0911111111',
            'customer_address' => 'TP.HCM',
            'total_amount'     => 1050000,
            'payment_method'   => 'COD',
            'payment_status'   => Order::PAYMENT_UNPAID,
            'status'           => 'pending',
        ]);
        OrderDetail::create([
            'order_id'     => $order->id,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'price'        => 350000,
            'quantity'     => 3,
        ]);

        $this->actingAs($this->admin);

        // Giảm stock xuống 2 (< 3 đang giữ chỗ) -> bị chặn
        $this->put(route('admin.products.update', $this->product), [
            'name'        => $this->product->name,
            'category_id' => $this->category->id,
            'brand_id'    => $this->brand->id,
            'price'       => 350000,
            'stock'       => 2,
            'status'      => 'active',
        ])->assertSessionHasErrors('stock');

        // Tạo user trùng SĐT với $this->customer -> bị chặn
        $this->post(route('admin.users.store'), [
            'name'                  => 'Trùng SĐT',
            'username'              => 'trung_sdt',
            'email'                 => 'trung_sdt@test.vn',
            'phone'                 => '0900000003',
            'role'                  => 'staff',
            'password'              => '123456',
            'password_confirmation' => '123456',
        ])->assertSessionHasErrors('phone');
    }
}
