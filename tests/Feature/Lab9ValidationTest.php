<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Kiểm thử Validation (Lab 9).
 * Chạy: php artisan test --filter=Lab9ValidationTest
 */
class Lab9ValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;
    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'admin', 'email' => 'admin@test.vn',
            'password' => '123456', 'role' => 'admin', 'status' => 'active',
        ]);
        $this->category = Category::create(['name' => 'Son môi', 'slug' => 'son-moi', 'status' => 'active']);
        $this->brand = Brand::create(['name' => '3CE', 'slug' => '3ce']);
    }

    /** Dữ liệu sản phẩm hợp lệ, test nào cần khác thì ghi đè */
    private function productData(array $override = []): array
    {
        return array_merge([
            'name' => 'Kem dưỡng ẩm', 'category_id' => $this->category->id, 'brand_id' => $this->brand->id,
            'price' => 200000, 'stock' => 10, 'status' => 'active',
        ], $override);
    }

    /* ---------- Phase 1 ---------- */

    public function test_admin_can_save_usage_and_ingredients_when_creating_and_updating_product(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.products.store'), $this->productData([
            'usage' => 'Cấp ẩm cho da khô', 'ingredients' => 'Glycerin, Ceramide',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Kem dưỡng ẩm', 'usage' => 'Cấp ẩm cho da khô', 'ingredients' => 'Glycerin, Ceramide',
        ]);

        $product = Product::firstOrFail();

        $this->put(route('admin.products.update', $product), $this->productData([
            'usage' => 'Phục hồi da', 'ingredients' => 'Niacinamide',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id, 'usage' => 'Phục hồi da', 'ingredients' => 'Niacinamide',
        ]);

        // Mở lại form sửa thấy dữ liệu còn
        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Phục hồi da')
            ->assertSee('Niacinamide');
    }

    public function test_product_image_larger_than_2mb_is_rejected(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.products.store'), $this->productData([
            'thumbnail' => UploadedFile::fake()->image('to.jpg')->size(2049), // KB
        ]))->assertSessionHasErrors(['thumbnail' => 'Ảnh tối đa 2MB.']);

        $this->assertDatabaseCount('products', 0);
    }

    /* ---------- Phase 3: Form Request ---------- */

    public function test_duplicate_category_name_is_rejected_with_vietnamese_message(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.categories.store'), ['name' => 'Son môi', 'status' => 'active'])
            ->assertSessionHasErrors(['name' => 'Tên danh mục đã tồn tại.']);

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_category_can_keep_its_own_name_when_updated(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.categories.update', $this->category), ['name' => 'Son môi', 'status' => 'inactive'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Cập nhật danh mục thành công!');

        $this->assertDatabaseHas('categories', ['id' => $this->category->id, 'status' => 'inactive']);
    }

    public function test_category_cannot_take_name_of_another_category_when_updated(): void
    {
        $this->actingAs($this->admin);
        $other = Category::create(['name' => 'Mặt nạ', 'slug' => 'mat-na', 'status' => 'active']);

        $this->put(route('admin.categories.update', $other), ['name' => 'Son môi', 'status' => 'active'])
            ->assertSessionHasErrors(['name' => 'Tên danh mục đã tồn tại.']);
    }

    public function test_product_without_required_fields_reports_each_field(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.products.store'), [])
            ->assertSessionHasErrors(['name', 'category_id', 'brand_id', 'price', 'stock', 'status']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_valid_data_redirects_with_success_message(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.categories.store'), ['name' => 'Tẩy trang', 'status' => 'active'])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Thêm danh mục thành công!');
        $this->assertDatabaseHas('categories', ['name' => 'Tẩy trang', 'slug' => 'tay-trang']);

        $this->post(route('admin.products.store'), $this->productData())
            ->assertRedirect(route('admin.products.show', Product::firstOrFail()))
            ->assertSessionHas('success', 'Thêm sản phẩm thành công!');
    }

    /* ---------- Phase 4: Custom Rule ---------- */

    public function test_forbidden_word_is_rejected_in_category_name_on_create_and_update(): void
    {
        $this->actingAs($this->admin);
        $expected = ['name' => 'Trường tên danh mục không được chứa từ cấm "hàng giả".'];

        // Viết HOA có dấu và thừa khoảng trắng vẫn bị bắt
        $this->post(route('admin.categories.store'), ['name' => 'Son HÀNG   GIẢ', 'status' => 'active'])
            ->assertSessionHasErrors($expected);

        $this->put(route('admin.categories.update', $this->category), ['name' => 'Hàng giả', 'status' => 'active'])
            ->assertSessionHasErrors($expected);

        $this->assertDatabaseCount('categories', 1);
        $this->assertSame('Son môi', $this->category->fresh()->name);
    }

    public function test_forbidden_word_is_rejected_in_product_name_on_create_and_update(): void
    {
        $this->actingAs($this->admin);
        $expected = ['name' => 'Trường tên sản phẩm không được chứa từ cấm "fake".'];

        $this->post(route('admin.products.store'), $this->productData(['name' => 'Son FAKE giá rẻ']))
            ->assertSessionHasErrors($expected);
        $this->assertDatabaseCount('products', 0);

        $this->post(route('admin.products.store'), $this->productData())->assertSessionHasNoErrors();
        $product = Product::firstOrFail();

        $this->put(route('admin.products.update', $product), $this->productData(['name' => 'Kem fake']))
            ->assertSessionHasErrors($expected);
        $this->assertSame('Kem dưỡng ẩm', $product->fresh()->name);
    }

    public function test_normal_names_are_saved_even_if_similar_to_forbidden_words(): void
    {
        $this->actingAs($this->admin);

        // "Hàng giảm" bắt đầu giống "hàng giả" nhưng là từ khác
        $this->post(route('admin.categories.store'), ['name' => 'Hàng giảm giá', 'status' => 'active'])
            ->assertSessionHasNoErrors();
        $this->post(route('admin.products.store'), $this->productData(['name' => 'Kem chống nắng Anessa']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Hàng giảm giá']);
        $this->assertDatabaseHas('products', ['name' => 'Kem chống nắng Anessa']);
    }

    /* ---------- Phase 9: Localization ---------- */

    public function test_default_validation_messages_are_vietnamese_when_locale_is_vi(): void
    {
        app()->setLocale('vi');
        $this->actingAs($this->admin);

        // Các trường này không có thông báo riêng trong Form Request nên lấy từ lang/vi/validation.php
        $this->post(route('admin.categories.store'), ['name' => str_repeat('a', 256), 'status' => 'sai'])
            ->assertSessionHasErrors([
                'name'   => 'Tên danh mục không được dài quá 255 ký tự.',
                'status' => 'Trạng thái không hợp lệ.',
            ]);
    }
}
