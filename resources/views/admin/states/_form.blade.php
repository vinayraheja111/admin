
@csrf

<div class="mb-3">
    <label class="form-label">State Name</label>

    <input type="text"
           name="state_name"
           class="form-control"
           placeholder="Enter state name"
           value="{{ old('state_name', $state->state_name ?? '') }}">

    @error('state_name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>

    <select name="is_active" class="form-select">
        <option value="1"
            {{ old('is_active', $state->is_active ?? 1) == 1 ? 'selected' : '' }}>
            Active
        </option>

        <option value="0"
            {{ old('is_active', $state->is_active ?? 1) == 0 ? 'selected' : '' }}>
            Inactive
        </option>
    </select>

    @error('is_active')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-warning">
    {{ isset($state) ? 'Update State' : 'Save State' }}
</button>

<a href="{{ route('admin.states.index') }}" class="btn btn-light">
    Cancel
</a>
