<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerPortalController extends Controller
{
    /**
     * Pelanggan Dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $products = Product::where('is_active', true)->orderBy('name', 'asc')->get();

        // Recent orders by this customer
        $recentOrders = Sale::with('items.product')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $activeOrdersCount = Sale::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        $completedOrdersCount = Sale::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('pelanggan.dashboard', compact(
            'products',
            'recentOrders',
            'activeOrdersCount',
            'completedOrdersCount',
            'user'
        ));
    }

    /**
     * Show order form for customer.
     */
    public function orderForm()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)->get();
        $user = Auth::user();

        return view('pelanggan.order_form', compact('products', 'user'));
    }

    /**
     * Store new online order placed by customer.
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
            'delivery_address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        // Ensure customer record exists
        $customer = $user->customer;
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $validated['delivery_address'],
            ]);
        }

        return DB::transaction(function () use ($validated, $user, $customer) {
            $date = Carbon::today();
            $dateStr = $date->format('Ymd');
            $countToday = Sale::whereDate('date', $date)->count() + 1;
            $invoiceNo = 'INV-' . $dateStr . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

            $total = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    return back()->withErrors(["Mohon maaf, stok {$product->name} tersisa {$product->stock} {$product->unit}."]);
                }

                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                // Deduct stock upon ordering
                $product->decrement('stock', $item['qty']);

                $itemsData[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'date' => $date,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'type' => 'online',
                'total' => $total,
                'paid_amount' => $total,
                'status' => 'pending', // Menunggu Konfirmasi Admin
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? 'Pesanan Online Pelanggan',
            ]);

            foreach ($itemsData as $data) {
                $data['sale_id'] = $sale->id;
                SaleItem::create($data);
            }

            return redirect()->route('pelanggan.orders')->with('success', "Pesanan Anda berhasil dikirim dengan No. Invoice {$invoiceNo}! Tim pabrik akan segera memproses.");
        });
    }

    /**
     * Customer orders list (Pantau status pembelian).
     */
    public function myOrders()
    {
        $user = Auth::user();
        $orders = Sale::with(['items.product'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('pelanggan.my_orders', compact('orders'));
    }

    /**
     * Customer view invoice.
     */
    public function invoice(Sale $sale)
    {
        // Check ownership
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses invoice tidak diizinkan.');
        }

        $sale->load(['customer', 'items.product']);
        return view('pelanggan.invoice', compact('sale'));
    }
}

