<!DOCTYPE html>
<html
    lang="{{ app()->getLocale() }}"
    data-processing-text="{{ __('Processing...') }}"
    data-empty-search-text="{{ __('No matching results found') }}"
>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Sign In')) — {{ config('app.name', 'Mini Inventory') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}?v={{ filemtime(public_path('assets/css/app.css')) }}" rel="stylesheet">
</head>
<body class="guest-bg d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
                    <a href="{{ url('/') }}" class="brand-link text-decoration-none d-inline-flex align-items-center gap-2">
                        <span class="brand-mark">
                            <i class="bi bi-box-seam-fill"></i>
                        </span>
                        <span class="fs-5 fw-bold text-dark">Mini Inventory</span>
                    </a>
                    @include('partials.locale-switcher')
                </div>

                @include('partials.alerts')

                <div class="auth-card p-4 p-sm-4 fade-up stagger-1">
                    @yield('content')
                </div>

                <p class="text-center text-muted small mt-4 mb-0 fade-up stagger-2">
                    &copy; {{ date('Y') }} Mini Inventory Management
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
