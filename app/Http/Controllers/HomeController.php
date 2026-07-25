<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Scheme;
use App\Models\CscService;
use App\Models\News;
use App\Models\Testimonial;
use App\Models\Media;
use App\Models\Announcement;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $schemes = Scheme::where('is_active', true)
            ->orderBy('id')
            ->get();
        $news = News::published()->featured()->latest('published_at')->take(3)->get();
        $testimonials = Testimonial::active()->ordered()->take(6)->get();
        $announcements = Announcement::active()->ordered()->get();

        return view('public.home', compact('services', 'schemes', 'news', 'testimonials', 'announcements'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.services', compact('services'));
    }

    public function csc()
    {
        $cscServices = CscService::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = $cscServices->groupBy('category');

        return view('public.csc', compact('categories'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function gallery()
    {
        $media = Media::orderBy('created_at', 'desc')->paginate(24);
        return view('public.gallery', compact('media'));
    }
}
