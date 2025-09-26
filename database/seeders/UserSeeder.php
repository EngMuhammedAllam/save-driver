<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            'name' => 'Eng : Muhammed Allam',
            'email' => 'muhammedallam@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'admin',
        ]);

        User::create([
            'name' => 'Dr : Ali Hamdi',
            'email' => 'alihamdi@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'admin',
        ]);

        User::create([
            'name' => 'Eng : Mostafa Hamdi',
            'email' => 'mostafahamdi@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'admin',
        ]);

        User::create([
            'name' => 'Eng : Sayed Hamdi',
            'email' => 'sayedahamdi@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'admin',
        ]);

        User::create([
            'name' => 'Ebrahim',
            'email' => 'ebrahim@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Khalaf',
            'email' => 'khalaf@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Osama',
            'email' => 'osama@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Karim',
            'email' => 'karim@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Ragab',
            'email' => 'ragab@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Mahmoud',
            'email' => 'mahmoud@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Abdullah',
            'email' => 'abdullah@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Omar',
            'email' => 'omar@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::create([
            'name' => 'Badr',
            'email' => 'badr@gmail.com',
            'password' => bcrypt('12345678'),
            'type' => 'user',
        ]);

        User::factory()->count(50)->create();

    }
}
