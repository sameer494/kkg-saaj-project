<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_enquiry_form_submits_successfully(): void
    {
        $response = $this->post('/contact/submit', [
            'name' => 'Gurmeet Kumar',
            'phone' => '9876543210',
            'email' => 'gurmeet@example.com',
            'subject' => 'Seed availability',
            'message' => 'I want to know about wheat seed availability.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Gurmeet Kumar',
            'phone' => '9876543210',
        ]);
    }

    public function test_enquiry_requires_message(): void
    {
        $response = $this->post('/contact/submit', [
            'name' => 'Test User',
            'phone' => '9876543210',
            'message' => '',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_enquiry_requires_valid_phone(): void
    {
        $response = $this->post('/contact/submit', [
            'name' => 'Test User',
            'phone' => 'not-a-number',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_enquiry_email_must_be_valid(): void
    {
        $response = $this->post('/contact/submit', [
            'name' => 'Test User',
            'phone' => '9876543210',
            'email' => 'invalid-email',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
