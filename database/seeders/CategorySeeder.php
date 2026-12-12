<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Demonstration categories. Safe to edit or delete from the admin panel.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Utama',
                'description' => 'Hidangan utama porsi kenyang dengan nasi dan lauk pilihan.',
            ],
            [
                'name' => 'Camilan',
                'description' => 'Cemilan ringan untuk menemani waktu santai Anda.',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Minuman dingin dan hangat, diracik segar setiap hari.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
