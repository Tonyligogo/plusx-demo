<?php

namespace Modules\Product\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Modules\Product\Models\Product;
use Modules\Product\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Renderable
    {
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

        return view('product::products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Renderable
    {
        $categories = Category::orderByName()->get();
        
        return view('product::products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:999999.99',
            'is_active' => 'boolean',
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $validated['is_active'] ?? true;

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): Renderable
    {
        $product->load('category');
        
        return view('product::products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): Renderable
    {
        $categories = Category::orderByName()->get();
        
        return view('product::products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:999999.99',
            'is_active' => 'boolean',
        ]);

        // Handle checkbox not being sent when unchecked
        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Toggle product active status.
     */
    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->is_active = !$product->is_active;
        $product->save();

        $status = $product->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->back()
            ->with('success', "Product {$status} successfully.");
    }

    /**
     * Purchase a product (integrate with journal module).
     */
    public function purchase(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $totalAmount = $product->price * $validated['quantity'];

        // Here you would integrate with your Journal module
        // For example:
        // Journal::create([
        //     'description' => "Purchase of {$validated['quantity']} x {$product->name}",
        //     'amount' => $totalAmount,
        //     'type' => 'expense', // or however your journal module handles this
        //     'reference_type' => 'product_purchase',
        //     'reference_id' => $product->id,
        //     'notes' => $validated['notes'],
        // ]);

        // For now, we'll just redirect with success message
        return redirect()
            ->back()
            ->with('success', "Successfully purchased {$validated['quantity']} x {$product->name} for " . number_format($totalAmount, 2));
    }

    /**
     * Show purchase form for a product.
     */
    public function showPurchaseForm(Product $product): Renderable
    {
        return view('product::products.purchase', compact('product'));
    }
}