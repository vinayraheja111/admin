<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('total_amount');

        $todayOrders = Order::whereDate('created_at', today())->count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $totalBranches = Branch::count();

        $activeBranches = Branch::where('is_active', 1)->count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalDeliveryPartners = User::where('role', 'delivery_partner')->count();

        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $recentOrders = Order::with(['branch', 'customer'])
            ->latest()
            ->take(7)
            ->get();

        $branchPerformance = Order::join(
                'branches',
                'orders.branch_id',
                '=',
                'branches.id'
            )
            ->select(
                'branches.branch_name',
                DB::raw('COUNT(orders.id) as total_orders'),
                DB::raw('SUM(CASE WHEN orders.payment_status = "paid" THEN orders.total_amount ELSE 0 END) as revenue')
            )
            ->groupBy('branches.id', 'branches.branch_name')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        $orderStatuses = Order::select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'todayOrders',
            'pendingOrders',
            'totalBranches',
            'activeBranches',
            'totalCustomers',
            'totalDeliveryPartners',
            'monthlyRevenue',
            'recentOrders',
            'branchPerformance',
            'orderStatuses'
        ));
    }
}
