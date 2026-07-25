<?php

namespace Tests\Feature;

use App\Models\Farmer;
use App\Models\Enquiry;
use App\Models\Service;
use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kisan Khidmat Ghar');
    }

    public function test_services_page_loads(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Our Services');
    }

    public function test_schemes_page_loads(): void
    {
        $response = $this->get('/schemes');

        $response->assertStatus(200);
        $response->assertSee('Government Schemes');
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About Us');
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Contact Us');
    }
}
