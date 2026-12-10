
@extends('layouts.delivery')

@section('title', 'Delivery Dashboard')
@section('page-heading', 'My Dashboard')
@section('page-description', 'Track your deliveries and daily performance.')

@section('content')

<div class="container-fluid">

    {{-- Welcome Section --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4"
         style="background: linear-gradient(120deg, #7f1d1d, #ea580c); color:white;">
        <div class="card-body p-4">
            <h3 class="fw-bold">
                Welcome, {{ $partner->user->name ?? 'Delivery Partner' }}!
            </h3>
            <p class="mb-0">
                Manage your availability and track your deliveries.
            </p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-4 mb-4">

        @php
            $stats = [
                [
                    'title' => 'Total Deliveries',
                    'value' => $totalDeliveries,
                    'icon' => 'bi-box-seam',
                    'color' => '#2563eb'
                ],
                [
                    'title' => "Today's Deliveries",
                    'value' => $todayDeliveries,
                    'icon' => 'bi-truck',
                    'color' => '#16a34a'
                ],
                [
                    'title' => 'Active Orders',
                    'value' => $activeOrders,
                    'icon' => 'bi-clock-history',
                    'color' => '#d97706'
                ],
                [
                    'title' => 'New Assignments',
                    'value' => $pendingOrders,
                    'icon' => 'bi-bell',
                    'color' => '#dc2626'
                ],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">
                                {{ $stat['title'] }}
                            </p>
                            <h3 class="fw-bold mb-0">
                                {{ $stat['value'] }}
                            </h3>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: {{ $stat['color'] }}18;
                                    color: {{ $stat['color'] }};">
                            <i class="bi {{ $stat['icon'] }} fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Availability --}}
    
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-1">Delivery Availability</h5>

                <p class="text-muted mb-2">
                    Control whether you can receive new delivery assignments.
                </p>

                @if($partner->is_online)
                    <span class="badge bg-success">
                        <i class="bi bi-circle-fill me-1"></i> Online
                    </span>
                @else
                    <span class="badge bg-secondary">
                        <i class="bi bi-circle-fill me-1"></i> Offline
                    </span>
                @endif
            </div>

            <form action="{{ route('delivery.availability.toggle') }}"
                  method="POST">
                @csrf
                @method('PATCH')

                @if($partner->is_online)
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-toggle-on me-1"></i>
                        Go Offline
                    </button>
                @else
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-toggle-off me-1"></i>
                        Go Online
                    </button>
                @endif
            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <h5 class="mb-2">
            <i class="bi bi-geo-alt text-danger me-2"></i>
            Live Location Tracking
        </h5>

        <input type="hidden" id="csrfToken" value="{{ csrf_token() }}">

        <p class="text-muted mb-2">
            Your location is updated automatically while you are online.
        </p>

        <div id="locationStatus" class="small text-muted">
            Checking location tracking...
        </div>

    </div>
</div>


    {{-- Recent Orders --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Recent Deliveries</h5>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Branch</th>
                            <th>Order Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $order->order_number }}
                                </td>

                                <td>
                                    {{ $order->branch->branch_name ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No deliveries assigned yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    let watchId = null;
    let locationInterval = null;
    let latestPosition = null;

    const isPartnerOnline = @json((bool) $partner->is_online);

    function startLocationTracking() {

        if (!navigator.geolocation) {
            document.getElementById('locationStatus').innerText =
                'Your browser does not support location tracking.';
            return;
        }

        if (watchId !== null) {
            return;
        }

        document.getElementById('locationStatus').innerText =
            'Requesting location permission...';

        watchId = navigator.geolocation.watchPosition(
            function(position) {

                latestPosition = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude
                };

                document.getElementById('locationStatus').innerText =
                    'Location tracking is active.';
            },

            function(error) {

                document.getElementById('locationStatus').innerText =
                    'Location unavailable. Please allow location permission.';

                stopLocationTracking();
            },

            {
                enableHighAccuracy: true,
                maximumAge: 0,
                timeout: 15000
            }
        );

        locationInterval = setInterval(sendLocation, 15000);
    }

    function sendLocation() {

        if (!latestPosition) {
            return;
        }

        const csrfToken = document.getElementById('csrfToken').value;

        fetch("{{ route('delivery.location.update') }}", {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify(latestPosition)

        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Location update failed');
            }

            return response.json();
        })
        .then(data => {
            document.getElementById('locationStatus').innerText =
                'Live location updated: ' + new Date().toLocaleTimeString();
        })
        .catch(error => {
            document.getElementById('locationStatus').innerText =
                'Unable to update location. Please refresh the page.';
        });
    }

    function stopLocationTracking() {

        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }

        if (locationInterval !== null) {
            clearInterval(locationInterval);
            locationInterval = null;
        }

        latestPosition = null;
    }

    if (isPartnerOnline) {
        startLocationTracking();
    } else {
        document.getElementById('locationStatus').innerText =
            'You are offline. Location tracking is stopped.';
    }

    window.addEventListener('beforeunload', stopLocationTracking);
</script>
@endpush
