<?php

namespace App\Http\Controllers;

use App\Models\CropCalendar;
use Illuminate\Http\Request;

class CropCalendarController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', date('n')); // current month default

        $entries = CropCalendar::active()->ordered()->get();

        // Group by month
        $byMonth = [];
        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];

        for ($m = 1; $m <= 12; $m++) {
            $byMonth[$m] = $entries->where('month', $m);
        }

        $currentMonthEntries = $byMonth[$selectedMonth] ?? collect();

        return view('public.crop-calendar', compact('byMonth', 'monthNames', 'selectedMonth', 'currentMonthEntries'));
    }
}
