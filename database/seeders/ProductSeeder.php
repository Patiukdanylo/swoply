<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        $categories = Category::all();

        Product::factory(20)->create([
            'user_id' => $user->id
        ])->each(function ($product) use ($categories) {
            $product->update([
                'category_id' => $categories->random()->id
            ]);
        });
    }
}
