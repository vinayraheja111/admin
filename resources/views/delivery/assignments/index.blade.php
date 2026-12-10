
@extends('layouts.delivery')

@section('title', 'New Assignments')
@section('page-heading', 'New Assignments')
@section('page-description', 'Orders assigned to you for delivery.')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Available Assignments</h5>
                <p class="text-muted mb-0">
                    Review your newly assigned orders.
                </p>
            </div>

            <span class="badge bg-warning text-dark fs-6">
                {{ $assignments->total() }} New
            </span>
        </div>

        @forelse($assignments as $order)

            <div class="border rounded-4 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $order->order_number }}
                        </h6>

                        <small class="text-muted">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </small>
                    </div>

                    <span class="badge bg-warning text-dark align-self-start">
                        New Assignment
                    </span>

                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-muted">Restaurant Branch</small>
                        <div class="fw-semibold">
                            {{ $order->branch->branch_name ?? 'N/A' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Order Type</small>
                        <div class="fw-semibold">
                            {{ ucfirst($order->order_type) }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Delivery Address</small>
                        <div class="fw-semibold">
                            {{ $order->delivery_address ?? 'Pickup Order' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Order Amount</small>
                        <div class="fw-bold text-success">
                            ₹{{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>

                </div>

                <div class="mt-3">
                    <!-- <span class="text-muted small"> -->
                        
                    <div class="d-flex flex-wrap gap-2 mt-3">

                        <form action="{{ route('delivery.assignments.accept', $order->id) }}"
                              method="POST">
                            @csrf

                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Accept Order
                            </button>
                        </form>

                        <button type="button"
                                class="btn btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectModal{{ $order->id }}">
                            <i class="bi bi-x-circle me-1"></i>
                            Reject Order
                        </button>

                    </div>

                    {{-- Reject Modal --}}
                    <div class="modal fade" id="rejectModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('delivery.assignments.reject', $order->id) }}"
                                      method="POST">
                                    @csrf

                                    <div class="modal-header">
                                        <h5 class="modal-title">Reject Assignment</h5>
                                        <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <label class="form-label">Reason for rejection</label>

                                        <textarea name="reason"
                                                  class="form-control"
                                                  rows="3"
                                                  maxlength="500"
                                                  required
                                                  placeholder="Enter your reason..."></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">
                                            Cancel
                                        </button>

                                        <button type="submit" class="btn btn-danger">
                                            Confirm Reject
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                    <!-- </span> -->
                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 45px;"></i>

                <h5 class="fw-bold mt-3">No New Assignments</h5>

                <p class="text-muted mb-0">
                    New delivery assignments will appear here.
                </p>
            </div>

        @endforelse

        <div class="mt-3">
            {{ $assignments->links() }}
        </div>

    </div>
</div>

@endsection
