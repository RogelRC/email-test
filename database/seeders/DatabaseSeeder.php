<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Rogel Ramirez Cabreja',
            'email' => 'rogelprogrammer@gmail.com',
            'password'=> bcrypt('Rogel123*.*'),
            'birth_date' => '2002-11-25',
            'id_number' => '02112512345',
            'phone_number' => '55894552',
            'city_code' => '123',
            'role' => 'admin',
        ]);
    }
}
