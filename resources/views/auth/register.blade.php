@extends('layouts.guest')

@section('title', __('Create Account'))

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">{{ __('Create an account') }}</h1>
        <p class="text-muted small mb-0">{{ __('Set up your profile to start tracking inventory.') }}</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">{{ __('Full Name') }}</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="John Carter"
                required
                autofocus
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">{{ __('Email Address') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="john@inventory.test"
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">{{ __('Password') }}</label>
            <div class="input-group">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="{{ __('Minimum 8 characters') }}"
                    required
                >
                <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="{{ __('Toggle password visibility') }}">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold">{{ __('Confirm Password') }}</label>
            <div class="input-group">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="{{ __('Re-enter your password') }}"
                    required
                >
                <button type="button" class="btn btn-outline-secondary" data-toggle-password="password_confirmation" aria-label="{{ __('Toggle password confirmation visibility') }}">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 mb-3" data-loading-text="{{ __('Creating account...') }}">
            {{ __('Create Account') }}
        </button>
    </form>

    <div class="text-center small text-muted">
        {{ __('Already registered?') }}
        <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">{{ __('Sign in') }}</a>
    </div>
@endsection
