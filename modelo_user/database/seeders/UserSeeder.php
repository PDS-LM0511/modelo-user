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
        User::create([
            'name' => 'Usuario Uno',
            'username' => 'usuario1',
            'email' => 'uno@test.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Usuario Dos',
            'username' => 'usuario2',
            'email' => 'dos@test.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
