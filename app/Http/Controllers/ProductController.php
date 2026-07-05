<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search by product name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by badge
        if ($request->filled('badge')) {
            $query->where('badge', $request->badge);
        }

        // Sort by newest and paginate (10 per page)
        $products = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        
        $badges = ['NEW', 'SALE', 'HOT', '24H'];

        return view('products.index', compact('products', 'badges'));
    }

    /**
     * AJAX search endpoint for products.
     */
    public function search(Request $request)
    {
        $query = Product::query();

        // Search by product name (case-insensitive partial match)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by badge
        if ($request->filled('badge')) {
            $query->where('badge', $request->badge);
        }

        // Sort by newest
        $query->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            // While searching, hide pagination and show all matching products
            $products = $query->get();
            $count = $products->count();
        } else {
            // Preserve pagination when no search is active
            $products = $query->paginate(10)->withQueryString();
            $count = $products->total();
        }

        $html = view('products.partials.grid', compact('products'))->render();

        return response()->json([
            'html' => $html,
            'count' => $count,
        ]);
    }

    /**
     * Live search endpoint returning JSON list of products.
     */
    public function liveSearch(Request $request)
    {
        $search = $request->input('search');

        if (empty($search)) {
            return response()->json([]);
        }

        $products = Product::where('name', 'like', '%' . $search . '%')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $formatted = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'badge' => $product->badge,
                'regular_price' => number_format($product->regular_price, 2) . ' €',
                'discounted_price' => number_format($product->discounted_price, 2) . ' €',
                'discount_percentage' => $product->discount_percentage,
                'image_url' => $product->image_path ? asset('storage/' . $product->image_path) : null,
                'url' => route('products.show', $product),
            ];
        });

        return response()->json($formatted);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $badges = ['NEW', 'SALE', 'HOT', '24H'];
        return view('products.create', compact('badges'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'badge' => 'nullable|string|in:NEW,SALE,HOT,24H',
            'regular_price' => 'required|numeric|min:0',
            'discount_percentage' => 'required|integer|min:0|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Product name is required.',
            'regular_price.required' => 'Regular price is required.',
            'regular_price.numeric' => 'Regular price must be a valid number.',
            'regular_price.min' => 'Regular price cannot be negative.',
            'discount_percentage.required' => 'Discount percentage is required.',
            'discount_percentage.integer' => 'Discount percentage must be an integer.',
            'discount_percentage.min' => 'Discount percentage must be at least 0.',
            'discount_percentage.max' => 'Discount percentage cannot exceed 100.',
            'image.required' => 'An image is required.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be in JPG, JPEG, PNG, or WEBP format.',
            'image.max' => 'The image size may not exceed 2MB (2048 KB).',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image_path'] = $imagePath;
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Load 4 related products (same badge, excluding current)
        $related = Product::where('id', '!=', $product->id)
            ->when($product->badge, fn($q) => $q->where('badge', $product->badge))
            ->latest()
            ->limit(4)
            ->get();

        // Fallback: if fewer than 4, fill from any product
        if ($related->count() < 4) {
            $extra = Product::where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->latest()
                ->limit(4 - $related->count())
                ->get();
            $related = $related->merge($extra);
        }

        return view('products.show', compact('product', 'related'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $badges = ['NEW', 'SALE', 'HOT', '24H'];
        return view('products.edit', compact('product', 'badges'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'badge' => 'nullable|string|in:NEW,SALE,HOT,24H',
            'regular_price' => 'required|numeric|min:0',
            'discount_percentage' => 'required|integer|min:0|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Product name is required.',
            'regular_price.required' => 'Regular price is required.',
            'regular_price.numeric' => 'Regular price must be a valid number.',
            'regular_price.min' => 'Regular price cannot be negative.',
            'discount_percentage.required' => 'Discount percentage is required.',
            'discount_percentage.integer' => 'Discount percentage must be an integer.',
            'discount_percentage.min' => 'Discount percentage must be at least 0.',
            'discount_percentage.max' => 'Discount percentage cannot exceed 100.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be in JPG, JPEG, PNG, or WEBP format.',
            'image.max' => 'The image size may not exceed 2MB (2048 KB).',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image_path'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete the associated image from storage
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
