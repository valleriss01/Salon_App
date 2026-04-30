<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::insert([
            ['name' => 'Стрижка женская', 'price' => 1500, 'duration' => 60, 'description' => 'Модельная стрижка любой сложности', 'category_id' => 1],
            ['name' => 'Стрижка мужская', 'price' => 1000, 'duration' => 45, 'description' => 'Классическая мужская стрижка', 'category_id' => 1],
            ['name' => 'Маникюр классический', 'price' => 2000, 'duration' => 90, 'description' => 'Обрезной маникюр с покрытием', 'category_id' => 2],
            ['name' => 'Педикюр', 'price' => 2500, 'duration' => 90, 'description' => 'Полный уход за стопами', 'category_id' => 3],
            ['name' => 'Покраска волос', 'price' => 4000, 'duration' => 120, 'description' => 'Окрашивание в один тон', 'category_id' => 4],
            ['name' => 'Укладка', 'price' => 1200, 'duration' => 45, 'description' => 'Укладка феном или стайлером', 'category_id' => 5],
        ]);
    }
}
