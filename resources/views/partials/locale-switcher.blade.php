@php
    $currentLocale = app()->getLocale();
@endphp

<div class="locale-switcher d-inline-flex align-items-center p-1 rounded-pill border bg-light" role="group" aria-label="{{ __('Language and Currency') }}">
    <form action="{{ route('locale.switch', 'en') }}" method="POST" data-no-loading class="m-0">
        @csrf
        <button
            type="submit"
            class="locale-btn {{ $currentLocale === 'en' ? 'active' : '' }}"
            title="English (USD - $)"
            {{ $currentLocale === 'en' ? 'disabled' : '' }}
        >
            <span>EN</span>
            <span class="locale-currency">$</span>
        </button>
    </form>

    <form action="{{ route('locale.switch', 'id') }}" method="POST" data-no-loading class="m-0">
        @csrf
        <button
            type="submit"
            class="locale-btn {{ $currentLocale === 'id' ? 'active' : '' }}"
            title="Bahasa Indonesia (IDR - Rp)"
            {{ $currentLocale === 'id' ? 'disabled' : '' }}
        >
            <span>ID</span>
            <span class="locale-currency">Rp</span>
        </button>
    </form>
</div>
