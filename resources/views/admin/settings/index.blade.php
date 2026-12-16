
@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Application Settings</h3>
            <p class="text-muted mb-0">
                Manage your restaurant application configuration.
            </p>
        </div>
        <i class="bi bi-gear-wide-connected fs-1 text-primary"></i>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please check the submitted settings.
        </div>
    @endif

    <div class="row g-4">

        {{-- SETTINGS SIDEBAR --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2">

                    
                        @php
                            $tabs = [
                                'general' => ['General Settings', 'bi-gear'],
                                'order' => ['Order Settings', 'bi-bag-check'],
                                'delivery' => ['Delivery Settings', 'bi-bicycle'],
                                'payment' => ['Payment Settings', 'bi-credit-card'],
                                'notification' => ['Notification Settings', 'bi-bell'],
                                'security' => ['Security Settings', 'bi-shield-lock'],
                                'maintenance' => ['Maintenance Settings', 'bi-tools'],
                            ];
                        @endphp


                    @foreach($tabs as $key => $tab)
                        <a href="{{ route('admin.settings.index', $key) }}"
                           class="d-flex align-items-center gap-3 p-3 rounded text-decoration-none mb-1
                           {{ $group === $key ? 'bg-primary text-white' : 'text-dark' }}">

                            <i class="bi {{ $tab[1] }} fs-5"></i>
                            <span class="fw-semibold">{{ $tab[0] }}</span>

                            @if($group === $key)
                                <i class="bi bi-chevron-right ms-auto"></i>
                            @endif
                        </a>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- SETTINGS FORM --}}
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        {{ $tabs[$group][0] }}
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form method="POST"
                          action="{{ route('admin.settings.update', $group) }}">

                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                            @forelse($settings as $setting)

                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>

                                    @if($setting->type === 'toggle')

                                        <input type="hidden"
                                               name="settings[{{ $setting->key }}]"
                                               value="0">

                                        <div class="form-check form-switch mt-2">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                name="settings[{{ $setting->key }}]"
                                                value="1"
                                                id="setting_{{ $setting->key }}"
                                                {{ $setting->value == '1' ? 'checked' : '' }}>

                                            <label class="form-check-label"
                                                   for="setting_{{ $setting->key }}">
                                                Enable / Disable
                                            </label>
                                        </div>

                                    @else

                                        <input
                                            type="{{ in_array($setting->type, ['text', 'email', 'number']) ? $setting->type : 'text' }}"
                                            name="settings[{{ $setting->key }}]"
                                            class="form-control"
                                            value="{{ old('settings.'.$setting->key, $setting->value) }}"
                                            placeholder="Enter {{ strtolower($setting->label ?? $setting->key) }}"
                                            @if($setting->type === 'number') step="any" @endif
                                        >

                                    @endif

                                    @if($setting->description)
                                        <small class="text-muted d-block mt-2">
                                            {{ $setting->description }}
                                        </small>
                                    @endif

                                </div>

                            @empty

                                <div class="col-12 text-center py-5">
                                    <i class="bi bi-gear fs-1 text-muted"></i>
                                    <h6 class="mt-3">No settings found</h6>
                                </div>

                            @endforelse

                        </div>

                        @if($settings->isNotEmpty())
                            <hr class="my-4">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Save Settings
                                </button>
                            </div>
                        @endif

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
