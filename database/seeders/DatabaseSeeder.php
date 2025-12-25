<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Message;

/**
 * ============================================
 * SWIPE MARKETPLACE - SEEDED CREDENTIALS
 * ============================================
 * 
 * ADMIN:
 *   Email:    admin@swipe.test
 *   Password: password
 * 
 * REGULAR USERS:
 *   Email:    user1@swipe.test  |  Password: password
 *   Email:    user2@swipe.test  |  Password: password
 *   Email:    user3@swipe.test  |  Password: password
 *   Email:    user4@swipe.test  |  Password: password
 *   Email:    user5@swipe.test  |  Password: password
 * 
 * ============================================
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed categories first
        $this->call(CategorySeeder::class);

        // 2. Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@swipe.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // 3. Create 5 regular users
        $users = collect();
        for ($i = 1; $i <= 5; $i++) {
            $users->push(User::factory()->create([
                'name' => "User {$i}",
                'email' => "user{$i}@swipe.test",
                'password' => 'password',
                'role' => 'user',
            ]));
        }

        // 4. Seed products (listings) for each user
        $this->call(ProductSeeder::class);

        // Also create some listings for regular users
        $allUsers = $users->push($admin);
        $allUsers->each(function ($user) {
            Product::factory(rand(2, 5))->create(['user_id' => $user->id]);
        });

        // 5. Seed favourites - each user favourites random listings
        $allProducts = Product::all();
        $users->each(function ($user) use ($allProducts) {
            $randomProducts = $allProducts->where('user_id', '!=', $user->id)->random(min(3, $allProducts->count()));
            $user->favourites()->attach($randomProducts->pluck('id'));
        });

        // 6. Seed messages between users about listings
        $users->each(function ($sender) use ($users, $allProducts) {
            $receiver = $users->where('id', '!=', $sender->id)->random();
            $product = $allProducts->random();

            Message::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'product_id' => $product->id,
                'body' => "Hi, is the '{$product->title}' still available?",
            ]);
        });
    }
}
