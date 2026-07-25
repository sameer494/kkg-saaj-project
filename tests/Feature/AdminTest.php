<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Scheme;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Use the seeded admin account instead of creating a duplicate
        $this->admin = User::where('email', 'admin@kkg.local')->first();
    }

    // --- Auth Tests ---

    public function test_admin_login_page_loads(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Admin Panel');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@kkg.local',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@kkg.local',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_dashboard_requires_auth(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_loads_when_authenticated(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    // --- Service CRUD Tests ---

    public function test_admin_can_create_service(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/services', [
            'title' => 'Test Service',
            'icon' => 'bi-test',
            'description' => 'A test service description',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', [
            'title' => 'Test Service',
            'slug' => 'test-service',
        ]);
    }

    public function test_admin_can_update_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->admin)->put("/admin/services/{$service->id}", [
            'title' => 'Updated Title',
            'icon' => 'bi-updated',
            'description' => 'Updated description',
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_admin_can_delete_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/admin/services/{$service->id}");

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    // --- Scheme CRUD Tests ---

    public function test_admin_can_create_scheme(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/schemes', [
            'title' => 'Test Scheme 2026',
            'description' => 'A test scheme description',
            'eligibility' => 'All farmers eligible',
            'benefits' => '₹5000 subsidy',
            'is_active' => true,
        ]);

        $response->assertRedirect('/admin/schemes');
        $this->assertDatabaseHas('schemes', [
            'title' => 'Test Scheme 2026',
        ]);
    }

    // --- Farmer & Enquiry View Tests ---

    public function test_admin_can_view_farmers_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/farmers');

        $response->assertStatus(200);
        $response->assertSee('Farmer Registrations');
    }

    public function test_admin_can_view_enquiries_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/enquiries');

        $response->assertStatus(200);
        $response->assertSee('Enquiries');
    }
}
