<?php

use App\Http\Controllers\Admin\AdminSchemeController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminCscController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminCropCalendarController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\FarmerController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CropCalendarController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SchemeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/csc', [HomeController::class, 'csc'])->name('csc');
Route::get('/schemes', [SchemeController::class, 'index'])->name('schemes');
Route::post('/farmer/register', [SchemeController::class, 'register'])->name('farmer.register');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [EnquiryController::class, 'submit'])->name('enquiry.submit');

// New public pages
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/crop-calendar', [CropCalendarController::class, 'index'])->name('crop-calendar');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/weather', function () {
    return view('public.weather');
})->name('weather');

// SEO
Route::get('/sitemap.xml', function () {
    $content = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $pages = ['/', '/services', '/products', '/schemes', '/news', '/faq', '/about', '/contact', '/crop-calendar', '/weather', '/gallery'];
    foreach ($pages as $page) {
        $content .= "  <url>\n    <loc>" . url($page) . "</loc>\n    <changefreq>weekly</changefreq>\n    <priority>" . ($page === '/' ? '1.0' : '0.8') . "</priority>\n  </url>\n";
    }
    // Add news articles
    foreach (\App\Models\News::published()->get() as $article) {
        $content .= "  <url>\n    <loc>" . route('news.show', $article->slug) . "</loc>\n    <lastmod>" . $article->updated_at->toDateString() . "</lastmod>\n  </url>\n";
    }
    $content .= '</urlset>';
    return response($content, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// Chatbot assistant
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

// Admin auth routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin protected routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Services
    Route::resource('services', AdminServiceController::class)->except(['show']);

    // Schemes
    Route::resource('schemes', AdminSchemeController::class)->except(['show']);

    // CSC Services
    Route::resource('csc', AdminCscController::class)->except(['show']);

    // Farmers
    Route::get('/farmers', [FarmerController::class, 'index'])->name('farmers.index');
    Route::get('/farmers/{farmer}', [FarmerController::class, 'show'])->name('farmers.show');
    Route::patch('/farmers/{farmer}/status', [FarmerController::class, 'updateStatus'])->name('farmers.status');
    Route::delete('/farmers/{farmer}', [FarmerController::class, 'destroy'])->name('farmers.destroy');

    // Enquiries
    Route::get('/enquiries', [EnquiryAdminController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{enquiry}', [EnquiryAdminController::class, 'show'])->name('enquiries.show');
    Route::patch('/enquiries/{enquiry}/status', [EnquiryAdminController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('/enquiries/{enquiry}', [EnquiryAdminController::class, 'destroy'])->name('enquiries.destroy');

    // Site Settings (text content)
    Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

    // Media (photos, backgrounds)
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    Route::delete('/media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');
    Route::post('/media/{medium}/set-hero', [MediaController::class, 'setHero'])->name('media.set-hero');

    // Products
    Route::resource('products', AdminProductController::class)->except(['show']);

    // News
    Route::resource('news', AdminNewsController::class)->except(['show']);

    // Testimonials
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

    // FAQs
    Route::resource('faqs', AdminFaqController::class)->except(['show']);

    // Crop Calendar
    Route::resource('crop-calendar', AdminCropCalendarController::class)->except(['show'])->parameters(['crop-calendar' => 'crop_calendar']);

    // Announcements (ticker)
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
});
