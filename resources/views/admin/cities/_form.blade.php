
@csrf

<div class="mb-3">
    <label class="form-label">Select State</label>

    <select name="state_id" class="form-select">
        <option value="">Choose State</option>

        @foreach($states as $state)
            <option value="{{ $state->id }}"
                {{ old('state_id', $city->state_id ?? '') == $state->id ? 'selected' : '' }}>
                {{ $state->state_name }}
            </option>
        @endforeach
    </select>

    @error('state_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">City Name</label>

    <input type="text"
           name="city_name"
           class="form-control"
           placeholder="Enter city name"
           value="{{ old('city_name', $city->city_name ?? '') }}">

    @error('city_name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>

    <select name="is_active" class="form-select">
        <option value="1"
            {{ old('is_active', $city->is_active ?? 1) == 1 ? 'selected' : '' }}>
            Active
        </option>

        <option value="0"
            {{ old('is_active', $city->is_active ?? 1) == 0 ? 'selected' : '' }}>
            Inactive
        </option>
    </select>

    @error('is_active')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-warning">
    {{ isset($city) ? 'Update City' : 'Save City' }}
</button>

<a href="{{ route('admin.cities.index') }}" class="btn btn-light">
    Cancel
</a>
