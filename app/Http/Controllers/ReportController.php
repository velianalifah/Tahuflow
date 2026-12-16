<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    private function resolveDateRange(Request $request): array
    {
        $minDate = Carbon::today()->subYear()->toDateString();
        $maxDate = Carbon::today()->toDateString();

        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', $maxDate);

        if ($startDate < $minDate) {
            $startDate = $minDate;
        }
        if ($startDate > $maxDate) {
            $startDate = $maxDate;
        }
        if ($endDate < $minDate) {
            $endDate = $minDate;
        }
        if ($endDate > $maxDate) {
            $endDate = $maxDate;
        }
        if ($startDate > $endDate) {
            $startDate = $endDate;
        }

        return [$startDate, $endDate, $minDate, $maxDate];
    }

    public function sales(Request $request)
    {
        Sale::syncAutomaticStatuses();

        [$startDate, $endDate, $minDate, $maxDate] = $this->resolveDateRange($request);

        $allowedStatuses = ['packing', 'shipping', 'delivered'];

        $query = Sale::with(['customer', 'items.product'])
            ->whereIn('shipping_status', $allowedStatuses)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        $sales = $query->paginate(15)->withQueryString();

        $totalOmzet = Sale::whereIn('shipping_status', $allowedStatuses)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->sum('total');

        $totalTransactions = Sale::whereIn('shipping_status', $allowedStatuses)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->count();

        return view('reports.sales', compact(
            'sales',
            'startDate',
            'endDate',
            'minDate',
            'maxDate',
            'totalOmzet',
            'totalTransactions'
        ));
    }

    public function exportSales(Request $request)
    {
        Sale::syncAutomaticStatuses();

        [$startDate, $endDate] = $this->resolveDateRange($request);

        $sales = Sale::with('customer')
            ->whereIn('shipping_status', ['packing', 'shipping', 'delivered'])
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $filename = 'Laporan_Penjualan_TahuFlow_' . Carbon::parse($startDate)->format('Ymd') . '_sd_' . Carbon::parse($endDate)->format('Ymd') . '.pdf';

        $totalOmzet = $sales->sum('total');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.export_pdf', compact(
            'sales',
            'startDate',
            'endDate',
            'totalOmzet'
        ))->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}
