<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default owner
        User::create([
            'name' => 'Super Owner',
            'email' => 'owner@royalmart.com',
            'password' => Hash::make('11111111'),
            'phone' => '01700000000',
            'address' => 'Dhaka, Bangladesh',
            'status' => 1,
            'global_role' => 'owner',
        ]);

        // Example admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('11111111'),
            'phone' => '01800000000',
            'address' => 'Chattogram, Bangladesh',
            'status' => 1,
            'global_role' => 'admin',
        ]);
    }
}
