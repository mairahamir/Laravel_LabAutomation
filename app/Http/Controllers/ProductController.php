<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Advanced search filters
        if ($request->filled('product_id')) {
            $query->where('product_id', 'like', '%' . $request->product_id . '%');
        }

        if ($request->filled('product_code')) {
            $query->where('product_code', 'like', '%' . $request->product_code . '%');
        }

        if ($request->filled('product_type')) {
            $query->where('product_type', 'like', '%' . $request->product_type . '%');
        }

        if ($request->filled('revision')) {
            $query->where('revision', $request->revision);
        }

        $products = $query->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'nullable|string|max:50',
            'product_type' => 'required|string|max:255',
            'revision'     => 'required|integer',
            'description'  => 'nullable|string',
        ]);

        // Auto-generate unique 10-digit Product ID
        do {
            $productId = str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (Product::where('product_id', $productId)->exists());

        $validated['product_id'] = $productId;

        $product = Product::create($validated);

        return redirect()->route('admin.products.show', $product->id)
                         ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with('testings')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_code' => 'nullable|string|max:50',
            'product_type' => 'required|string|max:255',
            'revision'     => 'required|integer',
            'description'  => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Prevent delete if product has related testings
        if ($product->testings()->exists()) {
            return redirect()->route('admin.products.index')
                             ->with('error', 'Cannot delete product with related testings.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted successfully.');
    }
}
