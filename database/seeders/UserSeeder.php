<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create named test users
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => bcrypt('password123'),
        ]);

        User::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Create 3 additional random users
        User::factory(3)->create();
    }
}
