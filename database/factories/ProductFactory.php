<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        return [
            'title' => fake()->word(),
            'price' => fake()->numberBetween(1000, 50000),
            'description' => fake()->sentence(),
            'available' => fake()->boolean(),
            'category_id' => Category::inRandomOrder()->first()->id,
            'image_path' => 'products/images/electronics_placeholder.webp'
        ];
    }
}
