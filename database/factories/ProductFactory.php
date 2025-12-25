<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;

class ProductFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 200),
            'stock' => $this->faker->numberBetween(0, 200),
            'status' => 'active',
            'condition' => $this->faker->randomElement(['new', 'used', 'refurbished']),
            'location' => $this->faker->city(),
        ];
    }
}
