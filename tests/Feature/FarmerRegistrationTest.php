<?php

namespace Tests\Feature;

use App\Models\Farmer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FarmerRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_farmer_can_register_with_valid_data(): void
    {
        $response = $this->post('/farmer/register', [
            'name' => 'Rajinder Singh',
            'phone' => '9876543210',
            'village' => 'Saaj',
            'district' => 'Reasi',
            'crop_type' => 'Rice (Paddy)',
            'interested_services' => 'PM-KISAN',
            'message' => 'I need help with scheme registration',
        ]);

        $response->assertRedirect('/schemes');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('farmers', [
            'name' => 'Rajinder Singh',
            'phone' => '9876543210',
        ]);
    }

    public function test_farmer_registration_requires_name(): void
    {
        $response = $this->post('/farmer/register', [
            'name' => '',
            'phone' => '9876543210',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_farmer_registration_requires_valid_phone(): void
    {
        $response = $this->post('/farmer/register', [
            'name' => 'Test Farmer',
            'phone' => '123', // too short
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_farmer_registration_phone_must_be_numeric(): void
    {
        $response = $this->post('/farmer/register', [
            'name' => 'Test Farmer',
            'phone' => 'abcdefghij',
        ]);

        $response->assertSessionHasErrors('phone');
    }
}
