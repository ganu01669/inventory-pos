@extends('layouts.app')

@section('title', __('Add Category'))
@section('page_title', __('Add Category'))
@section('page_subtitle', __('Create a new product category for your inventory.'))

@section('page_actions')
    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7 col-xl-6 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('categories.store') }}" method="POST" novalidate>
                    @csrf
                    @include('categories._form', ['submitLabel' => __('Create Category')])
                </form>
            </div>
        </div>
    </div>
@endsection
