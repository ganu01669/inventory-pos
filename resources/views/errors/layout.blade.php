<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}?v={{ filemtime(public_path('assets/css/app.css')) }}" rel="stylesheet">
</head>
<body class="guest-bg d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 text-center">
                <div class="auth-card p-4 p-sm-5 fade-up">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle badge-soft-primary mb-3 error-float" style="width: 68px; height: 68px;">
                        <i class="bi @yield('icon', 'bi-exclamation-circle') fs-2"></i>
                    </div>

                    <div class="text-primary fw-bold small text-uppercase mb-1" style="letter-spacing: 0.08em;">
                        {{ __('Error') }} @yield('code')
                    </div>
                    <h1 class="h4 fw-bold text-dark mb-2">@yield('title')</h1>
                    <p class="text-muted small mb-4">
                        @yield('message')
                    </p>

                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="javascript:history.back()" class="btn btn-light border px-3">
                            <i class="bi bi-arrow-left me-1"></i>{{ __('Go Back') }}
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-primary px-4">
                            <i class="bi bi-house-door me-1"></i>{{ __('Back to Home') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
