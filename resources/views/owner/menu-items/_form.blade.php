
@csrf

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Select Branch *</label>
        <select name="branch_id" id="branch_id" class="form-select" required>
            <option value="">Select Branch</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}"
                    @selected(old('branch_id', $menuItem->branch_id ?? '') == $branch->id)>
                    {{ $branch->branch_name }}
                </option>
            @endforeach
        </select>
        @error('branch_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Select Category *</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $menuItem->category_id ?? '') == $category->id)>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Food Item Name *</label>
    <input type="text" name="item_name" class="form-control"
        value="{{ old('item_name', $menuItem->item_name ?? '') }}"
        placeholder="e.g. Chicken Biryani" required>
    @error('item_name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3"
        placeholder="Describe your food item">{{ old('description', $menuItem->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Price (₹) *</label>
        <input type="number" name="price" class="form-control"
            value="{{ old('price', $menuItem->price ?? '') }}"
            min="0" step="0.01" placeholder="Enter price" required>
        @error('price') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Food Image</label>
        <input type="file" name="image" class="form-control"
            accept="image/jpeg,image/png,image/webp">
        @if(!empty($menuItem?->image))
            <img src="{{ asset('storage/'.$menuItem->image) }}"
                 width="90" height="70" class="rounded mt-2"
                 style="object-fit:cover">
        @endif
        @error('image') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Food Type *</label>
        <select name="is_vegetarian" class="form-select" required>
            <option value="1" @selected((string) old('is_vegetarian', isset($menuItem) ? (int)$menuItem->is_vegetarian : '1') === '1')>
                Vegetarian
            </option>
            <option value="0" @selected((string) old('is_vegetarian', isset($menuItem) ? (int)$menuItem->is_vegetarian : '1') === '0')>
                Non-Vegetarian
            </option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Availability</label>
        <div class="form-check mt-2">
            <input type="checkbox" name="is_available" value="1"
                class="form-check-input"
                @checked(old('is_available', $menuItem->is_available ?? true))>
            <label class="form-check-label">Available for orders</label>
        </div>
    </div>
</div>

<button type="submit" class="btn btn-warning">
    {{ isset($menuItem) ? 'Update Food Item' : 'Save Food Item' }}
</button>

<a href="{{ route('owner.menu-items.index') }}" class="btn btn-secondary">
    Cancel
</a>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const branchSelect = document.getElementById('branch_id');
    const categorySelect = document.getElementById('category_id');

    const categoriesByBranch = @json(
        $categories->groupBy('branch_id')->map(function ($items) {
            return $items->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->category_name
                ];
            })->values();
        })
    );

    const selectedCategory = @json(old('category_id', $menuItem->category_id ?? ''));

    function loadCategories(branchId, selectedId = '') {
        categorySelect.innerHTML = '<option value="">Select Category</option>';

        const categories = categoriesByBranch[branchId] || [];

        categories.forEach(function (category) {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;

            if (String(category.id) === String(selectedId)) {
                option.selected = true;
            }

            categorySelect.appendChild(option);
        });
    }

    branchSelect.addEventListener('change', function () {
        loadCategories(this.value);
    });

    loadCategories(branchSelect.value, selectedCategory);
});
</script>

