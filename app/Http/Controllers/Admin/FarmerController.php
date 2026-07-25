<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index()
    {
        $farmers = Farmer::latest()->paginate(15);
        return view('admin.farmers.index', compact('farmers'));
    }

    public function show(Farmer $farmer)
    {
        return view('admin.farmers.show', compact('farmer'));
    }

    public function updateStatus(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,registered',
        ]);

        $farmer->update($validated);

        return redirect()->back()->with('success', 'Farmer status updated.');
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();
        return redirect()->route('admin.farmers.index')->with('success', 'Farmer registration deleted.');
    }
}
