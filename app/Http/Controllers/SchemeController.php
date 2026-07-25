<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Scheme;
use Illuminate\Http\Request;

class SchemeController extends Controller
{
    public function index()
    {
        $schemes = Scheme::where('is_active', true)->latest()->get();

        return view('public.schemes', compact('schemes'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^[0-9]{10}$/',
            'village' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'crop_type' => 'nullable|string|max:255',
            'interested_services' => 'nullable|string|max:500',
            'message' => 'nullable|string|max:2000',
        ]);

        Farmer::create($validated);

        return redirect()->route('schemes')->with('success', 'Your registration has been submitted successfully! Our team will contact you soon.');
    }
}
