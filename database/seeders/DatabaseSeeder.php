<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat satu user admin
        User::factory()->create([
            'name' => '\jujun',
            'email' => 'jujun@gmail.com',
            'password' => bcrypt('12345678'), // Passwordnya: password123
        ]);
    }
}