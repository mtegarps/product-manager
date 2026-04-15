<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name'        => $this->faker->words(rand(2, 4), true),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 10000, 5000000),
        ];
    }
}
