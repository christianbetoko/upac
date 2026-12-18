<div>
@if($enterprise && $enterprise->is_maintenance)
   <div class="alert alert-danger alert-dismissible fade show rounded-0 border-0 m-0 py-2 text-white bg-danger" role="alert" style="z-index: 1060; relative: position;">
    <div class="container d-flex align-items-center justify-content-center text-center font-weight-bold">
        <svg class="bi flex-shrink-0 me-2" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" role="img" aria-label="{{ __('Danger:') }}">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </svg>
        <div class="small sm:text-base fw-semibold">
            <strong>{{ __('Maintenance en cours :') }}</strong> {{ __('Ce site est actuellement en cours de développement. Certains liens et fonctionnalités peuvent ne pas fonctionner pour le moment.') }}
        </div>
        <button type="button" class="btn-close btn-close-white p-2.5" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
    </div>
</div>
@endif
    <!-- Header area start -->
    <header class="upac-header">
        <!-- Barre supérieure -->
        <div class="upac-topbar">
            <div class="upac-topbar-inner">
                <div class="upac-topbar-left">
                    <span class="upac-topbar-welcome"><i class="ri-graduation-cap-line" aria-hidden="true"></i> {{ __('Bienvenue à l\'Université Panafricaine du Congo') }}</span>
                    @if($enterprise?->phones())
                        <a class="upac-topbar-info" href="{{ $enterprise->telLink() }}"><i class="ri-phone-line" aria-hidden="true"></i> {{ $enterprise->phones()[0] }}</a>
                    @endif
                    @if($enterprise?->email)
                        <a class="upac-topbar-info" href="mailto:{{ $enterprise->email }}"><i class="ri-mail-line" aria-hidden="true"></i> {{ $enterprise->email }}</a>
                    @endif
                </div>
                <div class="upac-topbar-right">
                    <a href="{{ route('admission') }}"><i class="ri-file-list-3-line" aria-hidden="true"></i> {{ __('Admission') }}</a>
                    <a href="{{ route('faq') }}"><i class="ri-question-line" aria-hidden="true"></i> {{ __('Foire aux questions') }}</a>
                    @include('partials.lang-switch')
                    <a href="{{ url(config('app.ent_url')) }}" class="upac-topbar-ent" target="_blank" rel="noopener"><i class="ri-login-circle-line" aria-hidden="true"></i> {{ __('Se connecter') }}</a>
                </div>
            </div>
        </div>

        <!-- Navigation (version fixe au défilement) -->
        @include('livewire.components._navbar', ['sticky' => true])

        <!-- Navigation (haut de page) -->
        @include('livewire.components._navbar', ['sticky' => false])
    </header>
    <!-- Header area end -->

    @include('livewire.components._mobile-menu')
    @include('livewire.components._header-styles')
    <style>
        /* Bouton menu (tablette et mobile) : pilule « Menu » + icône animée */
        .upac-header .upac-burger {
            position: relative; display: inline-flex; align-items: center; gap: 10px; height: 48px; padding: 0 6px 0 18px;
            border: 0; border-radius: 50px; background: var(--upac-navy, #001F38); color: #fff; cursor: pointer; overflow: hidden; isolation: isolate;
            box-shadow: 0 10px 24px -12px rgba(0, 31, 56, .7); transition: transform .35s cubic-bezier(.34, 1.56, .64, 1), box-shadow .3s ease;
        }
        .upac-header .upac-burger::before {
            content: ''; position: absolute; inset: 0; z-index: -1; border-radius: inherit;
            background: linear-gradient(120deg, var(--upac-blue, #003A65), var(--upac-blue-2, #0B5A94));
            transform: translateX(-101%); transition: transform .45s cubic-bezier(.77, 0, .175, 1);
        }
        .upac-header .upac-burger:hover::before, .upac-header .upac-burger:focus-visible::before { transform: none; }
        .upac-header .upac-burger:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -12px rgba(0, 31, 56, .8); }
        .upac-header .upac-burger:active { transform: scale(.96); }
        .upac-header .upac-burger:focus-visible { outline: 3px solid rgba(253, 199, 47, .7); outline-offset: 3px; }

        .upac-burger-text { position: relative; display: grid; height: 18px; overflow: hidden; font-size: 14px; font-weight: 700; letter-spacing: .6px; line-height: 18px; text-transform: uppercase; }
        .upac-burger-text span { grid-area: 1 / 1; transition: transform .45s cubic-bezier(.77, 0, .175, 1); }
        .upac-burger-text span + span { transform: translateY(110%); }
        .upac-burger.is-open .upac-burger-text span:first-child { transform: translateY(-110%); }
        .upac-burger.is-open .upac-burger-text span + span { transform: none; }

        .upac-burger-icon { position: relative; display: block; flex: none; width: 36px; height: 36px; border-radius: 50%; background: var(--upac-yellow, #FDC72F); }
        .upac-burger-icon i { position: absolute; left: 10px; height: 2px; border-radius: 2px; background: var(--upac-navy, #001F38); transition: transform .45s cubic-bezier(.68, -.6, .32, 1.6), width .35s ease, top .35s ease, opacity .2s ease; }
        .upac-burger-icon i:nth-child(1) { top: 12px; width: 16px; }
        .upac-burger-icon i:nth-child(2) { top: 17px; width: 11px; }
        .upac-burger-icon i:nth-child(3) { top: 22px; width: 14px; }
        .upac-burger:hover .upac-burger-icon i { width: 16px; }
        .upac-burger:hover .upac-burger-icon i:nth-child(2) { animation: upac-burger-wave .9s ease infinite; }
        @keyframes upac-burger-wave { 0%, 100% { width: 16px; } 50% { width: 8px; } }
        .upac-burger.is-open .upac-burger-icon i { width: 16px; animation: none; }
        .upac-burger.is-open .upac-burger-icon i:nth-child(1) { top: 17px; transform: rotate(45deg); }
        .upac-burger.is-open .upac-burger-icon i:nth-child(2) { opacity: 0; transform: translateX(-8px); }
        .upac-burger.is-open .upac-burger-icon i:nth-child(3) { top: 17px; transform: rotate(-45deg); }

        @media (max-width: 400px) {
            .upac-header .upac-burger { padding-left: 6px; gap: 0; }
            .upac-burger-text { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .upac-header .upac-burger, .upac-header .upac-burger *, .upac-header .upac-burger::before { transition-duration: .01ms !important; animation: none !important; }
        }
    </style>
</div>
