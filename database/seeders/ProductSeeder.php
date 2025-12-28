<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        $categories = Category::all();

        // Ensure the products directory exists
        Storage::disk('public')->makeDirectory('products');

        Product::factory(20)->create([
            'user_id' => $user->id
        ])->each(function ($product, $index) use ($categories) {
            $product->update([
                'category_id' => $categories->random()->id
            ]);

            // Download a placeholder image for each product
            $imageUrl = "https://picsum.photos/seed/product{$product->id}/600/600";
            $imageContents = @file_get_contents($imageUrl);
            
            if ($imageContents) {
                $imagePath = "products/product_{$product->id}.jpg";
                Storage::disk('public')->put($imagePath, $imageContents);
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                ]);
            }
        });
    }
}
