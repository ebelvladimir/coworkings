<?php

namespace Database\Seeders;

use App\Models\ContentPageCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContentPageCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ресурс',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Вставка данных в базу данных
        foreach ($categories as $category) {
            ContentPageCategory::create($category);
        }
    }
}
