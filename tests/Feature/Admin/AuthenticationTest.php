<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
    }

    public function test_active_admin_can_authenticate_using_phone(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'phone' => '081234567890',
        ]);

        $response = $this->post(route('admin.login'), [
            'phone' => $user->phone,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_inactive_admin_cannot_authenticate(): void
    {
        User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'phone' => '081234567890',
            'is_active' => false,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login'), [
            'phone' => '081234567890',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('phone');
    }

    public function test_admin_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_OWNER,
        ]);

        $response = $this->actingAs($user)->post(route('admin.logout'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
    }
}
