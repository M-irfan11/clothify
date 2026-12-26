<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productName = fake()->words(3, true);

        return [
            'product_code' => fake()->unique()->bothify('PRD-#####'),
            'product_name' => $productName,
            'category' => fake()->randomElement(array_keys(Product::CATEGORIES)),
            'febric_type' => fake()->randomElement(array_keys(Product::FEBRIC_TYPES)),
            'description' => fake()->sentence(),
            'status' => 'active',
            'slug' => Str::slug($productName).'-'.fake()->unique()->numberBetween(1, 999999),
            'is_published' => false,
            'is_featured' => false,
            'moq' => fake()->numberBetween(1, 100),
        ];
    }
}
