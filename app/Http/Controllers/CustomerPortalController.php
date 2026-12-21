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
     * Pelanggan Dashboard: greeting, real order summaries, and customer account info.
     */
    public function dashboard()
    {
        Sale::syncAutomaticStatuses();

        $user = Auth::user();
        $ordersBase = Sale::where('user_id', $user->id);

        $totalOrdersCount = (clone $ordersBase)->count();

        $waitingConfirmationCount = (clone $ordersBase)
            ->where('shipping_status', 'waiting')
            ->count();

        $waitingPaymentCount = (clone $ordersBase)
            ->whereIn('payment_status', ['unpaid', 'failed', 'expired'])
            ->whereNotIn('shipping_status', ['cancelled', 'rejected'])
            ->count();

        $processingOrShippingCount = (clone $ordersBase)
            ->where(function ($q) {
                $q->where('shipping_status', 'shipping')
                    ->orWhere(function ($sub) {
                        $sub->whereIn('shipping_status', ['confirmed', 'packing'])
                            ->where('payment_status', 'paid');
                    });
            })
            ->count();

        $completedOrdersCount = (clone $ordersBase)
            ->where('shipping_status', 'delivered')
            ->count();

        $cancelledOrRejectedCount = (clone $ordersBase)
            ->whereIn('shipping_status', ['cancelled', 'rejected'])
            ->count();

        $totalSpent = (float) (clone $ordersBase)
            ->where('payment_status', 'paid')
            ->whereNotIn('shipping_status', ['cancelled', 'rejected'])
            ->sum('total');

        $latestOrder = Sale::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $recentOrders = Sale::where('user_id', $user->id)
            ->with('items.product')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();

        $isOrderOpen = Sale::isOrderOpen();
        $openHour = str_pad((string) config('tahuflow.order_open_hour', 7), 2, '0', STR_PAD_LEFT);
        $closeHour = str_pad((string) config('tahuflow.order_close_hour', 16), 2, '0', STR_PAD_LEFT);
        $orderHoursLabel = "{$openHour}:00 – {$closeHour}:00 WIB";

        return view('pelanggan.dashboard', compact(
            'user',
            'totalOrdersCount',
            'waitingConfirmationCount',
            'waitingPaymentCount',
            'processingOrShippingCount',
            'completedOrdersCount',
            'cancelledOrRejectedCount',
            'totalSpent',
            'latestOrder',
            'recentOrders',
            'isOrderOpen',
            'orderHoursLabel'
        ));
    }

    /**
     * UC-07: Katalog Produk Aktif Pelanggan.
     */
    public function catalog(Request $request)
    {
        $jenis = $request->query('jenis');
        $search = trim((string) $request->query('search', ''));

        $query = Product::where('is_active', true)->orderBy('id', 'asc');

        if (in_array($jenis, ['Tahu Putih', 'Tahu Kuning'], true)) {
            $query->where('name', 'like', "%{$jenis}%");
        }

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->get();

        return view('pelanggan.catalog', compact('products', 'jenis', 'search'));
    }

    /**
     * UC-11: Show online order form for customer.
     */
    public function orderForm(Request $request)
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('id', 'asc')
            ->get();

        $selectedProductId = (int) $request->query('product_id', 0);
        $user = Auth::user();
        $banks = PaymentGatewayService::SUPPORTED_BANKS;
        $factoryName = config('tahuflow.factory_name', 'Pabrik Tahu ADR');
        $factoryLat = (float) config('tahuflow.factory_lat', -6.9310779644242);
        $factoryLng = (float) config('tahuflow.factory_lng', 107.49279861866759);
        $isOrderOpen = Sale::isOrderOpen();
        $openHour = str_pad((string) config('tahuflow.order_open_hour', 7), 2, '0', STR_PAD_LEFT);
        $closeHour = str_pad((string) config('tahuflow.order_close_hour', 16), 2, '0', STR_PAD_LEFT);
        $orderHoursLabel = "{$openHour}:00 – {$closeHour}:00 WIB";
        $defaultNeededDate = Carbon::now('Asia/Jakarta')->toDateString();

        return view('pelanggan.order_form', compact(
            'products',
            'selectedProductId',
            'user',
            'banks',
            'factoryName',
            'factoryLat',
            'factoryLng',
            'isOrderOpen',
            'orderHoursLabel',
            'defaultNeededDate'
        ));
    }

    /**
     * UC-11: Store new online order with backend stock validation, transaction lock, needed date, and pickup method.
     */
    public function placeOrder(Request $request)
    {
        if (!Sale::isOrderOpen()) {
            $openHour = str_pad((string) config('tahuflow.order_open_hour', 7), 2, '0', STR_PAD_LEFT);
            $closeHour = str_pad((string) config('tahuflow.order_close_hour', 16), 2, '0', STR_PAD_LEFT);

            return back()->withErrors([
                "Mohon maaf, open order daring hanya dibuka pukul {$openHour}:00 – {$closeHour}:00 WIB. Silakan pesan kembali besok mulai pukul {$openHour}:00 WIB.",
            ])->withInput();
        }

        $todayJakarta = Carbon::now('Asia/Jakarta')->toDateString();

        $validated = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|numeric|min:1',
            'needed_date'        => "required|date|after_or_equal:{$todayJakarta}",
            'pickup_method'      => 'required|in:pickup,delivery',
            'delivery_address'   => 'required_if:pickup_method,delivery|nullable|string|max:500',
            'latitude'           => 'required_if:pickup_method,delivery|nullable|numeric|between:-90,90',
            'longitude'          => 'required_if:pickup_method,delivery|nullable|numeric|between:-180,180',
            'bank_code'          => 'required|in:BCA,BNI,BRI,MANDIRI',
            'notes'              => 'nullable|string|max:255',
        ], [
            'items.required'               => 'Pilih minimal 1 produk tahu untuk dipesan.',
            'items.*.product_id.required'  => 'Produk tahu wajib dipilih.',
            'items.*.product_id.exists'    => 'Produk yang dipilih tidak ditemukan.',
            'items.*.qty.required'         => 'Jumlah pembelian wajib diisi.',
            'items.*.qty.min'              => 'Jumlah pembelian minimal 1.',
            'needed_date.required'         => 'Tanggal kebutuhan wajib diisi.',
            'needed_date.after_or_equal'   => 'Tanggal kebutuhan tidak boleh sebelum hari ini.',
            'pickup_method.required'       => 'Metode pengambilan wajib dipilih.',
            'pickup_method.in'             => 'Metode pengambilan harus Ambil Sendiri atau Diantar.',
            'delivery_address.required_if' => 'Alamat lengkap pengiriman wajib diisi untuk metode Diantar.',
            'latitude.required_if'         => 'Silakan tentukan pin lokasi pengiriman pada peta terlebih dahulu.',
            'longitude.required_if'        => 'Silakan tentukan pin lokasi pengiriman pada peta terlebih dahulu.',
            'bank_code.required'           => 'Pilih bank pembayaran Virtual Account terlebih dahulu.',
            'bank_code.in'                 => 'Bank pembayaran yang dipilih tidak didukung.',
        ]);

        $isPickup = $validated['pickup_method'] === 'pickup';
        $factoryLat = (float) config('tahuflow.factory_lat', -6.9310779644242);
        $factoryLng = (float) config('tahuflow.factory_lng', 107.49279861866759);

        $distanceKm = 0.0;
        $latitude = null;
        $longitude = null;
        $deliveryAddress = 'Ambil Sendiri di ' . config('tahuflow.factory_name', 'Pabrik Tahu ADR');

        if (!$isPickup) {
            $latitude = (float) $validated['latitude'];
            $longitude = (float) $validated['longitude'];
            $deliveryAddress = trim((string) $validated['delivery_address']);
            $distanceKm = Sale::calculateDistanceKm($factoryLat, $factoryLng, $latitude, $longitude);
        }

        $user = Auth::user();

        $customer = $user->customer;
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'phone'   => $user->phone,
                'address' => $isPickup ? ($user->address ?: $deliveryAddress) : $deliveryAddress,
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
            $sale = DB::transaction(function () use ($groupedItems, $validated, $user, $customer, $distanceKm, $latitude, $longitude, $deliveryAddress) {
                $date = Carbon::today();
                $dateStr = $date->format('Ymd');
                $countToday = Sale::whereDate('date', $date)->count() + 1;
                $invoiceNo = 'INV-' . $dateStr . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT) . '-' . rand(10, 99);

                $total = 0;
                $itemsData = [];

                foreach ($groupedItems as $productId => $qty) {
                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if (!$product->is_active) {
                        throw new \RuntimeException("Produk {$product->name} sedang tidak aktif dan tidak dapat dipesan.");
                    }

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
                    'needed_date'      => $validated['needed_date'],
                    'customer_id'      => $customer->id,
                    'user_id'          => $user->id,
                    'type'             => 'online',
                    'pickup_method'    => $validated['pickup_method'],
                    'total'            => $total,
                    'paid_amount'      => 0,
                    'status'           => 'pending',
                    'payment_status'   => 'unpaid',
                    'bank_code'        => $validated['bank_code'],
                    'shipping_status'  => 'waiting',
                    'stock_restored'   => false,
                    'delivery_address' => $deliveryAddress,
                    'latitude'         => $latitude,
                    'longitude'        => $longitude,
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

                return $sale;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }

        return redirect()->route('pelanggan.orderDetail', $sale->id)
            ->with('success', "Pesanan {$sale->invoice_no} berhasil dibuat dengan status Menunggu Konfirmasi Admin.");
    }

    /**
     * Customer orders list.
     */
    public function myOrders()
    {
        Sale::syncAutomaticStatuses();

        $user = Auth::user();
        $orders = Sale::with(['items.product'])
            ->where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('pelanggan.my_orders', compact('orders'));
    }

    /**
     * UC-18 & Detail Pesanan: Show single order detail, payment trigger, cancel action, and chronological tracking.
     */
    public function orderDetail(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke detail pesanan ini.');
        }

        Sale::syncAutomaticStatuses();
        $sale->refresh();
        $this->autoSyncMidtransIfPending($sale);
        $sale->load(['customer', 'items.product', 'payments']);

        $banks = PaymentGatewayService::SUPPORTED_BANKS;
        $statusHistory = $sale->status_history;

        return view('pelanggan.order_detail', compact('sale', 'banks', 'statusHistory'));
    }

    /**
     * UC-18: Dedicated delivery & shipment tracking page for customer's own order.
     */
    public function trackShipping(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pelacakan pesanan ini.');
        }

        $tracking = $this->buildTrackingPayload($sale);
        $factoryName = config('tahuflow.factory_name', 'Pabrik Tahu ADR');
        $factoryLat = (float) config('tahuflow.factory_lat', -6.9310779644242);
        $factoryLng = (float) config('tahuflow.factory_lng', 107.49279861866759);

        return view('pelanggan.track', [
            'sale'              => $tracking['sale'],
            'deliveryStage'     => $tracking['delivery_stage'],
            'isTerminalBad'     => $tracking['is_terminal_bad'],
            'timelineSteps'     => $tracking['timeline_steps'],
            'activeTimelineKey' => $tracking['active_timeline_key'],
            'etaDisplay'        => $tracking['eta_display'],
            'etaIso'            => $tracking['eta_iso'],
            'factoryName'       => $factoryName,
            'factoryLat'        => $factoryLat,
            'factoryLng'        => $factoryLng,
        ]);
    }

    /**
     * UC-18: Real-time JSON endpoint for live delivery tracking polling.
     */
    public function trackStatusJson(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pelacakan pesanan ini.');
        }

        $tracking = $this->buildTrackingPayload($sale);
        $freshSale = $tracking['sale'];

        return response()->json([
            'shipping_status'     => $freshSale->shipping_status ?: 'waiting',
            'status_label'        => $freshSale->customer_shipping_label,
            'status_badge_class'  => $freshSale->customer_shipping_badge_class,
            'payment_status'      => $freshSale->payment_status ?: 'unpaid',
            'delivery_stage'      => $tracking['delivery_stage'],
            'is_terminal_bad'     => $tracking['is_terminal_bad'],
            'is_pickup'           => $freshSale->is_pickup,
            'eta_display'         => $tracking['eta_display'],
            'eta_iso'             => $tracking['eta_iso'],
            'courier_name'        => $freshSale->is_pickup ? 'Tidak diperlukan (Ambil Sendiri)' : ($freshSale->courier_name ?: 'Belum ditentukan'),
            'courier_phone'       => $freshSale->is_pickup ? '-' : ($freshSale->courier_phone ?: 'Belum ditentukan'),
            'shipping_notes'      => $freshSale->shipping_notes ?: ($freshSale->notes ?: 'Belum ditentukan'),
            'tracking_estimate'   => $freshSale->tracking_estimate,
            'server_time_wib'     => now()->timezone('Asia/Jakarta')->format('H:i:s') . ' WIB',
            'active_timeline_key' => $tracking['active_timeline_key'],
            'timeline'            => array_map(function ($step) use ($tracking) {
                $state = '';
                if (!empty($step['is_bad'])) {
                    $state = 'bad';
                } elseif ($step['key'] === $tracking['active_timeline_key']) {
                    $state = 'active';
                } elseif ($step['reached']) {
                    $state = 'passed';
                }

                return [
                    'key'            => $step['key'],
                    'title'          => $step['title'],
                    'description'    => $step['description'],
                    'time_formatted' => !empty($step['time'])
                        ? $step['time']->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB'
                        : 'Belum diproses',
                    'state'          => $state,
                ];
            }, $tracking['timeline_steps']),
        ]);
    }

    /**
     * Build synchronized tracking payload from database for both SSR and real-time polling.
     *
     * @return array<string, mixed>
     */
    protected function buildTrackingPayload(Sale $sale): array
    {
        Sale::syncAutomaticStatuses();
        $sale->refresh();
        $sale->load(['customer', 'user', 'items.product', 'payments']);

        $shipping = $sale->shipping_status ?: 'waiting';
        $isPaid = $sale->payment_status === 'paid';
        $isTerminalBad = in_array($shipping, ['cancelled', 'rejected'], true);

        $deliveryStage = 0;
        if ($shipping === 'delivered') {
            $deliveryStage = 3;
        } elseif ($shipping === 'shipping') {
            $deliveryStage = 2;
        } elseif (in_array($shipping, ['confirmed', 'packing'], true) && $isPaid) {
            $deliveryStage = 1;
        }

        $packedAt = ($isPaid || in_array($shipping, ['shipping', 'delivered'], true))
            ? ($sale->paid_at ?: $sale->confirmed_at)
            : null;

        $timelineSteps = [
            [
                'key'         => 'created',
                'title'       => 'Pesanan Dibuat',
                'description' => 'Pesanan tercatat di sistem Pabrik Tahu ADR.',
                'time'        => $sale->created_at,
                'reached'     => (bool) $sale->created_at,
            ],
            [
                'key'         => 'confirmed',
                'title'       => 'Dikonfirmasi',
                'description' => $sale->confirmed_at
                    ? 'Admin mengonfirmasi pesanan.'
                    : 'Menunggu konfirmasi Admin Pabrik Tahu ADR.',
                'time'        => $sale->confirmed_at,
                'reached'     => (bool) ($sale->confirmed_at || in_array($shipping, ['confirmed', 'packing', 'shipping', 'delivered'], true)),
            ],
            [
                'key'         => 'packing',
                'title'       => $sale->is_pickup ? 'Disiapkan' : 'Dikemas',
                'description' => $packedAt
                    ? ($sale->is_pickup ? 'Produk disiapkan untuk diambil.' : 'Produk dikemas dan siap diantar.')
                    : ($shipping === 'waiting'
                        ? 'Menunggu konfirmasi Admin.'
                        : ($isPaid ? 'Menunggu proses pengemasan.' : 'Menunggu pembayaran lunas sebelum dikemas.')),
                'time'        => $packedAt,
                'reached'     => $deliveryStage >= 1,
            ],
            [
                'key'         => 'shipping',
                'title'       => $sale->is_pickup ? 'Siap Diambil' : 'Dalam Perjalanan',
                'description' => $deliveryStage >= 2
                    ? ($sale->is_pickup
                        ? 'Pesanan siap diambil di Pabrik Tahu ADR.'
                        : ($sale->shipping_notes ?: 'Kurir menuju alamat pelanggan.'))
                    : ($sale->is_pickup ? 'Menunggu pesanan siap diambil.' : 'Menunggu kurir berangkat mengantar.'),
                'time'        => $deliveryStage >= 2 ? ($sale->shipped_at ?: $sale->packing_estimated_at) : null,
                'reached'     => $deliveryStage >= 2,
            ],
            [
                'key'         => 'delivered',
                'title'       => 'Tiba / Selesai',
                'description' => $deliveryStage >= 3
                    ? ($sale->is_pickup ? 'Pesanan telah diambil oleh pelanggan.' : 'Pesanan telah tiba di alamat pelanggan.')
                    : 'Pesanan belum sampai di tujuan.',
                'time'        => $deliveryStage >= 3 ? ($sale->delivered_at ?: $sale->delivery_estimated_at) : null,
                'reached'     => $deliveryStage >= 3,
            ],
        ];

        $activeTimelineKey = 'created';
        if ($isTerminalBad) {
            $activeTimelineKey = $shipping;
            $timelineSteps[] = [
                'key'         => $shipping,
                'title'       => $shipping === 'rejected' ? 'Pesanan Ditolak' : 'Pesanan Dibatalkan',
                'description' => $shipping === 'rejected'
                    ? ($sale->rejection_reason ?: 'Pesanan ditolak oleh Admin.')
                    : 'Pesanan dibatalkan oleh pelanggan.',
                'time'        => $shipping === 'rejected'
                    ? ($sale->rejected_at ?: $sale->updated_at)
                    : ($sale->cancelled_at ?: $sale->updated_at),
                'reached'     => true,
                'is_bad'      => true,
            ];
        } else {
            foreach ($timelineSteps as $step) {
                if ($step['reached']) {
                    $activeTimelineKey = $step['key'];
                }
            }
        }

        $etaDisplay = 'Belum ditentukan';
        $etaIso = null;

        if ($shipping === 'delivered' && ($sale->delivered_at || $sale->delivery_estimated_at)) {
            $etaTime = $sale->delivered_at ?: $sale->delivery_estimated_at;
            $etaDisplay = 'Selesai (' . $etaTime->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB)';
        } elseif ($sale->delivery_estimated_at) {
            $etaDisplay = $sale->delivery_estimated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB';
            $etaIso = $sale->delivery_estimated_at->toIso8601String();
        } elseif ($sale->packing_estimated_at && $isPaid) {
            $etaDisplay = 'Est. kirim ' . $sale->packing_estimated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB';
            $etaIso = $sale->packing_estimated_at->toIso8601String();
        } elseif ($sale->is_pickup) {
            $etaDisplay = 'Ambil di Pabrik';
        }

        return [
            'sale'                => $sale,
            'delivery_stage'      => $deliveryStage,
            'is_terminal_bad'     => $isTerminalBad,
            'timeline_steps'      => $timelineSteps,
            'active_timeline_key' => $activeTimelineKey,
            'eta_display'         => $etaDisplay,
            'eta_iso'             => $etaIso,
        ];
    }

    /**
     * UC-15: Initiate Virtual Account payment transaction via Payment Gateway after order confirmation.
     */
    public function initiatePayment(Request $request, Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembayaran tidak diizinkan.');
        }

        if (in_array($sale->shipping_status, ['cancelled', 'rejected'], true)) {
            return back()->withErrors(['Pesanan yang dibatalkan atau ditolak tidak dapat dibayar.']);
        }

        if ($sale->shipping_status === 'waiting') {
            return back()->withErrors(['Pesanan masih menunggu konfirmasi Admin sebelum pembayaran VA dapat dibuat.']);
        }

        if ($sale->payment_status === 'paid') {
            return redirect()->route('pelanggan.payment', $sale->id)
                ->with('success', "Tagihan {$sale->invoice_no} sudah lunas.");
        }

        if (!$request->filled('bank_code') && !empty($sale->bank_code)) {
            $request->merge(['bank_code' => $sale->bank_code]);
        }

        $validated = $request->validate([
            'bank_code' => 'required|in:BCA,BNI,BRI,MANDIRI',
        ], [
            'bank_code.required' => 'Pilih bank Virtual Account terlebih dahulu.',
            'bank_code.in'       => 'Bank yang dipilih tidak didukung.',
        ]);

        $needsNewTransaction = !$sale->payment_gateway_ref
            || $sale->bank_code !== $validated['bank_code']
            || in_array($sale->payment_status, ['failed', 'expired'], true);

        if ($needsNewTransaction) {
            try {
                DB::transaction(function () use ($sale, $validated) {
                    $locked = Sale::lockForUpdate()->findOrFail($sale->id);
                    if ($locked->payment_status === 'paid') {
                        return;
                    }

                    $locked->update([
                        'payment_status' => 'unpaid',
                    ]);

                    $this->gateway->createBankTransfer($locked, $validated['bank_code']);
                });
            } catch (\Throwable $e) {
                return back()->withErrors(['Gagal memproses permintaan pembayaran: ' . $e->getMessage()]);
            }
        }

        return redirect()->route('pelanggan.payment', $sale->id)
            ->with('success', 'Informasi pembayaran Virtual Account berhasil dibuat.');
    }

    /**
     * UC-15: Show Bank Transfer Virtual Account payment page.
     */
    public function paymentPage(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembayaran tidak diizinkan.');
        }

        $this->autoSyncMidtransIfPending($sale);
        $sale->load(['items.product', 'payments']);
        $banks = PaymentGatewayService::SUPPORTED_BANKS;
        $gatewayMode = config('tahuflow.payment_gateway_mode', 'sandbox');
        $isMidtransConfigured = $this->gateway->isMidtransConfigured();

        return view('pelanggan.payment', compact('sale', 'banks', 'gatewayMode', 'isMidtransConfigured'));
    }

    /**
     * UC-15: JSON endpoint for automatic payment status polling on the payment page.
     */
    public function checkPaymentStatusJson(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembayaran tidak diizinkan.');
        }

        $this->autoSyncMidtransIfPending($sale);

        return response()->json([
            'payment_status' => $sale->payment_status,
            'payment_label'  => $sale->payment_label,
            'paid_at'        => $sale->paid_at ? $sale->paid_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : null,
        ]);
    }

    /**
     * Sync Midtrans status silently when an unpaid VA transaction is still pending.
     */
    private function autoSyncMidtransIfPending(Sale $sale): void
    {
        if (
            !$sale->payment_gateway_ref
            || $sale->payment_status === 'paid'
            || in_array($sale->shipping_status, ['cancelled', 'rejected'], true)
            || !$this->gateway->isMidtransConfigured()
        ) {
            return;
        }

        try {
            $this->gateway->syncMidtransStatus($sale);
            $sale->refresh();
        } catch (\Throwable $e) {
            // Keep page rendering smoothly if Midtrans API is temporarily unreachable
        }
    }

    /**
     * UC-15: Sync live payment status from Midtrans API (helpful when testing locally without webhook tunnel).
     */
    public function checkPaymentStatus(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembayaran tidak diizinkan.');
        }

        $result = $this->gateway->syncMidtransStatus($sale);

        if (!$result['ok']) {
            return back()->withErrors([$result['message']]);
        }

        return back()->with('success', $result['message']);
    }

    /**
     * UC-15 (Sandbox mode only): Trigger Sandbox payment callback with valid HMAC signature.
     */
    public function simulatePayment(Request $request, Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (config('tahuflow.payment_gateway_mode', 'sandbox') !== 'sandbox') {
            abort(403, 'Simulasi callback hanya tersedia pada mode Sandbox.');
        }

        if (in_array($sale->shipping_status, ['cancelled', 'rejected'], true)) {
            return back()->withErrors(['Pesanan yang dibatalkan atau ditolak tidak dapat diproses pembayarannya.']);
        }

        $validated = $request->validate([
            'action' => 'required|in:settlement,failed,expired',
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
            'amount'            => (float) $sale->total,
            'status'            => $status,
            'signature'         => $signature,
        ]);

        if (!$result['ok']) {
            return back()->withErrors([$result['message']]);
        }

        $message = match ($status) {
            'settlement' => "Callback Sandbox: Pembayaran untuk {$sale->invoice_no} diverifikasi lunas.",
            'failed'     => "Callback Sandbox: Pembayaran {$sale->invoice_no} ditandai gagal.",
            'expired'    => "Callback Sandbox: Virtual Account {$sale->invoice_no} ditandai kedaluwarsa.",
        };

        return redirect()->route('pelanggan.orderDetail', $sale->id)
            ->with('success', $message);
    }

    /**
     * UC-14: Cancel order before shipping, restoring stock once and handling paid status separately.
     */
    public function cancelOrder(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses pembatalan tidak diizinkan.');
        }

        if (in_array($sale->shipping_status, ['shipping', 'delivered', 'cancelled', 'rejected'], true)) {
            return back()->withErrors([
                'Pesanan yang sudah dikirim, selesai, ditolak, atau dibatalkan tidak dapat dibatalkan.',
            ]);
        }

        DB::transaction(function () use ($sale) {
            $locked = Sale::with('items')->lockForUpdate()->findOrFail($sale->id);

            if (in_array($locked->shipping_status, ['shipping', 'delivered', 'cancelled', 'rejected'], true)) {
                return;
            }

            // Restore stock at most once for this order
            if (!$locked->stock_restored) {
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
            }

            $updateData = [
                'shipping_status' => 'cancelled',
                'status'          => 'cancelled',
                'stock_restored'  => true,
                'cancelled_at'    => Carbon::now(),
            ];

            if ($locked->payment_status === 'paid') {
                $updateData['refund_status'] = 'pending';
            }

            $locked->update($updateData);
        });

        $fresh = $sale->fresh();
        $msg = $fresh->payment_status === 'paid'
            ? "Pesanan {$sale->invoice_no} berhasil dibatalkan dan stok dikembalikan. Karena pesanan sudah dibayar, pengembalian dana akan ditangani secara terpisah."
            : "Pesanan {$sale->invoice_no} berhasil dibatalkan dan stok produk telah dikembalikan.";

        return back()->with('success', $msg);
    }

    /**
     * UC-16: Customer view HTML invoice.
     */
    public function invoice(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses invoice tidak diizinkan.');
        }

        $sale->load(['customer', 'user', 'items.product', 'payments']);
        return view('pelanggan.invoice', compact('sale'));
    }

    /**
     * UC-16: Customer download official PDF invoice via DomPDF.
     */
    public function invoicePdf(Sale $sale)
    {
        if ($sale->user_id !== Auth::id()) {
            abort(403, 'Akses invoice tidak diizinkan.');
        }

        $sale->load(['customer', 'user', 'items.product', 'payments']);

        $pdf = Pdf::loadView('pelanggan.invoice_pdf', compact('sale'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice_' . $sale->invoice_no . '.pdf');
    }
}
