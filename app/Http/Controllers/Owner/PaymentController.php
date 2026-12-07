<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    private function ownerPayments()
    {
        return Payment::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        });
    }

    public function index(Request $request)
    {
        $query = $this->ownerPayments()
            ->with(['order.customer', 'branch'])
            ->latest();

        // Filter by payment status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        // Filter by branch
        if ($request->filled('branch_id')) {
            $query->whereHas('branch', function ($q) use ($request) {
                $q->where('owner_id', Auth::id())
                  ->where('id', $request->branch_id);
            });
        }

        // Date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $payments = $query->paginate(10)->withQueryString();

        // Summary calculations
        $baseQuery = $this->ownerPayments();

        $totalPaid = (clone $baseQuery)
            ->where('payment_status', 'paid')
            ->sum('amount');

        $totalRefunded = (clone $baseQuery)
            ->sum('refund_amount');

        $cashPayments = (clone $baseQuery)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $onlinePayments = (clone $baseQuery)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'online')
            ->sum('amount');

        $pendingPayments = (clone $baseQuery)
            ->where('payment_status', 'pending')
            ->sum('amount');

        $netRevenue = $totalPaid - $totalRefunded;

        $branches = Branch::where('owner_id', Auth::id())
            ->orderBy('branch_name')
            ->get();

        return view('owner.payments.index', compact(
            'payments',
            'branches',
            'totalPaid',
            'totalRefunded',
            'cashPayments',
            'onlinePayments',
            'pendingPayments',
            'netRevenue'
        ));
    }

    public function show(Payment $payment)
    {
        abort_unless(
            $payment->branch()
                ->where('owner_id', Auth::id())
                ->exists(),
            403
        );

        $payment->load(['order.customer', 'branch']);

        return view('owner.payments.show', compact('payment'));
    }
}
