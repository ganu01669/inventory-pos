@extends('layouts.app')

@section('title', __('Exchange Rates'))
@section('page_title', __('Exchange Rates'))
@section('page_subtitle', __('Manage USD to IDR conversion rates applied across product prices and inventory valuation.'))

@section('page_actions')
    <a href="{{ route('exchange-rates.create') }}" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>{{ __('Add Exchange Rate') }}</span>
    </a>
@endsection

@section('content')
    @php
        $currentRateValue = \App\Support\Currency::rate();
    @endphp

    <!-- Active Exchange Rate & Quick Simulator Card -->
    <div class="card-clean p-4 mb-4 fade-up">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon badge-soft-primary flex-shrink-0" style="width: 52px; height: 52px;">
                        <i class="bi bi-currency-exchange fs-4"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.04em;">
                                {{ __('Active Exchange Rate') }}
                            </span>
                            <span class="badge badge-soft-success rounded-pill px-2">
                                {{ $activeRate ? __('Master Data') : __('Default Fallback') }}
                            </span>
                        </div>
                        <div class="h4 fw-bold text-dark mb-1">
                            $1.00 <span class="text-muted fw-normal">USD</span> = Rp {{ number_format($currentRateValue, 0, ',', '.') }} <span class="text-muted fw-normal">IDR</span>
                        </div>
                        <div class="text-muted small">
                            @if ($activeRate)
                                {{ __('Effective Date') }}: <strong>{{ $activeRate->effective_date->translatedFormat('d M Y') }}</strong>
                                @if ($activeRate->editor)
                                    &middot; {{ __('Updated by') }} {{ $activeRate->editor->name }}
                                @endif
                            @else
                                {{ __('Add a master exchange rate record below to customize this nominal.') }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Two-Way Currency Simulator -->
            <div class="col-12 col-lg-6">
                <div class="bg-light border rounded-3 p-3" id="quickRateSimulator" data-rate="{{ $currentRateValue }}">
                    <div class="small fw-semibold text-dark mb-2">
                        <i class="bi bi-sliders me-1 text-primary"></i>{{ __('Quick Currency Calculator') }}
                    </div>
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-sm-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-semibold">$</span>
                                <input type="number" step="0.01" min="0" id="simUsdInput" class="form-control" value="10.00" aria-label="USD amount">
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 text-center text-muted">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div class="col-12 col-sm-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-semibold">Rp</span>
                                <input type="number" step="100" min="0" id="simIdrInput" class="form-control" value="{{ (int) round(10 * $currentRateValue) }}" aria-label="IDR amount">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card-clean p-3 mb-4 fade-up stagger-1">
        <form action="{{ route('exchange-rates.index') }}" method="GET" class="row g-2 align-items-center" data-loading-text="{{ __('Searching...') }}">
            <div class="col-12 col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control border-start-0 ps-0"
                        placeholder="{{ __('Search rate nominal or notes...') }}"
                    >
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">{{ __('Search') }}</button>
                @if ($search !== '')
                    <a href="{{ route('exchange-rates.index') }}" class="btn btn-light border px-3">{{ __('Reset') }}</a>
                @endif
            </div>
            <div class="col-12 col-md-auto ms-md-auto text-muted small">
                {{ __('Total') }}: <span class="fw-semibold text-dark">{{ \App\Support\Currency::formatNumber($exchangeRates->total()) }}</span> {{ __('records') }}
            </div>
        </form>
    </div>

    <!-- Master Exchange Rates Table -->
    <div class="card-clean overflow-hidden fade-up stagger-2">
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>{{ __('Currency Pair') }}</th>
                        <th class="text-end">{{ __('Nominal (1 USD)') }}</th>
                        <th>{{ __('Effective Date') }}</th>
                        <th class="text-center">{{ __('Status') }}</th>
                        <th>{{ __('Notes') }}</th>
                        <th>{{ __('Updated By') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exchangeRates as $item)
                        <tr>
                            <td class="text-nowrap fw-semibold">
                                {{ $item->base_currency }} <i class="bi bi-arrow-right text-muted mx-1"></i> {{ $item->target_currency }}
                            </td>
                            <td class="text-end fw-bold text-dark text-nowrap">
                                Rp {{ number_format((float) $item->rate, 0, ',', '.') }}
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $item->effective_date->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-center text-nowrap">
                                @if ($item->is_active)
                                    <span class="badge badge-soft-success rounded-pill px-2 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i>{{ __('Active') }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1">
                                        {{ __('Inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted small" style="max-width: 260px;">
                                {{ $item->notes ? Str::limit($item->notes, 65) : '—' }}
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $item->editor?->name ?? __('System') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    @if (! $item->is_active)
                                        <form
                                            action="{{ route('exchange-rates.activate', $item) }}"
                                            method="POST"
                                            data-loading-text=""
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="btn btn-light btn-sm border text-success"
                                                title="{{ __('Set Active') }}"
                                            >
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <a
                                        href="{{ route('exchange-rates.edit', $item) }}"
                                        class="btn btn-light btn-sm border"
                                        title="{{ __('Edit Exchange Rate') }}"
                                    >
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>

                                    @if (! $item->is_active)
                                        <form
                                            action="{{ route('exchange-rates.destroy', $item) }}"
                                            method="POST"
                                            data-confirm-title="{{ __('Delete Exchange Rate') }}"
                                            data-confirm="{{ __('Are you sure you want to delete this exchange rate record?') }}"
                                            data-loading-text=""
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-sm border" title="{{ __('Delete Exchange Rate') }}">
                                                <i class="bi bi-trash3 text-danger"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="bi bi-currency-exchange fs-2 d-block mb-2 opacity-50"></i>
                                    @if ($search !== '')
                                        {{ __('No exchange rates matched your search.') }}
                                    @else
                                        {{ __('No master exchange rate records yet.') }}
                                    @endif
                                </div>
                                @if ($search !== '')
                                    <a href="{{ route('exchange-rates.index') }}" class="btn btn-light btn-sm border mt-1">
                                        {{ __('Clear Search') }}
                                    </a>
                                @else
                                    <a href="{{ route('exchange-rates.create') }}" class="btn btn-primary btn-sm mt-1">
                                        <i class="bi bi-plus-lg me-1"></i>{{ __('Add First Exchange Rate') }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($exchangeRates->hasPages())
            <div class="px-4 py-3 border-top bg-light bg-opacity-50">
                {{ $exchangeRates->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const simulator = document.getElementById('quickRateSimulator');
        const usdInput = document.getElementById('simUsdInput');
        const idrInput = document.getElementById('simIdrInput');
        const rate = parseFloat(simulator?.dataset.rate || '16000') || 16000;

        usdInput?.addEventListener('input', () => {
            const usd = parseFloat(usdInput.value || '0') || 0;
            if (idrInput) {
                idrInput.value = Math.round(usd * rate);
            }
        });

        idrInput?.addEventListener('input', () => {
            const idr = parseFloat(idrInput.value || '0') || 0;
            if (usdInput) {
                usdInput.value = (idr / rate).toFixed(2);
            }
        });
    });
</script>
@endpush
