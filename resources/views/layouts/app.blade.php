<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Mini Inventory') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}?v={{ filemtime(public_path('assets/css/app.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>

    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="app-sidebar p-3" id="appSidebar">
            <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center gap-2 text-decoration-none text-white px-2 py-2 mb-4">
                <span class="brand-mark">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                <div>
                    <div class="fw-bold lh-sm">Mini Inventory</div>
                    <small class="text-secondary" style="font-size: 0.75rem;">Stock Management</small>
                </div>
            </a>

            <div class="text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                Main Menu
            </div>

            <nav class="nav flex-column sidebar-nav mb-auto">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                @if (Route::has('categories.index'))
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill"></i>
                        <span>Categories</span>
                    </a>
                @else
                    <span class="nav-link disabled" title="Available in Stage 4">
                        <i class="bi bi-tags-fill"></i>
                        <span>Categories</span>
                    </span>
                @endif

                @if (Route::has('products.index'))
                    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i>
                        <span>Products</span>
                    </a>
                @else
                    <span class="nav-link disabled" title="Available in Stage 5">
                        <i class="bi bi-boxes"></i>
                        <span>Products</span>
                    </span>
                @endif

                @if (Route::has('stock-movements.index'))
                    <a href="{{ route('stock-movements.index') }}" class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Stock Movements</span>
                    </a>
                @else
                    <span class="nav-link disabled" title="Available in Stage 6">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Stock Movements</span>
                    </span>
                @endif
            </nav>

            <div class="border-top border-secondary border-opacity-25 pt-3 mt-3">
                <div class="d-flex align-items-center gap-2 px-2 mb-3">
                    <div class="rounded-circle bg-primary bg-opacity-25 text-white d-inline-flex align-items-center justify-content-center fw-semibold" style="width: 36px; height: 36px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-white fw-medium text-truncate small">{{ auth()->user()->name }}</div>
                        <div class="text-secondary text-truncate" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" data-loading-text="Signing out...">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2 opacity-75">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="app-main">
            <header class="app-topbar px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-light border d-lg-none" data-toggle-sidebar aria-label="Toggle Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-muted small mb-0">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @yield('page_actions')
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>

            <footer class="px-4 py-3 text-muted small border-top bg-white d-flex flex-wrap justify-content-between align-items-center">
                <span>&copy; {{ date('Y') }} Mini Inventory Management</span>
                <span class="text-secondary">Built with Laravel &amp; Bootstrap 5</span>
            </footer>
        </div>
    </div>

    <!-- Reusable Confirmation Modal -->
    <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="confirmModalTitle">Confirm Action</h5>
                    <p class="text-muted small mb-4" id="confirmModalMessage">Are you sure you want to proceed?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger px-3" id="confirmModalProceed">Yes, Proceed</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
    @stack('scripts')
</body>
</html>
