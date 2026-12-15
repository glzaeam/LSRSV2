<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'admin',
                'is_admin' => true,
                'password' => Hash::make('admin'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'clerk@clerk.com'],
            [
                'name' => 'clerk',
                'is_admin' => false,
                'password' => Hash::make('clerk'),
            ]
        );
    }
}
