<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Tạo danh mục giả (Lab 8 BT02). Dùng: Category::factory()->create()
 *
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Danh mục ' . fake()->unique()->words(2, true);

        return [
            'name'   => $name,
            'slug'   => Str::slug($name), // cột slug unique: tên không trùng nên slug không trùng
            'status' => 'active',
        ];
    }

    /** Category::factory()->inactive()->create() */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'inactive']);
    }
}
