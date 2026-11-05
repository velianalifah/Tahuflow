<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of ready-to-sell tofu products.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->get();
        $totalStock = $products->sum('stock');
        $totalVariants = $products->count();

        return view('products.index', compact('products', 'totalStock', 'totalVariants'));
    }

    /**
     * Store a newly created tofu product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:products,code',
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        Product::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_active' => true,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk tahu berhasil ditambahkan!');
    }

    /**
     * Update stock for a specific tofu product.
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:add,set',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        if ($validated['adjustment_type'] === 'add') {
            $product->stock += $validated['amount'];
        } else {
            $product->stock = $validated['amount'];
        }

        $product->save();

        return redirect()->route('products.index')->with('success', "Stok {$product->name} berhasil diperbarui!");
    }

    /**
     * Update product details (price, name, etc).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', "Data {$product->name} berhasil diperbarui!");
    }
}
