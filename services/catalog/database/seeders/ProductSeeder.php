<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            // Категория 1: Смартфоны
            [
                'name' => 'iPhone 14 Pro',
                'description' => 'Смартфон Apple с чипом A16 Bionic, 6.1" OLED, 256 ГБ.',
                'category_id' => 1,
                'quantity' => 10,
                'img' => 'products/iphone14pro.webp',
                'price' => 99990.00,
                'article' => 'ART-100001',
            ],
            [
                'name' => 'Samsung Galaxy S23 Ultra',
                'description' => 'Флагман Samsung с камерой 200 МП и экраном 6.8" AMOLED.',
                'category_id' => 1,
                'quantity' => 8,
                'img' => 'products/galaxy-s23-ultra.webp',
                'price' => 109990.00,
                'article' => 'ART-100002',
            ],
            [
                'name' => 'Xiaomi 13 Pro',
                'description' => 'Смартфон Xiaomi с камерой Leica и чипом Snapdragon 8 Gen 2.',
                'category_id' => 1,
                'quantity' => 12,
                'img' => 'products/xiaomi13pro.webp',
                'price' => 64990.00,
                'article' => 'ART-100003',
            ],
            [
                'name' => 'Google Pixel 7',
                'description' => 'Смартфон Google с чистым Android и лучшей камерой.',
                'category_id' => 1,
                'quantity' => 7,
                'img' => 'products/pixel7.webp',
                'price' => 54990.00,
                'article' => 'ART-100004',
            ],

            // Категория 2: Ноутбуки
            [
                'name' => 'MacBook Air M2',
                'description' => 'Ноутбук Apple с чипом M2, 13.6" Liquid Retina, 8 ГБ RAM, 256 ГБ SSD.',
                'category_id' => 2,
                'quantity' => 5,
                'img' => 'products/macbook-air-m2.webp',
                'price' => 119990.00,
                'article' => 'ART-100005',
            ],
            [
                'name' => 'ASUS ROG Zephyrus G14',
                'description' => 'Игровой ноутбук с RTX 4060 и экраном 14" 120 Гц.',
                'category_id' => 2,
                'quantity' => 4,
                'img' => 'products/rog-zephyrus-g14.webp',
                'price' => 139990.00,
                'article' => 'ART-100006',
            ],
            [
                'name' => 'Lenovo IdeaPad 5',
                'description' => 'Ноутбук для работы с Ryzen 5, 16 ГБ RAM, 512 ГБ SSD.',
                'category_id' => 2,
                'quantity' => 9,
                'img' => 'products/ideapad5.webp',
                'price' => 59990.00,
                'article' => 'ART-100007',
            ],
            [
                'name' => 'HP Pavilion 15',
                'description' => 'Ноутбук HP с Intel Core i5, 15.6" Full HD, 8 ГБ RAM.',
                'category_id' => 2,
                'quantity' => 6,
                'img' => 'products/hp-pavilion15.webp',
                'price' => 54990.00,
                'article' => 'ART-100008',
            ],

            // Категория 3: Футболки
            [
                'name' => 'Футболка хлопковая базовая',
                'description' => 'Классическая футболка из 100% хлопка, размеры S-XXL.',
                'category_id' => 3,
                'quantity' => 50,
                'img' => 'products/tshirt-basic.webp',
                'price' => 1290.00,
                'article' => 'ART-200001',
            ],
            [
                'name' => 'Футболка с принтом "Космос"',
                'description' => 'Яркая футболка с космическим принтом, хлопок 95%.',
                'category_id' => 3,
                'quantity' => 30,
                'img' => 'products/tshirt-space.webp',
                'price' => 1690.00,
                'article' => 'ART-200002',
            ],
            [
                'name' => 'Футболка-поло',
                'description' => 'Стильная футболка-поло с воротником, хлопок, унисекс.',
                'category_id' => 3,
                'quantity' => 25,
                'img' => 'products/tshirt-polo.webp',
                'price' => 2190.00,
                'article' => 'ART-200003',
            ],
            [
                'name' => 'Футболка оверсайз',
                'description' => 'Свободная футболка оверсайз, плотный хлопок 220 г/м².',
                'category_id' => 3,
                'quantity' => 20,
                'img' => 'products/tshirt-oversize.webp',
                'price' => 1890.00,
                'article' => 'ART-200004',
            ],

            // Категория 4: Кроссовки
            [
                'name' => 'Nike Air Max 270',
                'description' => 'Кроссовки Nike с амортизацией Air, размеры 40-46.',
                'category_id' => 4,
                'quantity' => 15,
                'img' => 'products/nike-airmax270.webp',
                'price' => 11990.00,
                'article' => 'ART-300001',
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'description' => 'Беговые кроссовки Adidas с подошвой Boost.',
                'category_id' => 4,
                'quantity' => 10,
                'img' => 'products/adidas-ultraboost22.webp',
                'price' => 13990.00,
                'article' => 'ART-300002',
            ],
            [
                'name' => 'Puma RS-X',
                'description' => 'Кроссовки Puma в ретро-стиле, массивная подошва.',
                'category_id' => 4,
                'quantity' => 12,
                'img' => 'products/puma-rsx.webp',
                'price' => 8990.00,
                'article' => 'ART-300003',
            ],
            [
                'name' => 'New Balance 574',
                'description' => 'Классические кроссовки New Balance, замша и сетка.',
                'category_id' => 4,
                'quantity' => 14,
                'img' => 'products/nb-574.webp',
                'price' => 10990.00,
                'article' => 'ART-300004',
            ],

            // Категория 5: Наушники
            [
                'name' => 'AirPods Pro 2',
                'description' => 'Беспроводные наушники Apple с активным шумоподавлением.',
                'category_id' => 5,
                'quantity' => 20,
                'img' => 'products/airpods-pro2.webp',
                'price' => 24990.00,
                'article' => 'ART-400001',
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Накладные наушники Sony с лучшим шумоподавлением.',
                'category_id' => 5,
                'quantity' => 8,
                'img' => 'products/sony-wh1000xm5.webp',
                'price' => 34990.00,
                'article' => 'ART-400002',
            ],
            [
                'name' => 'JBL Tune 510BT',
                'description' => 'Бюджетные беспроводные наушники JBL с хорошим басом.',
                'category_id' => 5,
                'quantity' => 25,
                'img' => 'products/jbl-tune510bt.webp',
                'price' => 4990.00,
                'article' => 'ART-400003',
            ],
            [
                'name' => 'Bose QuietComfort 45',
                'description' => 'Накладные наушники Bose с комфортной посадкой.',
                'category_id' => 5,
                'quantity' => 6,
                'img' => 'products/bose-qc45.webp',
                'price' => 29990.00,
                'article' => 'ART-400004',
            ],
        ];

        foreach ($data as $item) {
            Product::firstOrCreate(
                ['article' => $item['article']],
                $item
            );
        }
    }
}
