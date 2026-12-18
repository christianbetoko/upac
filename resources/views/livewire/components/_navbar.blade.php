{{-- Barre de navigation principale. Rendue deux fois : en haut de page, et en version « collante » (#rs-sticky-header) qui apparaît au défilement. --}}
@php
    $logo = $enterprise?->logo_without_bg ? asset('storage/' . $enterprise->logo_without_bg) : asset('assets/images/logo.png');
@endphp
<div @if($sticky) id="rs-sticky-header" @endif class="upac-nav {{ $sticky ? 'rs-sticky-header is-sticky' : 'is-static' }}">
    <div class="upac-nav-inner">
        <a href="{{ route('home') }}" class="upac-brand" aria-label="Accueil — {{ $enterprise?->name ?? 'Université Panafricaine du Congo' }}">
            <span class="upac-brand-logo"><img src="{{ $logo }}" alt="" width="56" height="60"></span>
            <span class="upac-brand-text">
                <strong>{{ __('U.PA.C') }}</strong>
                <small>{{ __('Université Panafricaine') }}<br>{{ __('du Congo') }}</small>
            </span>
        </a>

        <nav @if($sticky) id="mobile-menu" @else id="mobile-menu-two" @endif class="main-menu upac-menu" aria-label="{{ __('Navigation principale') }}">
            <livewire:components.menu />
        </nav>

        <div class="upac-nav-actions">
            <a class="upac-nav-cta" href="{{ route('admission') }}">
                <span>{{ __('Admission') }}</span>
                <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
            </a>
            <div class="header-hamburger sidebar-toggle">
                <button class="header-bar-icon upac-hamburger" type="button" aria-label="{{ __('Ouvrir le menu') }}" aria-controls="upac-offcanvas" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</div>
