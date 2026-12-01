<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display recent transactions / incoming online orders for Admin.
     */
    public function index(Request $request)
    {
        $shippingStatus = $request->query('shipping_status');
        $paymentStatus = $request->query('payment_status');
        $search = $request->query('search');

        $query = Sale::with(['customer', 'items.product', 'user'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        if ($shippingStatus) {
            $query->where('shipping_status', $shippingStatus);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhere('payment_gateway_ref', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $sales = $query->paginate(15)->withQueryString();

        $totalSalesCount = Sale::count();
        $paidCount = Sale::where('payment_status', 'paid')->count();
        $waitingConfirmCount = Sale::where('shipping_status', 'waiting')->count();
        $shippingCount = Sale::whereIn('shipping_status', ['confirmed', 'packing', 'shipping'])->count();

        return view('sales.index', compact(
            'sales',
            'shippingStatus',
            'paymentStatus',
            'search',
            'totalSalesCount',
            'paidCount',
            'waitingConfirmCount',
            'shippingCount'
        ));
    }

    /**
     * Update confirmation / rejection / delivery status for an order.
     */
    public function updateStatus(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'shipping_status'  => 'required|in:waiting,confirmed,packing,shipping,delivered,rejected,cancelled',
            'rejection_reason' => 'nullable|string|max:255',
        ]);

        $oldShipping = $sale->shipping_status;
        $newShipping = $validated['shipping_status'];

        // Prevent re-restoring stock if already cancelled/rejected
        $alreadyRestored = in_array($oldShipping, ['rejected', 'cancelled'], true) || $sale->status === 'cancelled';

        DB::transaction(function () use ($sale, $newShipping, $validated, $alreadyRestored) {
            $lockedSale = Sale::with('items')->lockForUpdate()->findOrFail($sale->id);

            // Restore stock automatically when order is rejected or cancelled
            if (in_array($newShipping, ['rejected', 'cancelled'], true) && !$alreadyRestored) {
                foreach ($lockedSale->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->qty);

                        StockMovement::create([
                            'item_type' => 'product',
                            'item_id'   => $product->id,
                            'type'      => 'in',
                            'qty'       => $item->qty,
                            'reference' => 'RET-' . $lockedSale->invoice_no,
                            'date'      => Carbon::today()->toDateString(),
                            'notes'     => $newShipping === 'rejected'
                                ? 'Pengembalian stok otomatis (pesanan ditolak Admin)'
                                : 'Pengembalian stok otomatis (pesanan dibatalkan)',
                        ]);
                    }
                }
            }

            $mappedStatus = match ($newShipping) {
                'waiting'              => 'pending',
                'confirmed', 'packing', 'shipping' => 'processing',
                'delivered'            => 'completed',
                'rejected', 'cancelled' => 'cancelled',
                default                => $lockedSale->status,
            };

            $lockedSale->update([
                'shipping_status'  => $newShipping,
                'status'           => $mappedStatus,
                'rejection_reason' => $newShipping === 'rejected'
                    ? ($validated['rejection_reason'] ?: 'Pesanan ditolak oleh Admin')
                    : $lockedSale->rejection_reason,
            ]);
        });

        return back()->with('success', "Status pesanan {$sale->invoice_no} diperbarui menjadi: {$sale->fresh()->shipping_label}.");
    }

    /**
     * Display printable HTML invoice for Admin.
     */
    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'user', 'payments']);
        return view('sales.invoice', compact('sale'));
    }

    /**
     * Download official PDF invoice using DomPDF.
     */
    public function invoicePdf(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'user', 'payments']);

        $pdf = Pdf::loadView('sales.invoice_pdf', compact('sale'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice_' . $sale->invoice_no . '.pdf');
    }

    /**
     * Delete a transaction record and restore product stock if active.
     */
    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            $locked = Sale::with('items')->lockForUpdate()->findOrFail($sale->id);

            if (!in_array($locked->shipping_status, ['rejected', 'cancelled'], true) && $locked->status !== 'cancelled') {
                foreach ($locked->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->qty);
                    }
                }
            }

            StockMovement::where('reference', $locked->invoice_no)
                ->orWhere('reference', 'RET-' . $locked->invoice_no)
                ->orWhere('reference', 'CANCEL-' . $locked->invoice_no)
                ->delete();

            $locked->delete();
        });

        return redirect()->route('sales.index')->with('success', "Transaksi {$sale->invoice_no} berhasil dihapus.");
    }
}
