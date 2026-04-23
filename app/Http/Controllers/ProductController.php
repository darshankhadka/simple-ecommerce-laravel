<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Public Listing
    public function index()
    {
        $products = Product::paginate(12);
        return view('products.index', compact('products'));
    }

    // Public Detail
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Admin List
    public function adminIndex()
    {
        $products = Product::latest()->get();
        return view('admin.index', compact('products'));
    }

    // Admin Create
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image_url' => 'required|url',
            'stock' => 'required|integer',
        ]);

        Product::create($validated);
        return redirect()->route('admin.products')->with('success', 'Product created!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted!');
    }
}
