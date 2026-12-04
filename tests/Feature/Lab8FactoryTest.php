<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoFactorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kiểm thử Factory (Lab 8).
 * Chạy: php artisan test --filter=Lab8FactoryTest
 */
class Lab8FactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_factory_with_three_products(): void
    {
        $category = Category::factory()->hasProducts(3)->create();

        $this->assertDatabaseCount('categories', 1);
        $this->assertDatabaseCount('products', 3);
        $this->assertSame(3, $category->products()->count());

        foreach ($category->products as $product) {
            $this->assertNotNull($product->brand);
            $this->assertGreaterThanOrEqual($product->price, $product->original_price);
        }
    }

    public function test_user_and_brand_factories(): void
    {
        $user  = User::factory()->create();
        $admin = User::factory()->admin()->create();
        Brand::factory()->count(3)->create();

        $this->assertTrue($user->isCustomer());
        $this->assertTrue($admin->isAdmin());
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('brands', 3);
    }

    public function test_product_factory_states(): void
    {
        $product = Product::factory()->withoutBrand()->inactive()->create();

        $this->assertNull($product->brand_id);
        $this->assertSame('inactive', $product->status);
    }

    public function test_demo_seeder_creates_sample_data(): void
    {
        $this->seed(DemoFactorySeeder::class);

        $this->assertDatabaseCount('categories', 3);
        $this->assertDatabaseCount('products', 12);
        $this->assertDatabaseCount('brands', 1);
    }
}
