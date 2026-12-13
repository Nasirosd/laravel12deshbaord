<?php

namespace Database\Factories;

use App\Models\product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->name(),
            'description'=>fake()->paragraph(3),
            'product_featured_photo'=> 'backend/product_featured_photo/nophoto.jpj',
            'price' => fake()->randomFloat(2,5,50),
            'quantity'=>fake()->numberBetween(5,500),
            'category_id'=> fake()->numberBetween(1,30),

        ];
    }
}
