
@csrf

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Branch Name *</label>
        <input type="text" name="branch_name"
            class="form-control"
            value="{{ old('branch_name', $branch->branch_name ?? '') }}"
            placeholder="e.g. Sector 48 Branch" required>
        @error('branch_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Branch Code *</label>
        <input type="text" name="branch_code"
            class="form-control"
            value="{{ old('branch_code', $branch->branch_code ?? '') }}"
            placeholder="e.g. GGN-001" required>
        @error('branch_code') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Phone *</label>
        <input type="text" name="phone"
            class="form-control"
            value="{{ old('phone', $branch->phone ?? '') }}"
            required>
        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Select State</label>

        <select name="state_id" id="state_id" class="form-select" required>
            <option value="">Choose State</option>

            @foreach($states as $state)
                <option value="{{ $state->id }}"
                    {{ old('state_id', $branch->city?->state_id ?? '') == $state->id ? 'selected' : '' }}>
                    {{ $state->state_name }}
                </option>
            @endforeach
        </select>

        @error('state_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3 col-md-6">
        <label class="form-label">Select City</label>

        <select name="city_id" id="city_id" class="form-select" required>
            <option value="">First select state</option>
        </select>

        @error('city_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Delivery Radius (KM) *</label>
        <input type="number" step="0.1" min="0.1"
            name="delivery_radius_km"
            class="form-control"
            value="{{ old('delivery_radius_km', $branch->delivery_radius_km ?? 5) }}"
            required>
        @error('delivery_radius_km') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Complete Address *</label>
        <textarea name="address" class="form-control" rows="3"
            required>{{ old('address', $branch->address ?? '') }}</textarea>
        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Latitude</label>
        <input type="number" step="any" name="latitude"
            class="form-control"
            value="{{ old('latitude', $branch->latitude ?? '') }}"
            placeholder="28.4595">
        @error('latitude') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Longitude</label>
        <input type="number" step="any" name="longitude"
            class="form-control"
            value="{{ old('longitude', $branch->longitude ?? '') }}"
            placeholder="77.0266">
        @error('longitude') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Branch Status</label>
        <select name="is_active" class="form-select">
            <option value="1" @selected(old('is_active', $branch->is_active ?? 1) == 1)>Active</option>
            <option value="0" @selected(old('is_active', $branch->is_active ?? 1) == 0)>Inactive</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Accepting Orders</label>
        <select name="accepting_orders" class="form-select">
            <option value="1" @selected(old('accepting_orders', $branch->accepting_orders ?? 1) == 1)>Yes</option>
            <option value="0" @selected(old('accepting_orders', $branch->accepting_orders ?? 1) == 0)>No</option>
        </select>
    </div>

</div>

<div class="mt-4">
    <button type="submit" class="btn btn-warning text-white">
        Save Branch
    </button>

    <a href="{{ route('admin.branches.index') }}"
       class="btn btn-light">Cancel</a>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const stateDropdown = document.getElementById('state_id');
    const cityDropdown = document.getElementById('city_id');

    const oldCityId = @json(old('city_id', $branch->city_id ?? ''));

    function loadCities(stateId, selectedCity = '') {

        cityDropdown.innerHTML = '<option value="">Loading cities...</option>';
        cityDropdown.disabled = true;

        if (!stateId) {
            cityDropdown.innerHTML = '<option value="">First select state</option>';
            cityDropdown.disabled = false;
            return;
        }

        fetch(`/admin/states/${stateId}/cities`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Unable to load cities');
                }
                return response.json();
            })
            .then(cities => {

                cityDropdown.innerHTML = '<option value="">Choose City</option>';

                cities.forEach(city => {
                    const option = document.createElement('option');

                    option.value = city.id;
                    option.textContent = city.city_name;

                    if (String(city.id) === String(selectedCity)) {
                        option.selected = true;
                    }

                    cityDropdown.appendChild(option);
                });

                cityDropdown.disabled = false;
            })
            .catch(error => {
                console.error(error);
                cityDropdown.innerHTML = '<option value="">Unable to load cities</option>';
                cityDropdown.disabled = false;
            });
    }

    stateDropdown.addEventListener('change', function () {
        loadCities(this.value);
    });

    // Edit page par existing city load hogi.
    if (stateDropdown.value) {
        loadCities(stateDropdown.value, oldCityId);
    }
});
</script>

