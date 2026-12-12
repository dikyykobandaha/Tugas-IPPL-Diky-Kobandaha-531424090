<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_page_is_public_and_shows_database_data(): void
    {
        $food = Category::create(['name' => 'Makanan Utama', 'description' => 'Hidangan utama']);
        $drink = Category::create(['name' => 'Minuman', 'description' => 'Minuman segar']);

        Menu::create([
            'category_id' => $food->id,
            'name' => 'Nasi Goreng Kampung',
            'description' => 'Nasi goreng dengan telur',
            'price' => 25000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        Menu::create([
            'category_id' => $drink->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh manis dingin',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_UNAVAILABLE,
        ]);

        $this->get('/menu')
            ->assertOk()
            ->assertSee(config('restaurant.name'))
            ->assertSee('Makanan Utama')
            ->assertSee('Minuman')
            ->assertSee('Nasi Goreng Kampung')
            ->assertSee('Es Teh Manis')
            ->assertSee('Rp 25.000')
            ->assertSee('Rp 8.000')
            // Unavailable menus stay visible with a label.
            ->assertSee('Tidak tersedia');
    }

    public function test_menu_page_can_filter_by_category(): void
    {
        $food = Category::create(['name' => 'Makanan Utama']);
        $drink = Category::create(['name' => 'Minuman']);

        Menu::create([
            'category_id' => $food->id,
            'name' => 'Nasi Goreng Kampung',
            'description' => 'Nasi goreng dengan telur',
            'price' => 25000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        Menu::create([
            'category_id' => $drink->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh manis dingin',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->get('/menu?category=' . $food->id)
            ->assertOk()
            ->assertSee('Nasi Goreng Kampung')
            ->assertDontSee('Es Teh Manis');
    }

    public function test_menu_page_ignores_an_invalid_category_filter(): void
    {
        Category::create(['name' => 'Minuman']);

        $this->get('/menu?category=999')->assertOk();
    }

    public function test_root_url_redirects_to_menu_page(): void
    {
        $this->get('/')->assertRedirect('/menu');
    }
}
