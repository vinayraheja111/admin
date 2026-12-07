
@csrf

<div class="mb-3">
    <label class="form-label">Select Branch *</label>
    <select name="branch_id" class="form-select" required>
        <option value="">Select Branch</option>
        @foreach($branches as $branch)
            <option value="{{ $branch->id }}"
                @selected(old('branch_id', $category->branch_id ?? '') == $branch->id)>
                {{ $branch->branch_name }}
            </option>
        @endforeach
    </select>
    @error('branch_id') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Category Name *</label>
    <input type="text" name="category_name" class="form-control"
        value="{{ old('category_name', $category->category_name ?? '') }}"
        placeholder="e.g. Biryani, Chinese, Snacks" required>
    @error('category_name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Category Image</label>
    <input type="file" name="image" class="form-control" accept="image/*">
    @if(!empty($category?->image))
        <img src="{{ asset('storage/'.$category->image) }}" width="90" class="mt-2 rounded">
    @endif
    @error('image') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input"
        @checked(old('is_active', $category->is_active ?? true))>
    <label class="form-check-label">Active</label>
</div>

<button type="submit" class="btn btn-warning">
    {{ isset($category) ? 'Update Category' : 'Save Category' }}
</button>
<a href="{{ route('owner.categories.index') }}" class="btn btn-secondary">Cancel</a>
