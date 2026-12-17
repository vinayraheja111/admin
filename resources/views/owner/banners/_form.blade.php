
@csrf

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Banner Title *</label>
        <input type="text"
               name="title"
               class="form-control"
               value="{{ old('title', $banner->title ?? '') }}"
               placeholder="Enter banner title">

        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Select Branch *</label>

        <select name="branch_id" class="form-select">
            <option value="">Select Branch</option>

            @foreach($branches as $branch)
                <option value="{{ $branch->id }}"
                    {{ old('branch_id', $banner->branch_id ?? '') == $branch->id ? 'selected' : '' }}>
                    {{ $branch->branch_name }}
                </option>
            @endforeach
        </select>

        @error('branch_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Banner Image *</label>

        <input type="file"
               name="image"
               class="form-control"
               accept="image/*">

        @if(!empty($banner->image))
            <div class="mt-3">
                <img src="{{ asset('storage/'.$banner->image) }}"
                     width="180"
                     class="rounded shadow-sm">
            </div>
        @endif

        @error('image')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Redirect Type</label>

        <select name="redirect_type" class="form-select">
            <option value="none">No Redirect</option>
            <option value="category" {{ old('redirect_type', $banner->redirect_type ?? '') == 'category' ? 'selected' : '' }}>Category</option>
            <option value="product" {{ old('redirect_type', $banner->redirect_type ?? '') == 'product' ? 'selected' : '' }}>Product</option>
            <option value="offer" {{ old('redirect_type', $banner->redirect_type ?? '') == 'offer' ? 'selected' : '' }}>Offer</option>
            <option value="url" {{ old('redirect_type', $banner->redirect_type ?? '') == 'url' ? 'selected' : '' }}>External URL</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Redirect ID</label>
        <input type="number"
               name="redirect_id"
               class="form-control"
               value="{{ old('redirect_id', $banner->redirect_id ?? '') }}">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Redirect URL</label>
        <input type="url"
               name="redirect_url"
               class="form-control"
               value="{{ old('redirect_url', $banner->redirect_url ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Start Date</label>
        <input type="datetime-local"
               name="start_date"
               class="form-control"
               value="{{ old('start_date', isset($banner->start_date) ? $banner->start_date->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">End Date</label>
        <input type="datetime-local"
               name="end_date"
               class="form-control"
               value="{{ old('end_date', isset($banner->end_date) ? $banner->end_date->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Display Order</label>
        <input type="number"
               name="sort_order"
               class="form-control"
               min="0"
               value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
    </div>

</div>

<hr>

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('owner.banners.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

    <button type="submit" class="btn btn-warning">
        <i class="fas fa-save me-1"></i> Save Banner
    </button>

</div>
