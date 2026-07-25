<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::active()->ordered()->get();
        $categories = $faqs->pluck('category')->unique();

        return view('public.faq', compact('faqs', 'categories'));
    }
}
