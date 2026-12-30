@extends('layouts.app')

@section('title', 'Products')
@section('page_title', 'Products')
@section('page_subtitle', 'Manage product catalog, pricing, and stock thresholds.')

@section('page_actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Add Product</span>
    </a>
@endsection

@section('content')
    <!-- Search & Filter Bar -->
    <div class="card-clean p-3 mb-4 fade-up">
        <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center" data-loading-text="Filtering...">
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
                        placeholder="Search name or SKU..."
                    >
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Stock</option>
                    <option value="low" {{ $status === 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out" {{ $status === 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>

            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">Filter</button>
                @if ($search !== '' || $categoryId !== '' || $status !== '')
                    <a href="{{ route('products.index') }}" class="btn btn-light border px-3">Reset</a>
                @endif
            </div>

            <div class="col-12 col-xl-auto ms-xl-auto text-muted small">
                Showing <span class="fw-semibold text-dark">{{ $products->total() }}</span> {{ Str::plural('product', $products->total()) }}
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card-clean overflow-hidden fade-up stagger-1">
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="text-nowrap">
                                <code class="fw-semibold text-primary">{{ $product->sku }}</code>
                            </td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                                @if ($product->description)
                                    <div class="text-muted small">{{ Str::limit($product->description, 60) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border fw-medium">
                                    {{ $product->category?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="text-end fw-medium text-nowrap">
                                ${{ number_format((float) $product->price, 2) }}
                            </td>
                            <td class="text-center text-nowrap">
                                @if ($product->stock === 0)
                                    <span class="badge badge-soft-danger rounded-pill px-2 py-1">
                                        Out of Stock (0 {{ $product->unit }})
                                    </span>
                                @elseif ($product->isLowStock())
                                    <span class="badge badge-soft-warning rounded-pill px-2 py-1" title="Min stock: {{ $product->min_stock }}">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="badge badge-soft-success rounded-pill px-2 py-1">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('products.show', $product) }}"
                                        class="btn btn-light btn-sm border"
                                        title="View Details"
                                    >
                                        <i class="bi bi-eye text-secondary"></i>
                                    </a>
                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="btn btn-light btn-sm border"
                                        title="Edit Product"
                                    >
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <form
                                        action="{{ route('products.destroy', $product) }}"
                                        method="POST"
                                        data-confirm-title="Delete Product"
                                        data-confirm="Delete '{{ $product->name }}' ({{ $product->sku }}) and all its stock movement history?"
                                        data-loading-text=""
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm border" title="Delete Product">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-50"></i>
                                    @if ($search !== '' || $categoryId !== '' || $status !== '')
                                        No products matched your active search or filter criteria.
                                    @else
                                        No products have been added yet.
                                    @endif
                                </div>
                                @if ($search !== '' || $categoryId !== '' || $status !== '')
                                    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm border mt-1">
                                        Reset Filters
                                    </a>
                                @else
                                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm mt-1">
                                        <i class="bi bi-plus-lg me-1"></i>Add First Product
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-4 py-3 border-top bg-light bg-opacity-50">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
