<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Supplier;
use App\Models\User;
use App\Services\OrderService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class TechnicalFixesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin',
            'username' => 'admin_test',
            'email'    => 'admin_test@test.vn',
            'password' => '123456',
            'role'     => User::ROLE_ADMIN,
            'status'   => 'active',
        ]);
    }

    public function test_category_with_colliding_slug_generates_unique_slug_instead_of_500(): void
    {
        $this->actingAs($this->admin);
        Category::create(['name' => 'Son môi', 'slug' => 'son-moi', 'status' => 'active']);

        // Tạo mới tên khác nhưng slug gốc giống ("son-moi") -> tự sinh "son-moi-2"
        $this->post(route('admin.categories.store'), [
            'name'   => 'Son-môi',
            'status' => 'active',
        ])->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Son-môi', 'slug' => 'son-moi-2']);

        // Cập nhật danh mục khác sang tên có slug trùng -> tự sinh "son-moi-3"
        $other = Category::create(['name' => 'Mặt nạ', 'slug' => 'mat-na', 'status' => 'active']);
        $this->put(route('admin.categories.update', $other), [
            'name'   => 'Son  môi',
            'status' => 'active',
        ])->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['id' => $other->id, 'slug' => 'son-moi-3']);
    }

    public function test_brand_with_colliding_slug_generates_unique_slug_instead_of_500(): void
    {
        $this->actingAs($this->admin);
        Brand::create(['name' => 'La Roche', 'slug' => 'la-roche']);

        // Tạo mới tên khác nhưng slug gốc giống ("la-roche") -> tự sinh "la-roche-2"
        $this->post(route('admin.brands.store'), [
            'name' => 'La-Roche',
        ])->assertRedirect(route('admin.brands.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('brands', ['name' => 'La-Roche', 'slug' => 'la-roche-2']);

        // Cập nhật thương hiệu khác sang tên có slug trùng -> tự sinh "la-roche-3"
        $other = Brand::create(['name' => 'Cocoon', 'slug' => 'cocoon']);
        $this->put(route('admin.brands.update', $other), [
            'name' => 'La  Roche',
        ])->assertRedirect(route('admin.brands.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('brands', ['id' => $other->id, 'slug' => 'la-roche-3']);
    }

    public function test_customer_cancel_service_rejects_stale_order_when_status_changed_concurrently(): void
    {
        $customer = User::create([
            'name'     => 'Khách A',
            'username' => 'khach_a',
            'email'    => 'khach_a@test.vn',
            'password' => '123456',
            'role'     => User::ROLE_CUSTOMER,
            'status'   => 'active',
        ]);

        $order = Order::create([
            'order_code'       => 'HBC-RACE01',
            'user_id'          => $customer->id,
            'customer_name'    => $customer->name,
            'customer_phone'   => '0912345678',
            'customer_address' => 'TP.HCM',
            'total_amount'     => 200000,
            'payment_method'   => 'COD',
            'status'           => 'pending',
        ]);

        // Giả lập nhân viên vừa duyệt đơn trong DB trước khi transaction của khách kịp khóa dòng
        Order::whereKey($order->id)->update(['status' => 'processing']);

        $service = app(OrderService::class);

        try {
            $service->cancelByCustomer($order, 'Đổi ý');
            $this->fail('Kỳ vọng RuntimeException khi đơn đã chuyển sang processing.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('đã được cửa hàng xử lý', $e->getMessage());
        }

        // Trạng thái trong DB vẫn giữ nguyên processing, không bị ghi đè thành cancelled
        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_database_seeder_populates_cosmetics_data_and_demo_accounts_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // Chạy lại không lỗi và không nhân đôi dữ liệu

        foreach (['hoangbao_admin' => 'admin', 'kho_hoangbao' => 'staff', 'khach_an' => 'customer'] as $username => $role) {
            $user = User::where('username', $username)->first();
            $this->assertNotNull($user, "Thiếu tài khoản mẫu {$username}");
            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check('123456', $user->password));
        }

        $this->assertSame(16, Category::count());
        $this->assertSame(18, Brand::count());
        $this->assertSame(6, Supplier::count());
        $this->assertSame(20, Product::count());

        // Danh mục mỹ phẩm có banner hợp lệ
        $sonMoi = Category::where('slug', 'son-moi')->firstOrFail();
        $this->assertNotNull($sonMoi->banner_url);
    }

    public function test_contact_statuses_badges_and_unread_filter_work(): void
    {
        $this->actingAs($this->admin);

        $unread = Contact::create([
            'name' => 'Khách A', 'email' => 'a@test.vn', 'subject' => 'Tư vấn da',
            'message' => 'Xin chào', 'status' => 'unread',
        ]);
        $replied = Contact::create([
            'name' => 'Khách B', 'email' => 'b@test.vn', 'subject' => 'Đã xong',
            'message' => 'Cảm ơn', 'status' => 'replied',
        ]);

        $this->assertSame('Chưa đọc', $unread->status_label);
        $this->assertSame('warning text-dark', $unread->status_color);
        $this->assertSame('Đã trả lời', $replied->status_label);
        $this->assertSame('success', $replied->status_color);

        $this->get(route('admin.contacts.index', ['status' => 'unread']))
            ->assertOk()
            ->assertSee('Tư vấn da')
            ->assertSee('Chưa đọc')
            ->assertDontSee('Đã xong');
    }

    public function test_low_stock_threshold_is_strictly_below_five(): void
    {
        $cat = Category::create(['name' => 'Son môi', 'slug' => 'son-moi', 'status' => 'active']);
        $p4  = Product::create([
            'category_id' => $cat->id, 'name' => 'SP 4', 'slug' => 'sp-4',
            'price' => 100000, 'original_price' => 100000, 'stock' => 4, 'status' => 'active',
        ]);
        $p5  = Product::create([
            'category_id' => $cat->id, 'name' => 'SP 5', 'slug' => 'sp-5',
            'price' => 100000, 'original_price' => 100000, 'stock' => 5, 'status' => 'active',
        ]);

        $this->assertTrue($p4->isLowStock());
        $this->assertFalse($p5->isLowStock());
    }

    public function test_product_in_inactive_category_cannot_be_viewed_or_added_to_cart(): void
    {
        $hiddenCat = Category::create(['name' => 'Danh mục ẩn', 'slug' => 'danh-muc-an', 'status' => 'inactive']);
        $product   = Product::create([
            'category_id' => $hiddenCat->id, 'name' => 'SP ẩn danh mục', 'slug' => 'sp-an-danh-muc',
            'price' => 150000, 'original_price' => 150000, 'stock' => 10, 'status' => 'active',
        ]);

        $this->get(route('products.show', $product))->assertNotFound();
        $this->post(route('cart.add', $product), ['quantity' => 1])->assertNotFound();
    }

    public function test_price_filter_uses_promotional_final_price_and_admin_regular_filter_excludes_promoted_items(): void
    {
        $cat     = Category::create(['name' => 'Kem dưỡng', 'slug' => 'kem-duong', 'status' => 'active']);
        $product = Product::create([
            'category_id' => $cat->id, 'name' => 'Kem Sale 180k', 'slug' => 'kem-sale-180k',
            'price' => 240000, 'original_price' => 240000, 'stock' => 10, 'status' => 'active',
            'usage' => 'Dưỡng ẩm 24h', 'ingredients' => 'Ceramide, HA',
        ]);

        Promotion::create([
            'name' => 'Sale 25%', 'slug' => 'sale-25', 'discount_type' => 'percent',
            'discount_value' => 25, 'scope' => 'category', 'category_id' => $cat->id,
            'start_at' => now()->subHour(), 'end_at' => now()->addDay(), 'is_active' => true,
        ]);

        // 240k giảm 25% = 180k -> phải khớp bộ lọc "Dưới 200.000đ"
        $this->get(route('products.index', ['price' => 'under200']))
            ->assertOk()
            ->assertSee('Kem Sale 180k');

        // Trang chi tiết hiển thị cả Công dụng & Thành phần
        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Dưỡng ẩm 24h')
            ->assertSee('Ceramide, HA');

        // Admin lọc "Không giảm giá" phải loại sản phẩm đang thuộc đợt sale
        $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['sale' => 'regular']))
            ->assertOk()
            ->assertDontSee('Kem Sale 180k');
    }

    public function test_ensure_usage_ingredients_migration_is_idempotent_and_recovers_missing_columns(): void
    {
        $migration = require database_path('migrations/2026_12_15_000002_ensure_usage_ingredients_on_products_table.php');

        // Khi cột đã tồn tại -> chạy lại không lỗi
        $this->assertTrue(Schema::hasColumn('products', 'usage'));
        $this->assertTrue(Schema::hasColumn('products', 'ingredients'));
        $migration->up();

        // Giả lập DB import từ file SQL cũ bị thiếu 2 cột usage & ingredients
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['usage', 'ingredients']);
        });
        $this->assertFalse(Schema::hasColumn('products', 'usage'));
        $this->assertFalse(Schema::hasColumn('products', 'ingredients'));

        // Chạy migration -> khôi phục đủ cả 2 cột
        $migration->up();
        $this->assertTrue(Schema::hasColumn('products', 'usage'));
        $this->assertTrue(Schema::hasColumn('products', 'ingredients'));
    }
}
