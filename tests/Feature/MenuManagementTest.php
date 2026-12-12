<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('secret123'),
        ]);
    }

    private function payload(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nasi Goreng Kampung',
            'category_id' => $category->id,
            'description' => 'Nasi goreng dengan telur dan ayam suwir.',
            'price' => 25000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
            'image' => UploadedFile::fake()->image('nasi-goreng.jpg', 800, 600),
        ], $overrides);
    }

    public function test_admin_can_open_menu_pages(): void
    {
        $category = Category::create(['name' => 'Makanan Utama']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'description' => 'Enak',
            'price' => 25000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->actingAs($this->admin);

        $this->get(route('admin.menus.index'))->assertOk()->assertSee('Nasi Goreng');
        $this->get(route('admin.menus.create'))->assertOk()->assertSee('Tambah Menu');
        $this->get(route('admin.menus.show', $menu))->assertOk()->assertSee('Nasi Goreng');
        $this->get(route('admin.menus.edit', $menu))->assertOk()->assertSee('Nasi Goreng');
    }

    public function test_admin_can_create_a_menu_with_photo(): void
    {
        $category = Category::create(['name' => 'Makanan Utama']);

        $this->actingAs($this->admin)
            ->post(route('admin.menus.store'), $this->payload($category))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $menu = Menu::firstOrFail();

        $this->assertSame('Nasi Goreng Kampung', $menu->name);
        $this->assertSame($category->id, $menu->category_id);
        $this->assertSame('25000.00', $menu->price);
        $this->assertNotNull($menu->image);
        Storage::disk('public')->assertExists($menu->image);
    }

    public function test_menu_requires_name_category_description_price_and_photo(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.menus.store'), [])
            ->assertSessionHasErrors(['name', 'category_id', 'description', 'price', 'image']);

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_price_cannot_be_negative(): void
    {
        $category = Category::create(['name' => 'Minuman']);

        $this->actingAs($this->admin)
            ->post(route('admin.menus.store'), $this->payload($category, ['price' => -5000]))
            ->assertSessionHasErrors(['price' => 'Harga tidak boleh bernilai negatif.']);

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $category = Category::create(['name' => 'Minuman']);

        $this->actingAs($this->admin)
            ->post(route('admin.menus.store'), $this->payload($category, [
                'image' => UploadedFile::fake()->create('menu.pdf', 120, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_oversized_photo_is_rejected(): void
    {
        $category = Category::create(['name' => 'Minuman']);

        $this->actingAs($this->admin)
            ->post(route('admin.menus.store'), $this->payload($category, [
                'image' => UploadedFile::fake()->image('besar.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_admin_can_update_a_menu_and_replace_the_photo(): void
    {
        $category = Category::create(['name' => 'Makanan Utama']);

        $this->actingAs($this->admin)->post(route('admin.menus.store'), $this->payload($category));
        $menu = Menu::firstOrFail();
        $oldImage = $menu->image;

        $this->actingAs($this->admin)
            ->put(route('admin.menus.update', $menu), $this->payload($category, [
                'name' => 'Nasi Goreng Spesial',
                'price' => 27000,
                'image' => UploadedFile::fake()->image('baru.jpg', 800, 600),
            ]))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $menu->refresh();

        $this->assertSame('Nasi Goreng Spesial', $menu->name);
        $this->assertSame('27000.00', $menu->price);
        $this->assertNotSame($oldImage, $menu->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($menu->image);
    }

    public function test_updating_without_a_new_photo_keeps_the_old_photo(): void
    {
        $category = Category::create(['name' => 'Makanan Utama']);

        $this->actingAs($this->admin)->post(route('admin.menus.store'), $this->payload($category));
        $menu = Menu::firstOrFail();
        $oldImage = $menu->image;

        $payload = $this->payload($category, ['price' => 26000]);
        unset($payload['image']);

        $this->actingAs($this->admin)
            ->put(route('admin.menus.update', $menu), $payload)
            ->assertRedirect(route('admin.menus.index'));

        $menu->refresh();

        $this->assertSame('26000.00', $menu->price);
        $this->assertSame($oldImage, $menu->image);
        Storage::disk('public')->assertExists($oldImage);
    }

    public function test_admin_can_change_menu_availability(): void
    {
        $category = Category::create(['name' => 'Minuman']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh dingin',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.menus.availability', $menu), [
                'availability' => Menu::AVAILABILITY_UNAVAILABLE,
            ])
            ->assertSessionHas('success');

        $this->assertSame(Menu::AVAILABILITY_UNAVAILABLE, $menu->fresh()->availability);

        $this->actingAs($this->admin)
            ->patch(route('admin.menus.availability', $menu), [
                'availability' => Menu::AVAILABILITY_AVAILABLE,
            ]);

        $this->assertSame(Menu::AVAILABILITY_AVAILABLE, $menu->fresh()->availability);
    }

    public function test_availability_can_only_be_a_known_value(): void
    {
        $category = Category::create(['name' => 'Minuman']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh dingin',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.menus.availability', $menu), ['availability' => 'entah'])
            ->assertSessionHasErrors('availability');

        $this->assertSame(Menu::AVAILABILITY_AVAILABLE, $menu->fresh()->availability);
    }

    public function test_admin_can_delete_a_menu_and_its_photo(): void
    {
        $category = Category::create(['name' => 'Camilan']);

        $this->actingAs($this->admin)->post(route('admin.menus.store'), $this->payload($category, [
            'name' => 'Pisang Goreng',
        ]));

        $menu = Menu::firstOrFail();
        $image = $menu->image;

        $this->actingAs($this->admin)
            ->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('menus', 0);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_price_is_formatted_for_indonesian_rupiah(): void
    {
        $category = Category::create(['name' => 'Minuman']);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'description' => 'Kopi',
            'price' => 22500,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->assertSame('Rp 22.500', $menu->formatted_price);
    }
}
