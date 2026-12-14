<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'pelanggan' || Auth::user()->role === 'user') {
            return redirect()->route('pelanggan.dashboard');
        }

        Sale::syncAutomaticStatuses();

        $today = Carbon::today();

        // 1. KPI Stats
        $salesToday = Sale::whereDate('date', $today)
            ->whereNotIn('shipping_status', ['rejected', 'cancelled'])
            ->sum('total');

        $transactionsToday = Sale::whereDate('date', $today)->count();

        $pendingOnlineCount = Sale::where('type', 'online')
            ->where('shipping_status', 'waiting')
            ->count();

        $totalProductStock = Product::where('is_active', true)->sum('stock');

        // 2. Recent Sales (5 terakhir, ordered by date desc, id desc)
        $recentSales = Sale::with(['customer', 'items.product'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // 3. Products Summary (Tahu Putih & Tahu Kuning, dll)
        $products = Product::where('is_active', true)->orderBy('id', 'asc')->get();

        // 4. Daily 7-Day Chart Data
        $dailyLabels = [];
        $dailySales = [];
        $dailyOrdersCount = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyLabels[] = $date->translatedFormat('D, d M');
            $dailySales[] = (float) Sale::whereDate('date', $date)
                ->whereNotIn('shipping_status', ['rejected', 'cancelled'])
                ->sum('total');
            $dailyOrdersCount[] = (int) Sale::whereDate('date', $date)->count();
        }

        $weeklyOmzet = array_sum($dailySales);
        $weeklyOrders = array_sum($dailyOrdersCount);

        $counts = [
            'customers' => Customer::count(),
            'products'  => Product::count(),
            'pending'   => $pendingOnlineCount,
        ];

        return view('dashboard', compact(
            'salesToday',
            'transactionsToday',
            'pendingOnlineCount',
            'totalProductStock',
            'recentSales',
            'products',
            'dailyLabels',
            'dailySales',
            'dailyOrdersCount',
            'weeklyOmzet',
            'weeklyOrders',
            'counts'
        ));
    }
}
