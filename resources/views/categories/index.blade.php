@extends('layouts.app')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('page_subtitle', 'Organize your inventory products into clear groups.')

@section('page_actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Add Category</span>
    </a>
@endsection

@section('content')
    <!-- Search Bar Card -->
    <div class="card-clean p-3 mb-4 fade-up">
        <form action="{{ route('categories.index') }}" method="GET" class="row g-2 align-items-center" data-loading-text="Searching...">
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
                        placeholder="Search category name or description..."
                    >
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">Search</button>
                @if ($search !== '')
                    <a href="{{ route('categories.index') }}" class="btn btn-light border px-3">Reset</a>
                @endif
            </div>
            <div class="col-12 col-md-auto ms-md-auto text-muted small">
                Showing <span class="fw-semibold text-dark">{{ $categories->total() }}</span> {{ Str::plural('category', $categories->total()) }}
            </div>
        </form>
    </div>

    <!-- Categories Table Card -->
    <div class="card-clean overflow-hidden fade-up stagger-1">
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th class="text-center">Products</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="text-muted small">
                                {{ ($categories->firstItem() ?? 0) + $loop->index }}
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $category->name }}</div>
                                <code class="small text-muted">{{ $category->slug }}</code>
                            </td>
                            <td class="text-muted small" style="max-width: 340px;">
                                {{ $category->description ? Str::limit($category->description, 85) : '—' }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-primary rounded-pill px-2 py-1">
                                    {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                                </span>
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $category->created_at?->format('d M Y') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-light btn-sm border"
                                        title="Edit Category"
                                    >
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>

                                    <form
                                        action="{{ route('categories.destroy', $category) }}"
                                        method="POST"
                                        data-confirm-title="Delete Category"
                                        data-confirm="Are you sure you want to delete '{{ $category->name }}'? This action cannot be undone."
                                        data-loading-text=""
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm border" title="Delete Category">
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
                                    <i class="bi bi-tags fs-2 d-block mb-2 opacity-50"></i>
                                    @if ($search !== '')
                                        No categories matched "<strong>{{ $search }}</strong>".
                                    @else
                                        No categories have been created yet.
                                    @endif
                                </div>
                                @if ($search !== '')
                                    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm border mt-1">
                                        Clear Search
                                    </a>
                                @else
                                    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm mt-1">
                                        <i class="bi bi-plus-lg me-1"></i>Create First Category
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-4 py-3 border-top bg-light bg-opacity-50">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
