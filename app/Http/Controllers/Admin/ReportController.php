<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Branch;
use App\Models\OrderItem;
use DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default date range: current month
        $startDate = $request->input(
            'start_date',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $endDate = $request->input(
            'end_date',
            Carbon::today()->format('Y-m-d')
        );

        // Validate date filters
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Base query
        $query = Order::with('branch')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        // Get filtered orders
        $orders = (clone $query)->latest()->get();

        // Summary
        $totalOrders = $orders->count();

        $totalRevenue = $orders
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $pendingOrders = $orders
            ->where('status', 'pending')
            ->count();

        $completedOrders = $orders
            ->where('status', 'delivered')
            ->count();

        $rejectedOrders = $orders
            ->where('status', 'rejected')
            ->count();

        // Delivery and pickup comparison
        $deliveryOrders = $orders
            ->where('order_type', 'delivery')
            ->count();

        $pickupOrders = $orders
            ->where('order_type', 'pickup')
            ->count();

        // Branch-wise reports
        $branchReports = $orders
            ->groupBy('branch_id')
            ->map(function ($branchOrders) {
                $firstOrder = $branchOrders->first();

                return [
                    'branch_name' => $firstOrder->branch->branch_name
                        ?? 'Unknown Branch',

                    'total_orders' => $branchOrders->count(),

                    'revenue' => $branchOrders
                        ->where('payment_status', 'paid')
                        ->sum('total_amount'),
                ];
            })
            ->values();

        // Daily reports
        $dailyReports = $orders
            ->groupBy(function ($order) {
                return $order->created_at->format('Y-m-d');
            })
            ->map(function ($dayOrders, $date) {
                return [
                    'date' => $date,
                    'total_orders' => $dayOrders->count(),
                    'revenue' => $dayOrders
                        ->where('payment_status', 'paid')
                        ->sum('total_amount'),
                ];
            })
            ->values();

        $branches = Branch::orderBy('branch_name')->get();

        $cancelledOrders = $orders->where('status', 'cancelled')->count();

        $dailySales = $dailyReports;
        $branchSales = $branchReports;
        $paymentReport = $orders
            ->groupBy('payment_method')
            ->map(function ($paymentOrders, $method) {
                return [
                    'payment_method' => $method,
                    'total_orders' => $paymentOrders->count(),
                    'total_amount' => $paymentOrders
                        ->where('payment_status', 'paid')
                        ->sum('total_amount'),
                ];
            })
            ->values();

            $topItems = OrderItem::select(
                'item_name',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total_price) as total_sales')
            )
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('item_name')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();
        // dd($dailySales);

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'completedOrders',
            'rejectedOrders',
            'deliveryOrders',
            'pickupOrders',
            'branchReports',
            'dailyReports',
            'branches',
            'cancelledOrders',
            'dailySales',
            'branchSales',
            'paymentReport',
            'topItems'
        ));
    }
}
