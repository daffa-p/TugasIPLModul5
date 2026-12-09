<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Toko',
                'email' => 'admin@tokokomputer.local',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['username' => 'kasir1'],
            [
                'name' => 'Kasir Utama',
                'email' => 'kasir1@tokokomputer.local',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_KASIR,
                'is_active' => true,
            ]
        );
    }
}