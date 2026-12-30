@extends('layouts.app')

@section('title', __('Stock Movements'))
@section('page_title', __('Stock Movements'))
@section('page_subtitle', __('Track incoming replenishments and outgoing stock deductions.'))

@section('page_actions')
    <a href="{{ route('stock-movements.create', ['type' => 'out']) }}" class="btn btn-light btn-sm border px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-up-right text-warning"></i>
        <span>{{ __('Stock Out') }}</span>
    </a>
    <a href="{{ route('stock-movements.create', ['type' => 'in']) }}" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-down-left"></i>
        <span>{{ __('Stock In') }}</span>
    </a>
@endsection

@section('content')
    <!-- Search & Filter Bar -->
    <div class="card-clean p-3 mb-4 fade-up">
        <form action="{{ route('stock-movements.index') }}" method="GET" class="row g-2 align-items-center" data-loading-text="{{ __('Filtering...') }}">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control border-start-0 ps-0"
                        placeholder="{{ __('Search product, SKU, reference, or notes...') }}"
                    >
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <select name="product_id" class="form-select">
                    <option value="">{{ __('All Products') }}</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ (string) $productId === (string) $product->id ? 'selected' : '' }}>
                            [{{ $product->sku }}] {{ Str::limit($product->name, 32) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <select name="type" class="form-select">
                    <option value="">{{ __('All Types') }}</option>
                    <option value="in" {{ $type === 'in' ? 'selected' : '' }}>{{ __('Stock In') }}</option>
                    <option value="out" {{ $type === 'out' ? 'selected' : '' }}>{{ __('Stock Out') }}</option>
                </select>
            </div>

            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">{{ __('Filter') }}</button>
                @if ($search !== '' || $type !== '' || $productId !== '')
                    <a href="{{ route('stock-movements.index') }}" class="btn btn-light border px-3">{{ __('Reset') }}</a>
                @endif
            </div>

            <div class="col-12 col-xl-auto ms-xl-auto text-muted small">
                {{ __('Total') }}: <span class="fw-semibold text-dark">{{ \App\Support\Currency::formatNumber($movements->total()) }}</span> {{ __('records') }}
            </div>
        </form>
    </div>

    <!-- Movements Table -->
    <div class="card-clean overflow-hidden fade-up stagger-1">
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th class="text-end">{{ __('Quantity') }}</th>
                        <th>{{ __('Reference') }}</th>
                        <th>{{ __('Notes') }}</th>
                        <th>{{ __('Recorded By') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td class="text-muted small text-nowrap">
                                {{ $movement->movement_date->translatedFormat('d M Y') }}
                            </td>
                            <td>
                                @if ($movement->product)
                                    <a href="{{ route('products.show', $movement->product) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $movement->product->name }}
                                    </a>
                                    <div class="small"><code class="text-primary">{{ $movement->product->sku }}</code></div>
                                @else
                                    <span class="text-muted">{{ __('Deleted Product') }}</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if ($movement->type === 'in')
                                    <span class="badge badge-soft-success rounded-pill px-2 py-1">
                                        <i class="bi bi-arrow-down-left me-1"></i>{{ __('Stock In') }}
                                    </span>
                                @else
                                    <span class="badge badge-soft-warning rounded-pill px-2 py-1">
                                        <i class="bi bi-arrow-up-right me-1"></i>{{ __('Stock Out') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-nowrap {{ $movement->type === 'in' ? 'text-success' : 'text-danger' }}">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ \App\Support\Currency::formatNumber($movement->quantity) }}
                                <span class="fw-normal text-muted small">{{ $movement->product?->unit }}</span>
                            </td>
                            <td class="text-nowrap small">
                                <code>{{ $movement->reference ?: '—' }}</code>
                            </td>
                            <td class="text-muted small" style="max-width: 240px;">
                                {{ $movement->notes ? Str::limit($movement->notes, 60) : '—' }}
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $movement->user?->name ?? __('System') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="bi bi-arrow-left-right fs-2 d-block mb-2 opacity-50"></i>
                                    @if ($search !== '' || $type !== '' || $productId !== '')
                                        {{ __('No stock movements matched your active filter criteria.') }}
                                    @else
                                        {{ __('No stock movements have been recorded yet.') }}
                                    @endif
                                </div>
                                @if ($search !== '' || $type !== '' || $productId !== '')
                                    <a href="{{ route('stock-movements.index') }}" class="btn btn-light btn-sm border mt-1">
                                        {{ __('Reset Filters') }}
                                    </a>
                                @else
                                    <a href="{{ route('stock-movements.create') }}" class="btn btn-primary btn-sm mt-1">
                                        <i class="bi bi-plus-lg me-1"></i>{{ __('Record First Movement') }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($movements->hasPages())
            <div class="px-4 py-3 border-top bg-light bg-opacity-50">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
@endsection
