<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PromoBannerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_banner(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.banners.store'), [
            'title' => 'Promo Mingguan',
            'subtitle' => 'Diskon kebutuhan pokok',
            'image' => UploadedFile::fake()->image('promo.jpg'),
            'link_type' => 'url',
            'link_target' => 'https://example.com/promo',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.banners.index'));

        $this->assertDatabaseHas('promo_banners', [
            'title' => 'Promo Mingguan',
            'link_type' => 'url',
            'sort_order' => 1,
            'is_active' => 1,
            'created_by_user_id' => $admin->id,
        ]);
    }
}
