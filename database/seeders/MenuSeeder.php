<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    /**
     * Demonstration menus. The photos are placeholder images stored in
     * database/seeders/images and copied to storage/app/public/menus.
     */
    public function run(): void
    {
        $menus = [
            [
                'category' => 'Makanan Utama',
                'name' => 'Nasi Goreng Kampung',
                'description' => 'Nasi goreng bumbu kampung dengan telur mata sapi, ayam suwir, dan kerupuk.',
                'price' => 25000,
                'image' => 'nasi-goreng.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Mie Goreng Jawa',
                'description' => 'Mie goreng manis gurih dengan telur, kol, tomat, dan taburan bawang goreng.',
                'price' => 23000,
                'image' => 'mie-goreng.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Ayam Geprek Sambal Ijo',
                'description' => 'Ayam goreng crispy digeprek dengan sambal ijo pedas, disajikan dengan nasi hangat.',
                'price' => 28000,
                'image' => 'ayam-geprek.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Sate Ayam Madura',
                'description' => 'Sepuluh tusuk sate ayam bakar dengan bumbu kacang dan lontong.',
                'price' => 30000,
                'image' => 'sate-ayam.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Camilan',
                'name' => 'Pisang Goreng Keju',
                'description' => 'Pisang goreng renyah dengan parutan keju dan saus cokelat.',
                'price' => 18000,
                'image' => 'pisang-goreng.jpg',
                // Demonstrates a menu that is shown but currently not available.
                'availability' => Menu::AVAILABILITY_UNAVAILABLE,
            ],
            [
                'category' => 'Camilan',
                'name' => 'Kentang Goreng',
                'description' => 'Kentang goreng gurih dan renyah dengan saus tomat.',
                'price' => 20000,
                'image' => 'kentang-goreng.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Es Teh Manis',
                'description' => 'Teh melati manis dengan es batu dan irisan lemon.',
                'price' => 8000,
                'image' => 'es-teh.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Susu Gula Aren',
                'description' => 'Espresso dengan susu segar dan gula aren asli, disajikan dingin.',
                'price' => 22000,
                'image' => 'kopi-susu.jpg',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ],
        ];

        foreach ($menus as $row) {
            $category = Category::where('name', $row['category'])->first();

            if (! $category) {
                continue;
            }

            $imagePath = $this->copyDemoImage($row['image']);

            Menu::updateOrCreate(
                ['name' => $row['name']],
                [
                    'category_id' => $category->id,
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'image' => $imagePath,
                    'availability' => $row['availability'],
                ]
            );
        }
    }

    /**
     * Copy a demo photo into the public storage disk.
     */
    private function copyDemoImage(string $fileName): ?string
    {
        $target = 'menus/' . $fileName;
        $source = database_path('seeders/images/' . $fileName);

        if (Storage::disk('public')->exists($target)) {
            return $target;
        }

        if (! is_file($source)) {
            return null;
        }

        Storage::disk('public')->put($target, file_get_contents($source));

        return $target;
    }
}
