<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    private $categories = [
        'seeds'      => 'Seeds',
        'fertilizers'=> 'Fertilizers',
        'pesticides' => 'Pesticides',
        'farm_tools' => 'Farm Tools & Sprayers',
        'animal_feed'=> 'Animal Feed',
    ];

    public function index()
    {
        $products = Product::orderBy('sort_order')->orderBy('name')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:seeds,fertilizers,pesticides,farm_tools,animal_feed',
            'description' => 'nullable|string',
            'in_stock'    => 'boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['in_stock']  = $request->has('in_stock');
        $validated['is_active'] = $request->has('is_active');

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', ['product' => $product, 'categories' => $this->categories]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:seeds,fertilizers,pesticides,farm_tools,animal_feed',
            'description' => 'nullable|string',
            'in_stock'    => 'boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['in_stock']  = $request->has('in_stock');
        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
