@extends('layouts.app')

@section('title', __('Edit Exchange Rate'))
@section('page_title', __('Edit Exchange Rate'))
@section('page_subtitle', __('Modify the conversion nominal, effective date, or activation status.'))

@section('page_actions')
    <a href="{{ route('exchange-rates.index') }}" class="btn btn-light btn-sm border px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('Back to List') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7 col-xl-6 fade-up">
            <div class="card-clean p-4">
                <form action="{{ route('exchange-rates.update', $exchangeRate) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('exchange-rates._form', ['submitLabel' => __('Update Exchange Rate')])
                </form>
            </div>
        </div>
    </div>
@endsection
