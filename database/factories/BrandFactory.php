<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Tạo thương hiệu giả. Dùng: Brand::factory()->create()
 *
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Thương hiệu ' . fake()->unique()->words(2, true);

        return [
            'name'     => $name,
            'slug'     => Str::slug($name),
            'logo_url' => null,
        ];
    }
}
