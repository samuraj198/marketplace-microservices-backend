<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Смартфоны',
                'img' => 'categories/smartphones.webp'
            ],
            [
                'name' => 'Ноутбуки',
                'img' => 'categories/notebook.webp'
            ],
            [
                'name' => 'Футболки',
                'img' => 'categories/t-shirts.webp'
            ],
            [
                'name' => 'Кроссовки',
                'img' => 'categories/sneakers.webp'
            ],
            [
                'name' => 'Наушники',
                'img' => 'categories/headphones.webp'
            ],
        ];

        foreach ($data as $item) {
            Category::firstOrCreate($item);
        }
    }
}
