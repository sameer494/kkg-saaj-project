<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use App\Models\Enquiry;
use App\Models\Service;
use App\Models\Scheme;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'farmers' => Farmer::count(),
            'enquiries' => Enquiry::count(),
            'services' => Service::count(),
            'schemes' => Scheme::count(),
        ];

        $recentFarmers = Farmer::latest()->take(5)->get();
        $recentEnquiries = Enquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentFarmers', 'recentEnquiries'));
    }
}
