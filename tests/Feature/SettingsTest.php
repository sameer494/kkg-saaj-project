<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class SettingsTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Use the seeded admin account
        $this->admin = User::where('email', 'admin@kkg.local')->first();
    }

    /**
     * Settings index page requires auth.
     */
    public function test_settings_page_requires_auth(): void
    {
        $response = $this->get(route('admin.settings.index'));
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Authenticated admin can see settings page.
     */
    public function test_admin_can_view_settings(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Edit Website Content');
    }

    /**
     * Admin can update a setting.
     */
    public function test_admin_can_update_setting(): void
    {
        $this->actingAs($this->admin);

        $response = $this->put(route('admin.settings.update'), [
            'hero_title' => 'New Title From Test',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'hero_title',
            'value' => 'New Title From Test',
        ]);
    }

    /**
     * Media page requires auth.
     */
    public function test_media_page_requires_auth(): void
    {
        $response = $this->get(route('admin.media.index'));
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Authenticated admin can see media page.
     */
    public function test_admin_can_view_media(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.media.index'));
        $response->assertStatus(200);
        $response->assertSee('Photos');
    }
}
