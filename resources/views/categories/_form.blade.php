<div class="mb-3">
    <label for="name" class="form-label small fw-semibold">
        {{ __('Category Name') }} <span class="text-danger">*</span>
    </label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        placeholder="{{ __('e.g. Electronics & Peripherals') }}"
        maxlength="100"
        required
        autofocus
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @else
        <div class="form-text">{{ __('A unique URL-friendly slug will be generated automatically.') }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label small fw-semibold">{{ __('Description') }}</label>
    <textarea
        id="description"
        name="description"
        rows="3"
        maxlength="500"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="{{ __('Brief summary of items grouped under this category (optional)') }}"
    >{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top">
    <a href="{{ route('categories.index') }}" class="btn btn-light border px-3">
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="btn btn-primary px-4" data-loading-text="{{ __('Saving...') }}">
        <i class="bi bi-check2 me-1"></i>{{ $submitLabel ?? __('Save Category') }}
    </button>
</div>
