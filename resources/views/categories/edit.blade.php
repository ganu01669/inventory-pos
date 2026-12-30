@extends('layouts.app')

@section('title', __('Edit Category'))
@section('page_title', __('Edit Category'))
@section('page_subtitle', __('Update category details and description.'))

@section('page_actions')
    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7 col-xl-6 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('categories._form', ['submitLabel' => __('Update Category')])
                </form>
            </div>
        </div>
    </div>
@endsection
