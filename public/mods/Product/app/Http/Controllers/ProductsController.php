<?php

namespace Modules\Product\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Modules\Core\Helpers\Hook;
use Modules\Product\Models\Product;
use Modules\Product\Models\Category;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request):Renderable
    {
        // $extraFields = Hook::run('items.form.register_fields') ?? [];
        $query = Product::with('category');

        // Filter by category if provided
        if ($request->filled('category_id')) {
            $query->byCategory($request->category_id);
        }

        // Filter by status if provided
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->inactive();
            }
        }

        // Search by name if provided
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort products
        $sortBy = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');

        if ($sortBy === 'name') {
            $query->orderByName();
        } elseif ($sortBy === 'price') {
            $query->orderByPrice($sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }
        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderByName()->get();
        
        return view('product::newitems.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $extraFields = Hook::run('items.form.register_fields') ?? [];
        $categories = Category::orderByName()->get();
        
        return view('product::newitems.create', compact('categories','extraFields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:999999.99',
            'is_active' => 'boolean',
        ]);

        // Set is_active to true if not provided (checkbox behavior)
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $product = Product::create($validated);

        // Get plugin fields from request (excluding the main fields)
        $pluginFields = $request->except(['name', 'price', 'description', 'is_active', 'category_id', '_token']);
        
        // Allow plugins to handle custom save actions
        Hook::run('items.form.save', $product, $pluginFields);

        return redirect()->route('newitems.index')->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('items::show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $extraFields = Hook::run('items.form.register_fields') ?? [];
        
        return view('items::edit', compact('product', 'extraFields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        // Set is_active to false if not provided (checkbox behavior)
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $product->update($validated);

        // Allow plugins to handle custom update actions
        Hook::run('items.form.update', $product);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}