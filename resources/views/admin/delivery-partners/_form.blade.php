<div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="name" class="form-control"
        value="{{ old('name', $partner->user->name ?? '') }}" required>
    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
        value="{{ old('email', $partner->user->email ?? '') }}" required>
    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control"
        placeholder="{{ isset($partner) ? 'Leave blank to keep current password' : 'Enter password' }}">
    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">State</label>
    <select name="state_id" id="state_id" class="form-select" required>
        <option value="">Select State</option>
        @foreach($states as $state)
            <option value="{{ $state->id }}"
                @selected(old('state_id', $partner->city->state_id ?? '') == $state->id)>
                {{ $state->state_name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">City</label>
    <select name="city_id" id="city_id" class="form-select" required>
        <option value="">Select City</option>
    </select>
    @error('city_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Vehicle Type</label>
    <select name="vehicle_type" class="form-select">
        <option value="">Select vehicle</option>
        @foreach(['Bike', 'Scooter', 'Cycle', 'Other'] as $vehicle)
            <option value="{{ $vehicle }}"
                @selected(old('vehicle_type', $partner->vehicle_type ?? '') == $vehicle)>
                {{ $vehicle }}
            </option>
        @endforeach
    </select>
    @error('vehicle_type') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Vehicle Number</label>
    <input type="text" name="vehicle_number" class="form-control"
        value="{{ old('vehicle_number', $partner->vehicle_number ?? '') }}">
    @error('vehicle_number') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input"
        @checked(old('is_active', $partner->user->is_active ?? true))>
    <label class="form-check-label">Active Account</label>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($partner) ? 'Update Partner' : 'Create Partner' }}
</button>

<a href="{{ route('admin.delivery-partners.index') }}" class="btn btn-secondary">
    Cancel
</a>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');

    const oldCityId = "{{ old('city_id', $partner->city_id ?? '') }}";
    const oldStateId = "{{ old('state_id', $partner->city->state_id ?? '') }}";

    function loadCities(stateId, selectedCity = '') {

        citySelect.innerHTML = '<option value="">Loading...</option>';

        if (!stateId) {
            citySelect.innerHTML = '<option value="">Select City</option>';
            return;
        }

        fetch(`/admin/states/${stateId}/cities`)
            .then(response => response.json())
            .then(cities => {
                citySelect.innerHTML = '<option value="">Select City</option>';

                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.id;
                    option.textContent = city.city_name;

                    if (city.id == selectedCity) {
                        option.selected = true;
                    }

                    citySelect.appendChild(option);
                });
            })
            .catch(() => {
                citySelect.innerHTML = '<option value="">Unable to load cities</option>';
            });
    }

    stateSelect.addEventListener('change', function () {
        loadCities(this.value);
    });

    if (stateSelect.value) {
        loadCities(stateSelect.value, oldCityId);
    }

});
</script>