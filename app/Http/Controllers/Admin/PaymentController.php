<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Branch;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order', 'branch']);

        // Search transaction ID
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by branch
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Summary cards
        $totalPayments = Payment::count();

        $successfulAmount = Payment::where('payment_status', 'paid')
            ->sum('amount');

        $pendingAmount = Payment::where('payment_status', 'pending')
            ->sum('amount');

        $failedPayments = Payment::where('payment_status', 'failed')
            ->count();

        $payments = $query->latest()->paginate(15)->withQueryString();

        $branches = Branch::orderBy('branch_name')->get();

        return view('admin.payments.index', compact(
            'payments',
            'branches',
            'totalPayments',
            'successfulAmount',
            'pendingAmount',
            'failedPayments'
        ));
    }

    public function show($id)
    {
        $payment = Payment::with(['order', 'branch'])
            ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}