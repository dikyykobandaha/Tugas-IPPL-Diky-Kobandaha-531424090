<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_statistics_from_the_database(): void
    {
        $food = Category::create(['name' => 'Makanan Utama']);
        $drink = Category::create(['name' => 'Minuman']);

        Menu::create([
            'category_id' => $food->id,
            'name' => 'Nasi Goreng',
            'description' => 'Enak',
            'price' => 25000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);
        Menu::create([
            'category_id' => $food->id,
            'name' => 'Mie Goreng',
            'description' => 'Enak',
            'price' => 23000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);
        Menu::create([
            'category_id' => $drink->id,
            'name' => 'Es Teh',
            'description' => 'Segar',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_UNAVAILABLE,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Menu')
            ->assertSee('Total Kategori')
            ->assertSee('Menu Tersedia')
            ->assertViewHas('stats', function (array $stats) {
                return $stats['menus'] === 3
                    && $stats['categories'] === 2
                    && $stats['available'] === 2
                    && $stats['unavailable'] === 1;
            });
    }
}
