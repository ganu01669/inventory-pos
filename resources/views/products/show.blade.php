@extends('layouts.app')

@section('title', $product->name)
@section('page_title', __('Product Details'))
@section('page_subtitle', __('Overview and stock movement history for :sku', ['sku' => $product->sku]))

@section('page_actions')
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back') }}
    </a>
    @if (Route::has('stock-movements.create'))
        <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-arrow-left-right me-1"></i>{{ __('Record Stock') }}
        </a>
    @endif
    <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-pencil-square me-1"></i>{{ __('Edit') }}
    </a>
@endsection

@section('content')
    <div class="row g-4">
        <!-- Product Metadata -->
        <div class="col-12 col-lg-4 fade-up">
            <div class="card-clean p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <code class="fs-6 fw-bold text-primary">{{ $product->sku }}</code>
                    @if ($product->stock === 0)
                        <span class="badge badge-soft-danger rounded-pill px-2 py-1">{{ __('Out of Stock') }}</span>
                    @elseif ($product->isLowStock())
                        <span class="badge badge-soft-warning rounded-pill px-2 py-1">{{ __('Low Stock') }}</span>
                    @else
                        <span class="badge badge-soft-success rounded-pill px-2 py-1">{{ __('In Stock') }}</span>
                    @endif
                </div>

                <h2 class="h5 fw-bold mb-2">{{ $product->name }}</h2>
                <p class="text-muted small mb-4">
                    {{ $product->description ?: __('No additional description provided.') }}
                </p>

                <div class="border-top pt-3 small">
                    <div class="d-flex justify-content-between py-2 border-bottom border-light">
                        <span class="text-muted">{{ __('Category') }}</span>
                        <span class="fw-medium text-dark">{{ $product->category?->name ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom border-light">
                        <span class="text-muted">{{ __('Unit Price') }}</span>
                        <span class="fw-semibold text-dark">{{ \App\Support\Currency::format($product->price) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom border-light">
                        <span class="text-muted">{{ __('Current Stock') }}</span>
                        <span class="fw-bold text-dark">{{ \App\Support\Currency::formatNumber($product->stock) }} {{ $product->unit }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom border-light">
                        <span class="text-muted">{{ __('Total Stock Value') }}</span>
                        <span class="fw-bold text-primary">{{ \App\Support\Currency::format((float) $product->price * $product->stock) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">{{ __('Minimum Alert') }}</span>
                        <span class="fw-medium text-dark">{{ \App\Support\Currency::formatNumber($product->min_stock) }} {{ $product->unit }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Movement History -->
        <div class="col-12 col-lg-8 fade-up stagger-1">
            <div class="card-clean overflow-hidden h-100">
                <div class="p-3 px-4 border-bottom">
                    <h3 class="h6 fw-bold mb-0">{{ __('Stock Movement History') }}</h3>
                    <small class="text-muted">{{ __('Chronological audit trail for this product') }}</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th class="text-end">{{ __('Qty') }}</th>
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
                                        @if ($movement->type === 'in')
                                            <span class="badge badge-soft-success rounded-pill px-2 py-1">{{ __('Stock In') }}</span>
                                        @else
                                            <span class="badge badge-soft-warning rounded-pill px-2 py-1">{{ __('Stock Out') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold text-nowrap">
                                        {{ $movement->type === 'in' ? '+' : '-' }}{{ \App\Support\Currency::formatNumber($movement->quantity) }}
                                    </td>
                                    <td class="small text-nowrap">
                                        <code>{{ $movement->reference ?: '—' }}</code>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $movement->notes ? Str::limit($movement->notes, 45) : '—' }}
                                    </td>
                                    <td class="text-muted small text-nowrap">
                                        {{ $movement->user?->name ?? __('System') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        {{ __('No stock movements recorded for this product yet.') }}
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
        </div>
    </div>
@endsection
