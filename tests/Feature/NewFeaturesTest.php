<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class NewFeaturesTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::where('email', 'admin@kkg.local')->first();
    }

    // Public pages
    public function test_products_page_loads(): void
    {
        $response = $this->get(route('products'));
        $response->assertStatus(200);
        $response->assertSee('Agricultural Inputs');
    }

    public function test_products_filter_by_category(): void
    {
        $response = $this->get(route('products', ['category' => 'seeds']));
        $response->assertStatus(200);
        $response->assertSee('Seeds');
    }

    public function test_crop_calendar_page_loads(): void
    {
        $response = $this->get(route('crop-calendar'));
        $response->assertStatus(200);
        $response->assertSee('Crop Calendar');
    }

    public function test_news_page_loads(): void
    {
        $response = $this->get(route('news'));
        $response->assertStatus(200);
        $response->assertSee('News');
    }

    public function test_news_detail_page_loads(): void
    {
        $article = \App\Models\News::published()->first();
        $response = $this->get(route('news.show', $article->slug));
        $response->assertStatus(200);
        $response->assertSee($article->title);
    }

    public function test_faq_page_loads(): void
    {
        $response = $this->get(route('faq'));
        $response->assertStatus(200);
        $response->assertSee('Frequently Asked Questions');
    }

    public function test_gallery_page_loads(): void
    {
        $response = $this->get(route('gallery'));
        $response->assertStatus(200);
        $response->assertSee('Gallery');
    }

    public function test_weather_page_loads(): void
    {
        $response = $this->get(route('weather'));
        $response->assertStatus(200);
        $response->assertSee('Weather');
    }

    public function test_sitemap_xml_loads(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertSee('urlset', false);
    }

    // Admin auth protection
    public function test_admin_products_requires_auth(): void
    {
        $response = $this->get(route('admin.products.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_news_requires_auth(): void
    {
        $response = $this->get(route('admin.news.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_testimonials_requires_auth(): void
    {
        $response = $this->get(route('admin.testimonials.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_faqs_requires_auth(): void
    {
        $response = $this->get(route('admin.faqs.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_crop_calendar_requires_auth(): void
    {
        $response = $this->get(route('admin.crop-calendar.index'));
        $response->assertRedirect(route('admin.login'));
    }

    // Admin CRUD
    public function test_admin_can_view_products(): void
    {
        $this->actingAs($this->admin);
        $response = $this->get(route('admin.products.index'));
        $response->assertStatus(200);
        $response->assertSee('Products');
    }

    public function test_admin_can_view_news(): void
    {
        $this->actingAs($this->admin);
        $response = $this->get(route('admin.news.index'));
        $response->assertStatus(200);
        $response->assertSee('News');
    }

    public function test_admin_can_create_product(): void
    {
        $this->actingAs($this->admin);
        $response = $this->post(route('admin.products.store'), [
            'name' => 'Test Seed Variety',
            'category' => 'seeds',
            'unit' => 'per kg',
            'price' => 50,
            'subsidy_price' => 25,
        ]);
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Test Seed Variety']);
    }

    public function test_admin_can_create_faq(): void
    {
        $this->actingAs($this->admin);
        $response = $this->post(route('admin.faqs.store'), [
            'category' => 'General',
            'question' => 'Test FAQ Question?',
            'answer' => 'Test FAQ Answer.',
        ]);
        $response->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseHas('faqs', ['question' => 'Test FAQ Question?']);
    }
}
