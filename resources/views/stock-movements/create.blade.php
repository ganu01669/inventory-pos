@extends('layouts.app')

@section('title', __('Record Stock Movement'))
@section('page_title', __('Record Stock Movement'))
@section('page_subtitle', __('Log incoming stock replenishment or outgoing item usage.'))

@section('page_actions')
    <a href="{{ route('stock-movements.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to History') }}
    </a>
@endsection

@push('styles')
<style>
    .movement-type-option {
        cursor: pointer;
        border: 1.5px solid var(--inv-border);
        border-radius: 12px;
        padding: 0.9rem 1rem;
        transition: border-color 0.2s var(--inv-ease), background-color 0.2s var(--inv-ease), transform 0.18s var(--inv-ease), box-shadow 0.2s var(--inv-ease);
    }
    .movement-type-option:hover {
        transform: translateY(-1px);
        border-color: #cbd5e1;
    }
    .btn-check:checked + .movement-type-in {
        border-color: #16a34a;
        background-color: #f0fdf4;
        box-shadow: 0 6px 16px rgba(22, 163, 74, 0.12);
    }
    .btn-check:checked + .movement-type-out {
        border-color: #d97706;
        background-color: #fffbeb;
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.12);
    }
</style>
@endpush

@section('content')
    @php
        $currentType = old('type', $selectedType);
        $currentProductId = old('product_id', $selectedProductId);
    @endphp

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('stock-movements.store') }}" method="POST" novalidate id="stockMovementForm">
                    @csrf

                    <!-- Movement Type Selector -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold d-block">
                            {{ __('Movement Type') }} <span class="text-danger">*</span>
                        </label>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="type"
                                    id="typeIn"
                                    value="in"
                                    {{ $currentType === 'in' ? 'checked' : '' }}
                                >
                                <label class="movement-type-option movement-type-in d-flex align-items-center gap-3 w-100" for="typeIn">
                                    <span class="stat-icon badge-soft-success flex-shrink-0" style="width: 40px; height: 40px;">
                                        <i class="bi bi-arrow-down-left"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold text-dark">{{ __('Stock In') }}</div>
                                        <div class="text-muted small">{{ __('Add incoming items to stock') }}</div>
                                    </div>
                                </label>
                            </div>

                            <div class="col-12 col-sm-6">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="type"
                                    id="typeOut"
                                    value="out"
                                    {{ $currentType === 'out' ? 'checked' : '' }}
                                >
                                <label class="movement-type-option movement-type-out d-flex align-items-center gap-3 w-100" for="typeOut">
                                    <span class="stat-icon badge-soft-warning flex-shrink-0" style="width: 40px; height: 40px;">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold text-dark">{{ __('Stock Out') }}</div>
                                        <div class="text-muted small">{{ __('Deduct outgoing items') }}</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <!-- Product Select -->
                        <div class="col-12">
                            <label for="product_id" class="form-label small fw-semibold">
                                {{ __('Product') }} <span class="text-danger">*</span>
                            </label>
                            <select
                                id="product_id"
                                name="product_id"
                                class="form-select @error('product_id') is-invalid @enderror"
                                data-searchable-select
                                data-search-placeholder="{{ __('Search product name or SKU...') }}"
                                required
                            >
                                <option value="">{{ __('— Select Product —') }}</option>
                                @foreach ($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        data-code="{{ $product->sku }}"
                                        data-label="{{ $product->name }}"
                                        data-meta="{{ __('Stock') }}: {{ \App\Support\Currency::formatNumber($product->stock) }} {{ $product->unit }}"
                                        data-stock="{{ $product->stock }}"
                                        data-unit="{{ $product->unit }}"
                                        {{ (string) $currentProductId === (string) $product->id ? 'selected' : '' }}
                                    >
                                        [{{ $product->sku }}] {{ $product->name }} — {{ __('Available') }}: {{ $product->stock }} {{ $product->unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="col-12 col-sm-6">
                            <label for="quantity" class="form-label small fw-semibold">
                                {{ __('Quantity') }} <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                min="1"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                class="form-control @error('quantity') is-invalid @enderror"
                                required
                            >
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="col-12 col-sm-6">
                            <label for="movement_date" class="form-label small fw-semibold">
                                {{ __('Movement Date') }} <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                id="movement_date"
                                name="movement_date"
                                value="{{ old('movement_date', now()->toDateString()) }}"
                                class="form-control @error('movement_date') is-invalid @enderror"
                                required
                            >
                            @error('movement_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Live Stock Projection Banner -->
                        <div class="col-12 d-none" id="stockPreviewBox" data-insufficient-text="{{ __('Insufficient stock!') }}">
                            <div class="rounded-3 p-2 px-3 bg-light border d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                                <span class="text-muted">{{ __('Projected Stock Balance') }}:</span>
                                <span class="fw-semibold" id="stockPreviewText">—</span>
                            </div>
                        </div>

                        <!-- Reference -->
                        <div class="col-12">
                            <label for="reference" class="form-label small fw-semibold">{{ __('Reference Number') }}</label>
                            <input
                                type="text"
                                id="reference"
                                name="reference"
                                value="{{ old('reference') }}"
                                class="form-control text-uppercase @error('reference') is-invalid @enderror"
                                placeholder="{{ __('e.g. PO-2026-025 or REQ-2026-010 (optional)') }}"
                                maxlength="100"
                            >
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="col-12">
                            <label for="notes" class="form-label small fw-semibold">{{ __('Notes') }}</label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                maxlength="500"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="{{ __('Optional reason, supplier, or department details...') }}"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 mt-4 border-top">
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-light border px-3">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4" data-loading-text="{{ __('Recording...') }}">
                            <i class="bi bi-check2-circle me-1"></i>{{ __('Record Movement') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const productSelect = document.getElementById('product_id');
        const qtyInput = document.getElementById('quantity');
        const typeInputs = document.querySelectorAll('input[name="type"]');
        const previewBox = document.getElementById('stockPreviewBox');
        const previewText = document.getElementById('stockPreviewText');
        const insufficientLabel = previewBox?.dataset.insufficientText || 'Insufficient stock!';

        const updatePreview = () => {
            const selectedOption = productSelect?.selectedOptions[0];
            if (!selectedOption || !selectedOption.value) {
                previewBox?.classList.add('d-none');
                return;
            }

            const currentStock = parseInt(selectedOption.dataset.stock || '0', 10);
            const unit = selectedOption.dataset.unit || 'pcs';
            const qty = Math.max(0, parseInt(qtyInput?.value || '0', 10) || 0);
            const type = document.querySelector('input[name="type"]:checked')?.value || 'in';
            const projected = type === 'in' ? currentStock + qty : currentStock - qty;

            previewBox?.classList.remove('d-none');
            if (projected < 0) {
                previewText.className = 'fw-bold text-danger';
                previewText.textContent = `${currentStock} ${unit} → ${projected} ${unit} (${insufficientLabel})`;
            } else {
                previewText.className = 'fw-bold text-dark';
                previewText.textContent = `${currentStock} ${unit} → ${projected} ${unit}`;
            }
        };

        productSelect?.addEventListener('change', updatePreview);
        qtyInput?.addEventListener('input', updatePreview);
        typeInputs.forEach((radio) => radio.addEventListener('change', updatePreview));
        updatePreview();
    });
</script>
@endpush
