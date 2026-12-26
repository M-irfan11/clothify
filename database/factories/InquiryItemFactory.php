<?php

namespace Database\Factories;

use App\Models\Inquiry;
use App\Models\InquiryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InquiryItem>
 */
class InquiryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inquiry_id' => Inquiry::factory(),
            'product_id' => null,
            'product_slug' => fake()->slug(),
            'product_name' => fake()->words(3, true),
            'quantity' => fake()->numberBetween(1, 1000),
        ];
    }
}
