@extends('layouts.app')

@section('title', __('Dashboard'))
@section('page_title', __('Inventory Overview'))
@section('page_subtitle', __('Real-time summary of stock levels, valuation, and recent warehouse activity.'))

@section('content')
    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3 fade-up stagger-1">
            <div class="card-clean stat-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">{{ __('Total Categories') }}</div>
                        <div class="h3 fw-bold mb-0">{{ \App\Support\Currency::formatNumber($stats['categories']) }}</div>
                    </div>
                    <div class="stat-icon badge-soft-primary">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 fade-up stagger-2">
            <div class="card-clean stat-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">{{ __('Total Products') }}</div>
                        <div class="h3 fw-bold mb-0">{{ \App\Support\Currency::formatNumber($stats['products']) }}</div>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 fade-up stagger-3">
            <div class="card-clean stat-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">{{ __('Units in Stock') }}</div>
                        <div class="h3 fw-bold mb-0">{{ \App\Support\Currency::formatNumber($stats['total_stock']) }}</div>
                        <div class="text-muted small mt-1">
                            {{ __('Value') }}: <span class="fw-semibold text-dark">{{ \App\Support\Currency::format($stats['total_value']) }}</span>
                        </div>
                    </div>
                    <div class="stat-icon badge-soft-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 fade-up stagger-4">
            <div class="card-clean stat-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">{{ __('Low Stock Items') }}</div>
                        <div class="h3 fw-bold mb-0 {{ $stats['low_stock'] > 0 ? 'text-danger' : '' }}">
                            {{ \App\Support\Currency::formatNumber($stats['low_stock']) }}
                        </div>
                    </div>
                    <div class="stat-icon {{ $stats['low_stock'] > 0 ? 'badge-soft-danger' : 'badge-soft-warning' }}">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Low Stock Watchlist -->
        <div class="col-12 col-xl-5 fade-up stagger-2">
            <div class="card-clean h-100 overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="h6 fw-bold mb-0">{{ __('Low Stock Watchlist') }}</h2>
                        <small class="text-muted">{{ __('Items at or below minimum threshold') }}</small>
                    </div>
                    @if (Route::has('products.index'))
                        <a href="{{ route('products.index', ['status' => 'low']) }}" class="btn btn-light btn-sm border">{{ __('View All') }}</a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>{{ __('Product') }}</th>
                                <th class="text-end">{{ __('Current / Min') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $product)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                        <div class="text-muted small">
                                            <code>{{ $product->sku }}</code> &middot; {{ $product->category?->name }}
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge badge-soft-danger rounded-pill px-2 py-1">
                                            {{ \App\Support\Currency::formatNumber($product->stock) }} / {{ \App\Support\Currency::formatNumber($product->min_stock) }} {{ $product->unit }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">
                                        <i class="bi bi-shield-check text-success fs-4 d-block mb-1"></i>
                                        {{ __('All products are above minimum stock thresholds.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Stock Movements -->
        <div class="col-12 col-xl-7 fade-up stagger-3">
            <div class="card-clean h-100 overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="h6 fw-bold mb-0">{{ __('Recent Stock Movements') }}</h2>
                        <small class="text-muted">{{ __('Latest incoming and outgoing inventory logs') }}</small>
                    </div>
                    @if (Route::has('stock-movements.index'))
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-light btn-sm border">{{ __('History') }}</a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Product') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th class="text-end">{{ __('Qty') }}</th>
                                <th>{{ __('By') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMovements as $movement)
                                <tr>
                                    <td class="text-muted small text-nowrap">
                                        {{ $movement->movement_date->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark">{{ $movement->product?->name }}</div>
                                        <small class="text-muted">{{ $movement->reference ?? '—' }}</small>
                                    </td>
                                    <td>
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
                                    <td class="text-end fw-semibold text-nowrap">
                                        {{ $movement->type === 'in' ? '+' : '-' }}{{ \App\Support\Currency::formatNumber($movement->quantity) }}
                                    </td>
                                    <td class="text-muted small text-nowrap">
                                        {{ $movement->user?->name ?? __('System') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        {{ __('No stock movements recorded yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
