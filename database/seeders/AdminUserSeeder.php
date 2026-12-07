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
            ['email' => 'kiachkuda12@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('ChangeThisPassword123!'),
            ]
        );

        $admin->assignRole('admin');
    }
}
