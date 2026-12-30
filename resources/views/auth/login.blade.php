@extends('layouts.guest')

@section('title', __('Sign In'))

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">{{ __('Welcome back') }}</h1>
        <p class="text-muted small mb-0">{{ __('Sign in to manage your products and stock movements.') }}</p>
    </div>

    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">{{ __('Email Address') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="admin@inventory.test"
                required
                autofocus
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
                    placeholder="{{ __('Enter your password') }}"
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

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-muted" for="remember">
                    {{ __('Remember me') }}
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 mb-3" data-loading-text="{{ __('Signing in...') }}">
            {{ __('Sign In') }}
        </button>
    </form>

    <div class="bg-light border rounded-3 p-2 px-3 mb-3 small text-muted">
        <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1 text-primary"></i>{{ __('Demo Credentials') }}</div>
        <div>Email: <code class="text-dark">admin@inventory.test</code></div>
        <div>{{ __('Password') }}: <code class="text-dark">password</code></div>
    </div>

    <div class="text-center small text-muted">
        {{ __("Don't have an account?") }}
        <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">{{ __('Create one') }}</a>
    </div>
@endsection
