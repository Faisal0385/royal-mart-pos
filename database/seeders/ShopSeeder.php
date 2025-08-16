<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pick the first owner (created from UserSeeder)
        $owner = User::where('global_role', 'owner')->first();

        if ($owner) {
            Shop::create([
                'owner_id' => $owner->id,
                'name' => 'Royal Mart',
                'address' => 'Banani, Dhaka',
                'status' => 'active',
            ]);

            Shop::create([
                'owner_id' => $owner->id,
                'name' => 'Royal Mart - Branch 2',
                'address' => 'Chattogram',
                'status' => 'active',
            ]);
        }
    }
}
