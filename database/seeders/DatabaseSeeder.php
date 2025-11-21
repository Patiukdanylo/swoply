<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo users
        User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin']);
        User::factory(5)->create();

        // Create categories
        Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);
        Category::factory()->create(['name' => 'Furniture', 'slug' => 'furniture']);
        Category::factory()->create(['name' => 'Clothing', 'slug' => 'clothing']);

        // Create listings
        Listing::factory(20)->create();
    }
}
