<?php

namespace Database\Seeders;

use App\Models\CategoryAttribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            // Категория 1: Смартфоны
            ['category_id' => 1, 'attribute_id' => 1],  // Цвет
            ['category_id' => 1, 'attribute_id' => 4],  // Бренд
            ['category_id' => 1, 'attribute_id' => 7],  // Вес (г)
            ['category_id' => 1, 'attribute_id' => 8],  // Гарантия (мес.)
            ['category_id' => 1, 'attribute_id' => 11], // Диагональ экрана
            ['category_id' => 1, 'attribute_id' => 12], // Разрешение экрана
            ['category_id' => 1, 'attribute_id' => 13], // Тип матрицы
            ['category_id' => 1, 'attribute_id' => 14], // Количество ядер процессора
            ['category_id' => 1, 'attribute_id' => 15], // Оперативная память (ГБ)
            ['category_id' => 1, 'attribute_id' => 16], // Встроенная память (ГБ)
            ['category_id' => 1, 'attribute_id' => 17], // Ёмкость аккумулятора (мАч)
            ['category_id' => 1, 'attribute_id' => 18], // Поддержка NFC
            ['category_id' => 1, 'attribute_id' => 19], // Беспроводная зарядка
            ['category_id' => 1, 'attribute_id' => 20], // Степень влагозащиты

            // Категория 2: Ноутбуки
            ['category_id' => 2, 'attribute_id' => 1],  // Цвет
            ['category_id' => 2, 'attribute_id' => 4],  // Бренд
            ['category_id' => 2, 'attribute_id' => 5],  // Материал
            ['category_id' => 2, 'attribute_id' => 7],  // Вес (г)
            ['category_id' => 2, 'attribute_id' => 8],  // Гарантия (мес.)
            ['category_id' => 2, 'attribute_id' => 11], // Диагональ экрана
            ['category_id' => 2, 'attribute_id' => 12], // Разрешение экрана
            ['category_id' => 2, 'attribute_id' => 13], // Тип матрицы
            ['category_id' => 2, 'attribute_id' => 14], // Количество ядер процессора
            ['category_id' => 2, 'attribute_id' => 15], // Оперативная память (ГБ)
            ['category_id' => 2, 'attribute_id' => 16], // Встроенная память (ГБ)

            // Категория 3: Футболки
            ['category_id' => 3, 'attribute_id' => 1],  // Цвет
            ['category_id' => 3, 'attribute_id' => 2],  // Размер одежды
            ['category_id' => 3, 'attribute_id' => 4],  // Бренд
            ['category_id' => 3, 'attribute_id' => 5],  // Материал
            ['category_id' => 3, 'attribute_id' => 6],  // Страна производства
            ['category_id' => 3, 'attribute_id' => 7],  // Вес (г)
            ['category_id' => 3, 'attribute_id' => 9],  // Пол
            ['category_id' => 3, 'attribute_id' => 10], // Сезон

            // Категория 4: Кроссовки
            ['category_id' => 4, 'attribute_id' => 1],  // Цвет
            ['category_id' => 4, 'attribute_id' => 3],  // Размер обуви
            ['category_id' => 4, 'attribute_id' => 4],  // Бренд
            ['category_id' => 4, 'attribute_id' => 5],  // Материал
            ['category_id' => 4, 'attribute_id' => 6],  // Страна производства
            ['category_id' => 4, 'attribute_id' => 7],  // Вес (г)
            ['category_id' => 4, 'attribute_id' => 9],  // Пол
            ['category_id' => 4, 'attribute_id' => 10], // Сезон

            // Категория 5: Наушники
            ['category_id' => 5, 'attribute_id' => 1],  // Цвет
            ['category_id' => 5, 'attribute_id' => 4],  // Бренд
            ['category_id' => 5, 'attribute_id' => 6],  // Страна производства
            ['category_id' => 5, 'attribute_id' => 7],  // Вес (г)
            ['category_id' => 5, 'attribute_id' => 8],  // Гарантия (мес.)
            ['category_id' => 5, 'attribute_id' => 17], // Ёмкость аккумулятора (мАч)
            ['category_id' => 5, 'attribute_id' => 18], // Поддержка NFC
            ['category_id' => 5, 'attribute_id' => 19], // Беспроводная зарядка
            ['category_id' => 5, 'attribute_id' => 20], // Степень влагозащиты
        ];

        foreach ($data as $item) {
            CategoryAttribute::firstOrCreate($item);
        }
    }
}
