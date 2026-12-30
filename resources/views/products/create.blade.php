@extends('layouts.app')

@section('title', __('Add Product'))
@section('page_title', __('Add Product'))
@section('page_subtitle', __('Register a new item into your inventory catalog.'))

@section('page_actions')
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('products.store') }}" method="POST" novalidate>
                    @csrf
                    @include('products._form', ['submitLabel' => __('Create Product')])
                </form>
            </div>
        </div>
    </div>
@endsection
