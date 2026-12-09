<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public const ALLOWED_NAMES = ['Tahu Putih', 'Tahu Kuning'];
    public const ALLOWED_UNITS = ['pack', 'papan'];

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
            ->limit(15)
            ->get();

        $allowedNames = self::ALLOWED_NAMES;
        $allowedUnits = self::ALLOWED_UNITS;

        return view('products.index', compact(
            'products',
            'totalStock',
            'totalVariants',
            'movements',
            'allowedNames',
            'allowedUnits'
        ));
    }

    /**
     * Store a newly created tofu product (without manual code or initial stock input).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|in:Tahu Putih,Tahu Kuning',
            'unit'  => 'required|in:pack,papan',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ], [
            'name.in' => 'Pilihan produk tahu hanya Tahu Putih atau Tahu Kuning.',
            'unit.in' => 'Satuan jual hanya boleh Pack atau Papan.',
        ]);

        $exists = Product::where('name', $validated['name'])
            ->where('unit', $validated['unit'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'name' => "{$validated['name']} dengan satuan {$validated['unit']} sudah terdaftar. Gunakan menu aksi untuk Edit atau Update.",
            ])->withInput();
        }

        $generatedCode = 'TF-' . strtoupper(Str::random(6));
        $initialStock = (float) $validated['stock'];

        DB::transaction(function () use ($generatedCode, $validated, $initialStock) {
            $product = Product::create([
                'code'      => $generatedCode,
                'name'      => $validated['name'],
                'unit'      => $validated['unit'],
                'price'     => $validated['price'],
                'stock'     => $initialStock,
                'is_active' => true,
            ]);

            if ($initialStock > 0) {
                StockMovement::create([
                    'item_type' => 'product',
                    'item_id'   => $product->id,
                    'type'      => 'in',
                    'qty'       => $initialStock,
                    'reference' => 'INIT-' . Carbon::now()->format('YmdHis'),
                    'date'      => Carbon::today()->toDateString(),
                    'notes'     => 'Penambahan stok awal produk baru',
                ]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', "{$validated['name']} (" . ucfirst($validated['unit']) . ") berhasil ditambahkan dengan stok {$initialStock} {$validated['unit']}!");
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

        DB::transaction(function () use ($validated, $product, $amount) {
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
                $defaultNote = 'Pengurangan stok tahu rusak / tidak bisa dijual';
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

        return redirect()->route('products.index')->with('success', "Stok {$product->name} ({$product->unit}) berhasil diperbarui dan tercatat di mutasi stok!");
    }

    /**
     * Update product details (name, unit, price, active status).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'      => 'required|in:Tahu Putih,Tahu Kuning',
            'unit'      => 'required|in:pack,papan',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $duplicate = Product::where('name', $validated['name'])
            ->where('unit', $validated['unit'])
            ->where('id', '!=', $product->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'name' => "{$validated['name']} dengan satuan {$validated['unit']} sudah ada.",
            ]);
        }

        $product->update([
            'name'      => $validated['name'],
            'unit'      => $validated['unit'],
            'price'     => $validated['price'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('products.index')->with('success', "Data produk {$product->name} ({$product->unit}) berhasil diperbarui!");
    }

    /**
     * Delete a product if it has no associated sales transactions.
     */
    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists()) {
            return back()->withErrors([
                'product' => "Produk {$product->name} ({$product->unit}) memiliki riwayat transaksi sehingga tidak bisa dihapus. Nonaktifkan saja lewat tombol Edit.",
            ]);
        }

        DB::transaction(function () use ($product) {
            StockMovement::where('item_type', 'product')
                ->where('item_id', $product->id)
                ->delete();

            $product->delete();
        });

        return redirect()->route('products.index')->with('success', "Produk {$product->name} ({$product->unit}) berhasil dihapus.");
    }
}
