@extends('layouts.app')

@section('title', __('Edit Product'))
@section('page_title', __('Edit Product'))
@section('page_subtitle', __('Update specifications, pricing, and stock alert thresholds.'))

@section('page_actions')
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('products.update', $product) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('products._form', ['submitLabel' => __('Update Product')])
                </form>
            </div>
        </div>
    </div>
@endsection
