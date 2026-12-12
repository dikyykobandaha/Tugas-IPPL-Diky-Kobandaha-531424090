<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_login_page_can_be_opened(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('QRMenu')
            ->assertSee('Masuk');
    }

    public function test_guest_is_redirected_to_login_from_every_admin_page(): void
    {
        $urls = [
            route('admin.dashboard'),
            route('admin.menus.index'),
            route('admin.menus.create'),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.qrcode.index'),
            route('admin.qrcode.download'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_guest_cannot_change_data_through_direct_url(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Palsu'])->assertRedirect(route('login'));

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = $this->makeAdmin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $admin = $this->makeAdmin();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->post(route('login.store'), [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_admin_can_logout(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_password_is_stored_as_a_hash(): void
    {
        $admin = $this->makeAdmin();

        $this->assertNotSame('secret123', $admin->fresh()->password);
        $this->assertTrue(Hash::check('secret123', $admin->fresh()->password));
    }
}
