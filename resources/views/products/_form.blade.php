@php
    $isEdit = isset($product);
    $defaultPrice = $isEdit
        ? (\App\Support\Currency::isIdr()
            ? (string) (int) \App\Support\Currency::toDisplayAmount($product->price)
            : number_format((float) $product->price, 2, '.', ''))
        : (\App\Support\Currency::isIdr() ? '0' : '0.00');
@endphp

<div class="row g-3">
    <div class="col-12 col-md-8">
        <label for="name" class="form-label small fw-semibold">
            {{ __('Product Name') }} <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $product->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Logitech MX Master 3S Wireless Mouse"
            maxlength="150"
            required
            autofocus
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="sku" class="form-label small fw-semibold">
            {{ __('SKU Code') }} <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="sku"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            class="form-control text-uppercase @error('sku') is-invalid @enderror"
            placeholder="e.g. ELC-005"
            maxlength="50"
            required
        >
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="category_id" class="form-label small fw-semibold">
            {{ __('Category') }} <span class="text-danger">*</span>
        </label>
        <select
            id="category_id"
            name="category_id"
            class="form-select @error('category_id') is-invalid @enderror"
            data-searchable-select
            data-search-placeholder="{{ __('Search category name...') }}"
            required
        >
            <option value="">{{ __('— Select Category —') }}</option>
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="unit" class="form-label small fw-semibold">
            {{ __('Unit') }} <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="unit"
            name="unit"
            list="unitSuggestions"
            value="{{ old('unit', $product->unit ?? 'pcs') }}"
            class="form-control @error('unit') is-invalid @enderror"
            placeholder="pcs"
            maxlength="30"
            required
        >
        <datalist id="unitSuggestions">
            <option value="pcs"></option>
            <option value="unit"></option>
            <option value="box"></option>
            <option value="pack"></option>
            <option value="ream"></option>
            <option value="set"></option>
        </datalist>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="price" class="form-label small fw-semibold">
            {{ __('Unit Price') }} ({{ \App\Support\Currency::code() }}) <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-muted fw-semibold">{{ \App\Support\Currency::symbol() }}</span>
            <input
                type="number"
                step="{{ \App\Support\Currency::inputStep() }}"
                min="0"
                id="price"
                name="price"
                value="{{ old('price', $defaultPrice) }}"
                class="form-control @error('price') is-invalid @enderror"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text" style="font-size: 0.74rem;">
            {{ __('Exchange basis: $1 = Rp :rate', ['rate' => \App\Support\Currency::formatNumber(\App\Support\Currency::rate())]) }}
        </div>
    </div>

    <div class="col-12 col-sm-6">
        @if (! $isEdit)
            <label for="stock" class="form-label small fw-semibold">
                {{ __('Initial Stock') }} <span class="text-danger">*</span>
            </label>
            <input
                type="number"
                min="0"
                id="stock"
                name="stock"
                value="{{ old('stock', 0) }}"
                class="form-control @error('stock') is-invalid @enderror"
                required
            >
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="form-text">{{ __('If greater than 0, an initial Stock In log will be recorded automatically.') }}</div>
            @enderror
        @else
            <label class="form-label small fw-semibold">{{ __('Current Stock') }}</label>
            <input
                type="text"
                value="{{ \App\Support\Currency::formatNumber($product->stock) }} {{ $product->unit }}"
                class="form-control bg-light"
                readonly
                disabled
            >
            <div class="form-text">{{ __('Adjustments are recorded through Stock Movements for audit accuracy.') }}</div>
        @endif
    </div>

    <div class="col-12 col-sm-6">
        <label for="min_stock" class="form-label small fw-semibold">
            {{ __('Minimum Stock Alert') }} <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            min="0"
            id="min_stock"
            name="min_stock"
            value="{{ old('min_stock', $product->min_stock ?? 5) }}"
            class="form-control @error('min_stock') is-invalid @enderror"
            required
        >
        @error('min_stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="form-text">{{ __('Triggers a Low Stock alert when stock reaches or falls below this level.') }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label small fw-semibold">{{ __('Description') }}</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="1000"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="{{ __('Optional specifications, storage location, or notes...') }}"
        >{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex align-items-center justify-content-end gap-2 pt-3 mt-4 border-top">
    <a href="{{ route('products.index') }}" class="btn btn-light border px-3">
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="btn btn-primary px-4" data-loading-text="{{ __('Saving...') }}">
        <i class="bi bi-check2 me-1"></i>{{ $submitLabel ?? __('Save Product') }}
    </button>
</div>
