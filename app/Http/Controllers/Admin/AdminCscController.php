<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CscService;
use Illuminate\Http\Request;

class AdminCscController extends Controller
{
    public function index()
    {
        $services = CscService::orderBy('sort_order')->paginate(15);
        return view('admin.csc.index', compact('services'));
    }

    public function create()
    {
        return view('admin.csc.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'required|string',
            'items' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'bi-gear';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        CscService::create($validated);

        return redirect()->route('admin.csc.index')->with('success', 'CSC service created successfully.');
    }

    public function edit(CscService $csc)
    {
        return view('admin.csc.edit', compact('csc'));
    }

    public function update(Request $request, CscService $csc)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'required|string',
            'items' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'bi-gear';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', false);

        $csc->update($validated);

        return redirect()->route('admin.csc.index')->with('success', 'CSC service updated successfully.');
    }

    public function destroy(CscService $csc)
    {
        $csc->delete();
        return redirect()->route('admin.csc.index')->with('success', 'CSC service deleted successfully.');
    }
}
