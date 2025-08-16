<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\ShopUser;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ShopUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['manager', 'cashier', 'staff'];

        $shops = Shop::all();
        $users = User::all();

        foreach ($shops as $shop) {
            $assignedUsers = $users->random(min(rand(1, 5), $users->count())); // safe random

            foreach ($assignedUsers as $user) {
                // Avoid duplicate shop_id + user_id
                if (!ShopUser::where('shop_id', $shop->id)->where('user_id', $user->id)->exists()) {
                    // Make a unique email per shop_user
                    $emailParts = explode('@', $user->email);
                    $uniqueEmail = $emailParts[0] . '+shop' . $shop->id . '@' . $emailParts[1];

                    ShopUser::create([
                        'email' => $uniqueEmail,
                        'password' => Hash::make('password123'), // default password
                        'shop_id' => $shop->id,
                        'user_id' => $user->id,
                        'role' => $roles[array_rand($roles)],
                        'image' => 'default.png', // or null
                        'status' => rand(0, 1),
                    ]);
                }
            }
        }
    }
}
