<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_admin_can_open_category_pages(): void
    {
        $category = Category::create(['name' => 'Minuman', 'description' => 'Minuman segar']);

        $this->actingAs($this->admin());

        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Minuman');
        $this->get(route('admin.categories.create'))->assertOk()->assertSee('Tambah Kategori');
        $this->get(route('admin.categories.show', $category))->assertOk()->assertSee('Minuman segar');
        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Minuman');
    }

    public function test_admin_can_create_a_category(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), [
                'name' => 'Makanan Utama',
                'description' => 'Hidangan utama',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Makanan Utama',
            'description' => 'Hidangan utama',
        ]);
    }

    public function test_category_name_is_required(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), ['name' => '', 'description' => 'Tanpa nama'])
            ->assertSessionHasErrors(['name' => 'Nama kategori wajib diisi.']);

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::create(['name' => 'Minuman']);

        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), ['name' => 'Minuman'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_admin_can_update_a_category(): void
    {
        $category = Category::create(['name' => 'Minuman', 'description' => 'Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.categories.update', $category), [
                'name' => 'Minuman Dingin',
                'description' => 'Baru',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Minuman Dingin',
            'description' => 'Baru',
        ]);
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $category = Category::create(['name' => 'Camilan']);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_that_still_has_menus_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Minuman']);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh manis dingin',
            'price' => 8000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('menus', ['name' => 'Es Teh Manis']);
    }
}
