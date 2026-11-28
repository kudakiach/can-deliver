<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('ChangeThisPassword123!'),
            ]
        );

        $admin->assignRole('admin');

        $buyer = User::firstOrCreate(
            ['email' => 'buyer@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('ChangeThisPassword123!'),
            ]
        );

        $buyer->assignRole('customer');
        $seller = User::firstOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('ChangeThisPassword123!'),
            ]
        );

        $seller->assignRole('seller');

       
        $seller1 = User::firstOrCreate(
            ['email' => 'seller1@example.com'],
            [
                'name' => 'Gadget Seller',
                'password' => Hash::make('ChangeThisPassword123!'),
            ]
        );

        $seller1->assignRole('seller');
    }
}
