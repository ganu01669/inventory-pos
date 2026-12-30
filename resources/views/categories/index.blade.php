@extends('layouts.app')

@section('title', __('Categories'))
@section('page_title', __('Categories'))
@section('page_subtitle', __('Organize your inventory products into clear groups.'))

@section('page_actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>{{ __('Add Category') }}</span>
    </a>
@endsection

@section('content')
    <!-- Search Bar Card -->
    <div class="card-clean p-3 mb-4 fade-up">
        <form action="{{ route('categories.index') }}" method="GET" class="row g-2 align-items-center" data-loading-text="{{ __('Searching...') }}">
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
                        placeholder="{{ __('Search category name or description...') }}"
                    >
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">{{ __('Search') }}</button>
                @if ($search !== '')
                    <a href="{{ route('categories.index') }}" class="btn btn-light border px-3">{{ __('Reset') }}</a>
                @endif
            </div>
            <div class="col-12 col-md-auto ms-md-auto text-muted small">
                {{ __('Total') }}: <span class="fw-semibold text-dark">{{ \App\Support\Currency::formatNumber($categories->total()) }}</span> {{ __('categories') }}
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
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th class="text-center">{{ __('Products') }}</th>
                        <th>{{ __('Created') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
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
                                    {{ \App\Support\Currency::formatNumber($category->products_count) }} {{ __('items') }}
                                </span>
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $category->created_at?->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-light btn-sm border"
                                        title="{{ __('Edit Category') }}"
                                    >
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>

                                    <form
                                        action="{{ route('categories.destroy', $category) }}"
                                        method="POST"
                                        data-confirm-title="{{ __('Delete Category') }}"
                                        data-confirm="{{ __('Are you sure you want to delete :name? This action cannot be undone.', ['name' => $category->name]) }}"
                                        data-loading-text=""
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm border" title="{{ __('Delete Category') }}">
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
                                        {{ __('No categories matched your search.') }}
                                    @else
                                        {{ __('No categories have been created yet.') }}
                                    @endif
                                </div>
                                @if ($search !== '')
                                    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm border mt-1">
                                        {{ __('Clear Search') }}
                                    </a>
                                @else
                                    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm mt-1">
                                        <i class="bi bi-plus-lg me-1"></i>{{ __('Create First Category') }}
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
