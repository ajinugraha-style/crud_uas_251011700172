<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Perabot',
                'email'    => 'admin@example.com',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call(PerabotSeeder::class);
    }
}