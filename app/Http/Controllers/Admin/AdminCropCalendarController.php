<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CropCalendar;
use Illuminate\Http\Request;

class AdminCropCalendarController extends Controller
{
    public function index()
    {
        $entries = CropCalendar::ordered()->paginate(20);
        return view('admin.crop-calendar.index', compact('entries'));
    }

    public function create()
    {
        return view('admin.crop-calendar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'crop_name' => 'required|string|max:255',
            'activity' => 'required|string|max:255',
            'advisory' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');

        CropCalendar::create($validated);

        return redirect()->route('admin.crop-calendar.index')->with('success', 'Calendar entry added.');
    }

    public function edit(CropCalendar $cropCalendar)
    {
        return view('admin.crop-calendar.edit', compact('cropCalendar'));
    }

    public function update(Request $request, CropCalendar $cropCalendar)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'crop_name' => 'required|string|max:255',
            'activity' => 'required|string|max:255',
            'advisory' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $cropCalendar->update($validated);

        return redirect()->route('admin.crop-calendar.index')->with('success', 'Calendar entry updated.');
    }

    public function destroy(CropCalendar $cropCalendar)
    {
        $cropCalendar->delete();
        return redirect()->route('admin.crop-calendar.index')->with('success', 'Calendar entry deleted.');
    }
}
