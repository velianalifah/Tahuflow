<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display ready-to-sell tofu products and stock movement history.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->get();
        $totalStock = $products->where('is_active', true)->sum('stock');
        $totalVariants = $products->count();

        $movements = StockMovement::with('product')
            ->where('item_type', 'product')
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get();

        return view('products.index', compact('products', 'totalStock', 'totalVariants', 'movements'));
    }

    /**
     * Store a newly created tofu product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'  => 'required|string|max:30|unique:products,code',
            'name'  => 'required|string|max:150',
            'unit'  => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::create([
                'code'      => strtoupper($validated['code']),
                'name'      => $validated['name'],
                'unit'      => $validated['unit'],
                'price'     => $validated['price'],
                'stock'     => $validated['stock'],
                'is_active' => true,
            ]);

            if ((float) $validated['stock'] > 0) {
                StockMovement::create([
                    'item_type' => 'product',
                    'item_id'   => $product->id,
                    'type'      => 'in',
                    'qty'       => $validated['stock'],
                    'reference' => 'INIT-' . $product->code,
                    'date'      => Carbon::today()->toDateString(),
                    'notes'     => 'Stok awal produk baru ditambahkan Admin',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk tahu berhasil ditambahkan!');
    }

    /**
     * Update or adjust stock for a specific tofu product and log stock movement.
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:add,reduce,set',
            'amount'          => 'required|numeric|min:0',
            'notes'           => 'nullable|string|max:255',
        ]);

        $amount = (float) $validated['amount'];
        $oldStock = (float) $product->stock;

        if ($validated['adjustment_type'] === 'reduce' && $amount > $oldStock) {
            return back()->withErrors([
                'amount' => "Pengurangan melebihi stok tersedia ({$oldStock} {$product->unit}). Stok tidak boleh negatif.",
            ]);
        }

        DB::transaction(function () use ($validated, $product, $amount, $oldStock) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            $current = (float) $locked->stock;

            if ($validated['adjustment_type'] === 'add') {
                $newStock = $current + $amount;
                $diff = $amount;
                $moveType = 'in';
                $defaultNote = 'Penambahan stok hasil produksi siap jual';
            } elseif ($validated['adjustment_type'] === 'reduce') {
                $newStock = max(0, $current - $amount);
                $diff = $current - $newStock;
                $moveType = 'out';
                $defaultNote = 'Penyesuaian / pengurangan stok produk';
            } else {
                $newStock = $amount;
                $diff = abs($newStock - $current);
                $moveType = $newStock >= $current ? 'in' : 'out';
                $defaultNote = "Penyesuaian stok fisik dari {$current} menjadi {$newStock}";
            }

            $locked->stock = $newStock;
            $locked->save();

            if ($diff > 0) {
                StockMovement::create([
                    'item_type' => 'product',
                    'item_id'   => $locked->id,
                    'type'      => $moveType,
                    'qty'       => $diff,
                    'reference' => 'ADJ-' . Carbon::now()->format('YmdHis'),
                    'date'      => Carbon::today()->toDateString(),
                    'notes'     => $validated['notes'] ?: $defaultNote,
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', "Stok {$product->name} berhasil diperbarui dan tercatat di mutasi stok!");
    }

    /**
     * Update product details (name, unit, price, active status).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'unit'      => 'required|string|max:20',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update([
            'name'      => $validated['name'],
            'unit'      => $validated['unit'],
            'price'     => $validated['price'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('products.index')->with('success', "Data produk {$product->name} berhasil diperbarui!");
    }
}
