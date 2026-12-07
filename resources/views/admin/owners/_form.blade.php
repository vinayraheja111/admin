
@csrf

<div class="mb-3">
    <label class="form-label">Owner Name</label>
    <input type="text" name="name"
        class="form-control"
        value="{{ old('name', $owner->name ?? '') }}"
        placeholder="Enter owner name">

    @error('name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email Address</label>
    <input type="email" name="email"
        class="form-control"
        value="{{ old('email', $owner->email ?? '') }}"
        placeholder="Enter email">

    @error('email')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Password
        @if(isset($owner))
            <small class="text-muted">(Leave blank to keep current password)</small>
        @endif
    </label>

    <input type="password" name="password"
        class="form-control"
        placeholder="Enter password">

    @error('password')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Assign Branches</label>

    <select name="branch_ids[]" class="form-select" multiple size="5">
        @php
            $selectedBranches = old(
                'branch_ids',
                isset($owner) ? $owner->branches->pluck('id')->toArray() : []
            );
        @endphp

        @foreach($branches as $branch)
            <option value="{{ $branch->id }}"
                {{ in_array($branch->id, $selectedBranches) ? 'selected' : '' }}>
                {{ $branch->branch_name }} ({{ $branch->branch_code }})
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Hold Ctrl (Linux/Windows) or Command (Mac) to select multiple branches.
    </small>

    @error('branch_ids')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>

    <select name="is_active" class="form-select">
        <option value="1"
            {{ old('is_active', $owner->is_active ?? 1) == 1 ? 'selected' : '' }}>
            Active
        </option>

        <option value="0"
            {{ old('is_active', $owner->is_active ?? 1) == 0 ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
</div>

<button type="submit" class="btn btn-warning">
    {{ isset($owner) ? 'Update Owner' : 'Save Owner' }}
</button>

<a href="{{ route('admin.owners.index') }}" class="btn btn-light">
    Cancel
</a>
