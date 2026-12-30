@php
    $isEdit = isset($exchangeRate);
    $defaultRate = $isEdit
        ? rtrim(rtrim(number_format((float) $exchangeRate->rate, 2, '.', ''), '0'), '.')
        : rtrim(rtrim(number_format(\App\Support\Currency::rate(), 2, '.', ''), '0'), '.');
    $isCurrentlyActive = $isEdit && $exchangeRate->is_active;
@endphp

<div class="row g-3">
    <div class="col-12 col-sm-5">
        <label class="form-label small fw-semibold">{{ __('Currency Pair') }}</label>
        <div class="form-control bg-light d-flex align-items-center justify-content-between fw-semibold">
            <span>USD ($)</span>
            <i class="bi bi-arrow-right text-primary"></i>
            <span>IDR (Rp)</span>
        </div>
    </div>

    <div class="col-12 col-sm-7">
        <label for="rate" class="form-label small fw-semibold">
            {{ __('Exchange Rate Nominal (1 USD to IDR)') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-muted fw-semibold">Rp</span>
            <input
                type="number"
                step="0.01"
                min="1"
                id="rate"
                name="rate"
                value="{{ old('rate', $defaultRate) }}"
                class="form-control @error('rate') is-invalid @enderror"
                placeholder="16000"
                required
                autofocus
            >
            @error('rate')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Live Conversion Preview -->
    <div class="col-12">
        <div class="rounded-3 p-3 bg-light border small d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="text-muted"><i class="bi bi-calculator me-1 text-primary"></i>{{ __('Conversion Simulation') }}:</span>
            <div class="d-flex flex-wrap gap-3 fw-semibold text-dark">
                <span id="ratePreviewOne">$1.00 = Rp 16.000</span>
                <span class="text-muted">&middot;</span>
                <span id="ratePreviewHundred">$100.00 = Rp 1.600.000</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6">
        <label for="effective_date" class="form-label small fw-semibold">
            {{ __('Effective Date') }} <span class="text-danger">*</span>
        </label>
        <input
            type="date"
            id="effective_date"
            name="effective_date"
            value="{{ old('effective_date', $isEdit ? $exchangeRate->effective_date->toDateString() : now()->toDateString()) }}"
            class="form-control @error('effective_date') is-invalid @enderror"
            required
        >
        @error('effective_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-sm-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $isEdit ? $exchangeRate->is_active : true) ? 'checked' : '' }}
                {{ $isCurrentlyActive ? 'disabled' : '' }}
            >
            @if ($isCurrentlyActive)
                <input type="hidden" name="is_active" value="1">
            @endif
            <label class="form-check-label small fw-semibold" for="is_active">
                {{ __('Set as active exchange rate') }}
            </label>
        </div>
    </div>

    <div class="col-12">
        <label for="notes" class="form-label small fw-semibold">{{ __('Notes') }}</label>
        <input
            type="text"
            id="notes"
            name="notes"
            value="{{ old('notes', $exchangeRate->notes ?? '') }}"
            maxlength="255"
            class="form-control @error('notes') is-invalid @enderror"
            placeholder="{{ __('e.g. Monthly reference rate adjustment (optional)') }}"
        >
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex align-items-center justify-content-end gap-2 pt-3 mt-4 border-top">
    <a href="{{ route('exchange-rates.index') }}" class="btn btn-light border px-3">
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="btn btn-primary px-4" data-loading-text="{{ __('Saving...') }}">
        <i class="bi bi-check2 me-1"></i>{{ $submitLabel ?? __('Save Exchange Rate') }}
    </button>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rateInput = document.getElementById('rate');
        const previewOne = document.getElementById('ratePreviewOne');
        const previewHundred = document.getElementById('ratePreviewHundred');
        const formatIdr = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });

        const updateRatePreview = () => {
            const val = Math.max(0, parseFloat(rateInput?.value || '0') || 0);
            if (previewOne) {
                previewOne.textContent = `$1.00 = Rp ${formatIdr.format(val)}`;
            }
            if (previewHundred) {
                previewHundred.textContent = `$100.00 = Rp ${formatIdr.format(val * 100)}`;
            }
        };

        rateInput?.addEventListener('input', updateRatePreview);
        updateRatePreview();
    });
</script>
@endpush
