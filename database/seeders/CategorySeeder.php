<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Buah - Buahan'],
            ['id' => 2, 'name' => 'Sayuran']
        ];

        foreach ($data as $value) {
            Category::create($value);
        }
    }
}
