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
        $data = [
            ['id' => 1, 'name' => 'Admin Utama', 'email' => 'kalisoroharvest@gmail.com', 'password' => 'kalisoropancot'],
            ['id' => 2, 'name' => 'Admin Pancot', 'email' => 'pancotadmin@example.com', 'password' => 'pancotbertani'],
            ['id' => 3, 'name' => 'Admin Kalisoro', 'email' => 'kalisoroadmin@example.com', 'password' => 'kalisorobertani'],
        ];

        foreach ($data as $value) {
            User::create($value);
        }
    }
}
