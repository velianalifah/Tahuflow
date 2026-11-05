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

class SaleController extends Controller
{
    /**
     * Display a listing of sales transactions (online & offline).
     */
    public function index(Request $request)
    {
        $type = $request->query('type');
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Sale::with(['customer', 'items.product', 'user'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        if ($type && in_array($type, ['online', 'offline'])) {
            $query->where('type', $type);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $sales = $query->paginate(15)->withQueryString();

        // Summary counts
        $totalSalesCount = Sale::count();
        $onlineOrdersCount = Sale::where('type', 'online')->count();
        $pendingOrdersCount = Sale::where('status', 'pending')->count();
        $offlineSalesCount = Sale::where('type', 'offline')->count();

        return view('sales.index', compact(
            'sales',
            'type',
            'status',
            'search',
            'totalSalesCount',
            'onlineOrdersCount',
            'pendingOrdersCount',
            'offlineSalesCount'
        ));
    }

    /**
     * Show form for creating a new sales transaction (Kasir / Pembeli Langsung).
     */
    public function create()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)->get();
        $customers = Customer::orderBy('name', 'asc')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    /**
     * Store newly created sale by Admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:150',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $customerId = $validated['customer_id'] ?? null;

            // If new customer name given directly
            if (!$customerId && !empty($validated['customer_name'])) {
                $customer = Customer::create([
                    'name' => $validated['customer_name'],
                ]);
                $customerId = $customer->id;
            }

            // Generate Invoice No
            $dateStr = Carbon::parse($validated['date'])->format('Ymd');
            $countToday = Sale::whereDate('date', $validated['date'])->count() + 1;
            $invoiceNo = 'INV-' . $dateStr . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

            // Calculate total and prepare items
            $total = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                // Reduce stock
                if ($product->stock < $item['qty']) {
                    return back()->withErrors(["Stok {$product->name} tidak mencukupi (Tersisa: {$product->stock})!"]);
                }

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
                'date' => $validated['date'],
                'customer_id' => $customerId,
                'user_id' => Auth::id(),
                'type' => 'offline',
                'total' => $total,
                'paid_amount' => $total,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? 'Transaksi Kasir / Offline',
            ]);

            foreach ($itemsData as $data) {
                $data['sale_id'] = $sale->id;
                SaleItem::create($data);
            }

            return redirect()->route('sales.index')->with('success', "Transaksi {$invoiceNo} berhasil diproses!");
        });
    }

    /**
     * Update order status (pending, processing, completed, cancelled).
     */
    public function updateStatus(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $oldStatus = $sale->status;
        $newStatus = $validated['status'];

        // If cancelling order, restore stock
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            foreach ($sale->items as $item) {
                $item->product->increment('stock', $item->qty);
            }
        }

        $sale->status = $newStatus;
        $sale->save();

        return back()->with('success', "Status pesanan {$sale->invoice_no} diubah menjadi: " . strtoupper($newStatus));
    }

    /**
     * Display printable invoice for a sale.
     */
    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'user']);
        return view('sales.invoice', compact('sale'));
    }
}
