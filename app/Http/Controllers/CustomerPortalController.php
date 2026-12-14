<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Services\PaymentGatewayService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerPortalController extends Controller
{
    public function __construct(
        protected PaymentGatewayService $gateway
    ) {}

    /**
     * Pelanggan Dashboard & Katalog Produk.
     */
    public function dashboard()
    {
        Sale::syncAutomaticStatuses();

        $user = Auth::user();
        $products = Product::where('is_active', true)->orderBy('id', 'asc')->get();

        $recentOrders = Sale::with('items.product')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $activeOrdersCount = Sale::where('user_id', $user->id)
            ->whereIn('shipping_status', ['waiting', 'confirmed', 'packing', 'shipping'])
            ->count();

        $completedOrdersCount = Sale::where('user_id', $user->id)
            ->where('shipping_status', 'delivered')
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
     * Show online order form for customer.
     */
    public function orderForm()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)->orderBy('id', 'asc')->get();
        $user = Auth::user();
        $banks = PaymentGatewayService::SUPPORTED_BANKS;
        $factoryName = config('tahuflow.factory_name', 'Pabrik Tahu ADR');
        $factoryLat = (float) config('tahuflow.factory_lat', -6.9310779644242);
        $factoryLng = (float) config('tahuflow.factory_lng', 107.49279861866759);
        $isOrderOpen = Sale::isOrderOpen();
        $openHour = str_pad((string) config('tahuflow.order_open_hour', 7), 2, '0', STR_PAD_LEFT);
        $closeHour = str_pad((string) config('tahuflow.order_close_hour', 15), 2, '0', STR_PAD_LEFT);
        $orderHoursLabel = "{$openHour}:00 – {$closeHour}:00 WIB";

        return view('pelanggan.order_form', compact(
            'products',
            'user',
            'banks',
            'factoryName',
            'factoryLat',
            'factoryLng',
            'isOrderOpen',
            'orderHoursLabel'
        ));
    }

    /**
     * Store new online order with automatic stock check, deduction, stock movement log, and Sandbox VA creation.
     */
    public function placeOrder(Request $request)
    {
        if (!Sale::isOrderOpen()) {
            $openHour = str_pad((string) config('tahuflow.order_open_hour', 7), 2, '0', STR_PAD_LEFT);
            $closeHour = str_pad((string) config('tahuflow.order_close_hour', 15), 2, '0', STR_PAD_LEFT);

            return back()->withErrors([
                "Mohon maaf, open order daring hanya dibuka pukul {$openHour}:00 – {$closeHour}:00 WIB. Silakan pesan kembali besok mulai pukul {$openHour}:00 WIB.",
            ])->withInput();
        }

        $validated = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|numeric|min:1',
            'bank_code'          => 'required|in:BCA,BNI,BRI,MANDIRI',
            'delivery_address'   => 'required|string|max:500',
            'latitude'           => 'required|numeric|between:-90,90',
            'longitude'          => 'required|numeric|between:-180,180',
            'notes'              => 'nullable|string|max:255',
        ], [
            'latitude.required'  => 'Silakan tentukan pin lokasi pengiriman pada peta terlebih dahulu.',
            'longitude.required' => 'Silakan tentukan pin lokasi pengiriman pada peta terlebih dahulu.',
        ]);

        $factoryLat = (float) config('tahuflow.factory_lat', -6.9310779644242);
        $factoryLng = (float) config('tahuflow.factory_lng', 107.49279861866759);
        $distanceKm = Sale::calculateDistanceKm(
            $factoryLat,
            $factoryLng,
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        $user = Auth::user();

        $customer = $user->customer;
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'phone'   => $user->phone,
                'address' => $validated['delivery_address'],
            ]);
        }

        // Merge duplicate product rows if customer picked the same product twice
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $pid = (int) $item['product_id'];
            $qty = (float) $item['qty'];
            $groupedItems[$pid] = ($groupedItems[$pid] ?? 0) + $qty;
        }

        try {
            $sale = DB::transaction(function () use ($groupedItems, $validated, $user, $customer, $distanceKm) {
                $date = Carbon::today();
                $dateStr = $date->format('Ymd');
                $countToday = Sale::whereDate('date', $date)->count() + 1;
                $invoiceNo = 'INV-' . $dateStr . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT) . '-' . rand(10, 99);

                $total = 0;
                $itemsData = [];

                foreach ($groupedItems as $productId => $qty) {
                    $product = Product::where('is_active', true)->lockForUpdate()->findOrFail($productId);

                    if ((float) $product->stock < $qty) {
                        throw new \RuntimeException("Mohon maaf, stok {$product->name} tersisa {$product->stock} {$product->unit}.");
                    }

                    $subtotal = (float) $product->price * $qty;
                    $total += $subtotal;

                    $product->decrement('stock', $qty);

                    $itemsData[] = [
                        'product'  => $product,
                        'qty'      => $qty,
                        'price'    => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $sale = Sale::create([
                    'invoice_no'       => $invoiceNo,
                    'date'             => $date,
                    'customer_id'      => $customer->id,
                    'user_id'          => $user->id,
                    'type'             => 'online',
                    'total'            => $total,
                    'paid_amount'      => 0,
                    'status'           => 'pending',
                    'payment_status'   => 'unpaid',
                    'shipping_status'  => 'waiting',
                    'delivery_address' => $validated['delivery_address'],
                    'latitude'         => (float) $validated['latitude'],
                    'longitude'        => (float) $validated['longitude'],
                    'distance_km'      => $distanceKm,
                    'notes'            => $validated['notes'] ?? 'Pesanan Daring Pelanggan',
                ]);

                foreach ($itemsData as $data) {
                    SaleItem::create([
                        'sale_id'    => $sale->id,
                        'product_id' => $data['product']->id,
                        'qty'        => $data['qty'],
                        'price'      => $data['price'],
                        'subtotal'   => $data['subtotal'],
                    ]);

                    StockMovement::create([
                        'item_type' => 'product',
                        'item_id'   => $data['product']->id,
                        'type'      => 'out',
                        'qty'       => $data['qty'],
                        'reference' => $invoiceNo,
                        'date'      => $date->toDateString(),
                        'notes'     => "Pesanan daring pelanggan ({$user->name})",
                    ]);
                }

                $this->gateway->createBankTransfer($sale, $validated['bank_code']);

                return $sale;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }

        return redirect()->route('pelanggan.payment', $sale->id)
            ->with('success', "Pesanan {$sale->invoice_no} berhasil dibuat! Silakan selesaikan pembayaran Transfer Bank.");
    }

    /**
     * Show Sandbox Bank Transfer Payment Gateway page for an order.
     */
    public function paymentPage(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembayaran tidak diizinkan.');
        }

        $sale->load(['items.product', 'payments']);
        $banks = PaymentGatewayService::SUPPORTED_BANKS;

        return view('pelanggan.payment', compact('sale', 'banks'));
    }

    /**
     * Trigger Sandbox payment callback with valid HMAC signature.
     */
    public function simulatePayment(Request $request, Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'action' => 'required|in:settlement,failed',
        ]);

        if (!$sale->payment_gateway_ref) {
            $this->gateway->createBankTransfer($sale, $sale->bank_code ?: 'BCA');
            $sale->refresh();
        }

        $status = $validated['action'];
        $signature = $this->gateway->generateSignature(
            $sale->payment_gateway_ref,
            $sale->invoice_no,
            (float) $sale->total,
            $status
        );

        $result = $this->gateway->handleWebhook([
            'gateway_reference' => $sale->payment_gateway_ref,
            'invoice_no'        => $sale->invoice_no,
            'status'            => $status,
            'signature'         => $signature,
        ]);

        if (!$result['ok']) {
            return back()->withErrors([$result['message']]);
        }

        return redirect()->route('pelanggan.orders')
            ->with('success', $status === 'settlement'
                ? "Pembayaran Transfer Bank untuk {$sale->invoice_no} berhasil diverifikasi! Pesanan menunggu konfirmasi Admin."
                : "Simulasi pembayaran {$sale->invoice_no} ditandai gagal.");
    }

    /**
     * Customer orders list & delivery tracking.
     */
    public function myOrders()
    {
        Sale::syncAutomaticStatuses();

        $user = Auth::user();
        $orders = Sale::with(['items.product'])
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('pelanggan.my_orders', compact('orders'));
    }

    /**
     * Allow customer to cancel order while still waiting confirmation, restoring stock automatically.
     */
    public function cancelOrder(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembatalan tidak diizinkan.');
        }

        if ($sale->shipping_status !== 'waiting') {
            return back()->withErrors(['Pesanan yang sudah dikonfirmasi/diproses Admin tidak dapat dibatalkan.']);
        }

        DB::transaction(function () use ($sale) {
            $locked = Sale::with('items')->lockForUpdate()->findOrFail($sale->id);

            foreach ($locked->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->qty);

                    StockMovement::create([
                        'item_type' => 'product',
                        'item_id'   => $product->id,
                        'type'      => 'in',
                        'qty'       => $item->qty,
                        'reference' => 'CANCEL-' . $locked->invoice_no,
                        'date'      => Carbon::today()->toDateString(),
                        'notes'     => 'Pengembalian stok otomatis (pesanan dibatalkan Pelanggan)',
                    ]);
                }
            }

            $locked->update([
                'shipping_status' => 'cancelled',
                'status'          => 'cancelled',
            ]);
        });

        return back()->with('success', "Pesanan {$sale->invoice_no} berhasil dibatalkan dan stok produk telah dikembalikan.");
    }

    /**
     * Customer view HTML invoice.
     */
    public function invoice(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses invoice tidak diizinkan.');
        }

        $sale->load(['customer', 'items.product', 'payments']);
        return view('pelanggan.invoice', compact('sale'));
    }

    /**
     * Customer download official PDF invoice via DomPDF.
     */
    public function invoicePdf(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses invoice tidak diizinkan.');
        }

        $sale->load(['customer', 'items.product', 'payments']);

        $pdf = Pdf::loadView('sales.invoice_pdf', compact('sale'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice_' . $sale->invoice_no . '.pdf');
    }
}
