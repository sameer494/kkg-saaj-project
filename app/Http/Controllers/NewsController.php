<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()->latest('published_at')->paginate(9);
        $featured = News::published()->featured()->latest('published_at')->take(3)->get();

        return view('public.news', compact('news', 'featured'));
    }

    public function show($slug)
    {
        $article = News::published()->where('slug', $slug)->firstOrFail();
        $related = News::published()->where('id', '!=', $article->id)->latest('published_at')->take(3)->get();

        return view('public.news-detail', compact('article', 'related'));
    }
}
