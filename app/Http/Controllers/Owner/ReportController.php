<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'branch_id' => 'nullable|integer',
        ]);

        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $branches = Branch::where('owner_id', Auth::id())
            ->orderBy('branch_name')
            ->get();

        // Base owner orders query
        $ordersQuery = Order::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        })
        ->whereBetween('orders.created_at', [
            $fromDate . ' 00:00:00',
            $toDate . ' 23:59:59'
        ]);

        if ($request->filled('branch_id')) {
            $ordersQuery->where('branch_id', $request->branch_id);
        }

        // Order statistics
        $totalOrders = (clone $ordersQuery)->count();

        $deliveredOrders = (clone $ordersQuery)
            ->where('status', 'delivered')
            ->count();

        $cancelledOrders = (clone $ordersQuery)
            ->whereIn('status', ['cancelled', 'rejected'])
            ->count();

        // Sales only from delivered orders
        $totalSales = (clone $ordersQuery)
            ->where('status', 'delivered')
            ->sum('total_amount');

        $averageOrderValue = $deliveredOrders > 0
            ? $totalSales / $deliveredOrders
            : 0;

        // Branch-wise sales
        $branchSales = (clone $ordersQuery)
            ->join('branches', 'orders.branch_id', '=', 'branches.id')
            ->where('orders.status', 'delivered')
            ->select(
                'branches.id',
                'branches.branch_name',
                DB::raw('COUNT(orders.id) as total_orders'),
                DB::raw('SUM(orders.total_amount) as total_sales')
            )
            ->groupBy('branches.id', 'branches.branch_name')
            ->orderByDesc('total_sales')
            ->get();

        // Popular food items
        $popularItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('branches', 'orders.branch_id', '=', 'branches.id')
            ->where('branches.owner_id', Auth::id())
            ->where('orders.status', 'delivered')
            ->whereBetween('orders.created_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->when($request->filled('branch_id'), function ($query) use ($request) {
                $query->where('orders.branch_id', $request->branch_id);
            })
            ->select(
                'order_items.item_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.total_price) as total_sales')
            )
            ->groupBy('order_items.item_name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        // Payment statistics
        $paymentsQuery = Payment::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        })
        ->whereBetween('created_at', [
            $fromDate . ' 00:00:00',
            $toDate . ' 23:59:59'
        ]);

        if ($request->filled('branch_id')) {
            $paymentsQuery->where('branch_id', $request->branch_id);
        }

        $cashCollection = (clone $paymentsQuery)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $onlineCollection = (clone $paymentsQuery)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'online')
            ->sum('amount');

        $pendingPayments = (clone $paymentsQuery)
            ->where('payment_status', 'pending')
            ->sum('amount');

        $refundedAmount = (clone $paymentsQuery)
            ->sum('refund_amount');

        return view('owner.reports.index', compact(
            'branches',
            'fromDate',
            'toDate',
            'totalOrders',
            'deliveredOrders',
            'cancelledOrders',
            'totalSales',
            'averageOrderValue',
            'branchSales',
            'popularItems',
            'cashCollection',
            'onlineCollection',
            'pendingPayments',
            'refundedAmount'
        ));
    }
}
