<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@mail.com',
                'password' => Hash::make('password123'),
            ]
        );
    }
}