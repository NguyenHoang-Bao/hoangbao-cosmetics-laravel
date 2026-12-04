<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Tạo sản phẩm giả. Dùng: Product::factory()->count(5)->create()
 *
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name  = 'Sản phẩm ' . fake()->unique()->words(3, true);
        $price = fake()->numberBetween(50, 900) * 1000;

        return [
            // Khóa ngoại: tự tạo danh mục / thương hiệu nếu không được truyền vào
            'category_id'    => Category::factory(),
            'brand_id'       => Brand::factory(),
            'name'           => $name,
            'slug'           => Str::slug($name),
            'price'          => $price,
            'original_price' => $price + fake()->numberBetween(0, 100) * 1000, // luôn >= giá bán
            'stock'          => fake()->numberBetween(0, 100),
            'thumbnail'      => null,
            'description'    => fake()->sentence(),
            'usage'          => fake()->sentence(),
            'ingredients'    => fake()->words(5, true),
            'status'         => 'active',
        ];
    }

    /** Cột brand_id cho phép NULL */
    public function withoutBrand(): static
    {
        return $this->state(fn (array $attributes) => ['brand_id' => null]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'inactive']);
    }
}
