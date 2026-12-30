@extends('layouts.app')

@section('title', __('Add Exchange Rate'))
@section('page_title', __('Add Exchange Rate'))
@section('page_subtitle', __('Define a new USD to IDR conversion rate nominal.'))

@section('page_actions')
    <a href="{{ route('exchange-rates.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7 col-xl-6 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('exchange-rates.store') }}" method="POST" novalidate>
                    @csrf
                    @include('exchange-rates._form', ['submitLabel' => __('Save Exchange Rate')])
                </form>
            </div>
        </div>
    </div>
@endsection
