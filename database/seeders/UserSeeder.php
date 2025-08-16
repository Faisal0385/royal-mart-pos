<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('11111111'),
            'phone' => '0131236419',
            'address' => 'House no. 6, 2nd Road, South Ahmadi',
            'status' => '1',
            'role' => 'admin',
            'image' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Second Admin
        User::create([
            'name' => 'Faisal',
            'email' => 'faisal@gmail.com',
            'password' => Hash::make('11111111'),
            'phone' => '0131236419',
            'address' => 'House no. 6, 2nd Road, South Ahmadi',
            'status' => '1',
            'role' => 'admin',
            'image' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Additional 5 member users
        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => 'Member ' . $i,
                'email' => 'member' . $i . '@example.com',
                'password' => Hash::make('11111111'),
                'phone' => '01310000' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'address' => 'Member Address #' . $i,
                'status' => '1',
                'role' => 'staff',
                'image' => null,
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]);
        }
    }
}
