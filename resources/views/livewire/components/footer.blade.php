@php
    $pageLabels = [
        'a-propos' => 'À propos de l\'UPAC',
        'historique' => 'Notre histoire',
        'mot-du-president' => 'Mot du Président',
        'mot-du-recteur' => 'Mot du Recteur',
        'organisation-administrative' => 'Organisation',
        'infrastructures' => 'Nos infrastructures',
        'alumni' => 'Nos alumni',
    ];
    $phones = $enterprise?->phones() ?? [];
@endphp

<footer class="upac-ft">
    @unless(request()->routeIs('home', 'admission'))
        <div class="container">
            <div class="upac-ft-cta">
                <div>
                    <span class="upac-ft-cta-badge"><span></span> {{ __('Inscriptions :year ouvertes', ['year' => $academicYear . '-' . ($academicYear + 1)]) }}</span>
                    <h2>{{ __('Prêt à rejoindre') }} <em>{{ __('l\'UPAC') }}</em> ?</h2>
                </div>
                <div class="upac-ft-cta-btns">
                    <a href="{{ route('admission') }}" class="upac-ft-btn is-yellow">{{ __('Je m\'inscris') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                    <a href="{{ route('contact') }}" class="upac-ft-btn is-glass">{{ __('Nous contacter') }}</a>
                </div>
            </div>
        </div>
    @endunless

    <!-- Newsletter -->
    <div class="container">
        <div class="upac-ft-newsletter">
            <livewire:components.newsletter-form variant="footer" source="footer" :key="'nl-footer'" />
        </div>
    </div>

    <div class="container">
        <div class="upac-ft-main">
            <div class="upac-ft-brand">
                <a href="{{ route('home') }}" class="upac-ft-logo" aria-label="{{ __('Accueil') }}">
                    @if($enterprise?->logo_without_bg)
                        <img src="{{ asset('storage/' . $enterprise->logo_without_bg) }}" alt="{{ $enterprise->name }}" width="76" height="76">
                    @endif
                    <span>
                        <strong>{{ __('U.PA.C') }}</strong>
                        <small>{{ __('Université Panafricaine du Congo') }}</small>
                    </span>
                </a>
                <p>{{ __('Pionnière du système LMD en RDC, l\'UPAC forme depuis 2010 une élite compétente, engagée et ouverte sur l\'Afrique et le monde.') }}</p>
                @if($enterprise?->slogan)
                    <span class="upac-ft-slogan">{{ str_replace('-', ' · ', $enterprise->slogan) }}</span>
                @endif

                <ul class="upac-ft-contact">
                    @if($enterprise?->address)
                        <li><i class="ri-map-pin-2-line" aria-hidden="true"></i><span>{{ $enterprise->address }}</span></li>
                    @endif
                    @foreach($phones as $phone)
                        <li><i class="ri-phone-line" aria-hidden="true"></i><a href="{{ $enterprise->telLink($phone) }}">{{ $phone }}</a></li>
                    @endforeach
                    @if($enterprise?->email)
                        <li><i class="ri-mail-line" aria-hidden="true"></i><a href="mailto:{{ $enterprise->email }}">{{ $enterprise->email }}</a></li>
                    @endif
                </ul>

                @if($socials->isNotEmpty())
                    <div class="upac-ft-socials">
                        @foreach($socials as $social)
                            <a href="{{ $social->url }}" target="_blank" rel="noopener" aria-label="{{ $social->name }}"><i class="{{ $social->icon }}" aria-hidden="true"></i></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <nav class="upac-ft-col" aria-label="{{ __('Formations') }}">
                <h3>{{ __('Formations') }}</h3>
                <ul>
                    @foreach($departments as $department)
                        <li><a href="{{ route('filiere', $department->slug) }}">{{ $department->tr('name') }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav class="upac-ft-col" aria-label="{{ __('L\'université') }}">
                <h3>{{ __('L\'université') }}</h3>
                <ul>
                    @foreach($pages as $page)
                        <li><a href="{{ route('page', $page->slug) }}">{{ isset($pageLabels[$page->slug]) ? __($pageLabels[$page->slug]) : $page->tr('title') }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav class="upac-ft-col" aria-label="{{ __('Liens utiles') }}">
                <h3>{{ __('Liens utiles') }}</h3>
                <ul>
                    <li><a href="{{ route('admission') }}">{{ __('Admission') }}</a></li>
                    <li><a href="{{ route('communiques') }}">{{ __('Communiqués') }}</a></li>
                    <li><a href="{{ route('events') }}">{{ __('Événements') }}</a></li>
                    <li><a href="{{ route('blog') }}">{{ __('Actualités') }}</a></li>
                    <li><a href="{{ route('page', 'frais-et-bourses') }}#comment-payer">{{ __('Comment payer ?') }}</a></li>
                    <li><a href="{{ route('faq') }}">{{ __('Foire aux questions') }}</a></li>
                    <li><a href="{{ route('orientation') }}">{{ __('Quelle filière pour moi ?') }}</a></li>
                    <li><a href="{{ route('careers') }}">{{ __('Carrières : stages et emplois') }}</a></li>
                    <li><a href="{{ route('verification') }}">{{ __('Vérifier un diplôme') }}</a></li>
                    <li><a href="{{ route('access') }}">{{ __('Plan d\'accès') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ __('Contact') }}</a></li>
                    <li><a href="{{ url(config('app.ent_url')) }}" target="_blank" rel="noopener">{{ __('Espace étudiant') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="upac-ft-wordmark" aria-hidden="true">{{ __('U.PA.C') }}</div>

    <div class="upac-ft-bottom">
        <div class="container">
            <div class="upac-ft-bottom-inner">
                <p>{{ __('© :year Université Panafricaine du Congo. Tous droits réservés.', ['year' => now()->year]) }}</p>
                <nav class="upac-ft-legal" aria-label="{{ __('Informations légales') }}">
                    <a href="{{ route('page', 'conditions-d-utilisation') }}">{{ __('Conditions d\'utilisation') }}</a>
                    <a href="{{ route('page', 'politique-de-confidentialite') }}">{{ __('Confidentialité') }}</a>
                    <a href="{{ route('sitemap') }}">{{ __('Plan du site') }}</a>
                </nav>
                @if($enterprise?->show_credit ?? true)
                <p>{{ __('Développé par') }} <a target="_blank" rel="noopener" href="https://christianbetoko.dev">{{ __('Christian Betoko') }}</a></p>
                @endif
            </div>
        </div>
    </div>

    <style>
        .upac-ft { --blue: var(--rs-theme-blue, var(--upac-blue)); --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --red: var(--upac-red); --navy: var(--upac-navy); position: relative; overflow: hidden; background: var(--navy); color: rgba(255,255,255,.7); }
        .upac-ft::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 5px; background: linear-gradient(90deg, var(--blue) 0 33.3%, var(--yellow) 33.3% 66.6%, var(--red) 66.6%); z-index: 2; }
        .upac-ft::after { content: ""; position: absolute; width: 700px; height: 700px; right: -260px; top: -320px; border-radius: 50%; background: radial-gradient(circle, rgba(0,94,160,.4), transparent 65%); pointer-events: none; }
        .upac-ft .container { position: relative; z-index: 1; }
        .upac-ft a { color: rgba(255,255,255,.78); transition: color .25s; }
        .upac-ft a:hover { color: var(--yellow); }

        /* Appel à l'inscription */
        .upac-ft-newsletter { padding-top: 60px; }
        .upac-ft-cta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 24px; padding: 70px 0 60px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .upac-ft-cta-badge { display: inline-flex; align-items: center; gap: 9px; padding: 7px 14px; border-radius: 30px; background: rgba(255,255,255,.08); color: #fff; font-size: 13px; font-weight: 700; }
        .upac-ft-cta-badge span { width: 8px; height: 8px; border-radius: 50%; background: #3ee07f; box-shadow: 0 0 0 4px rgba(62,224,127,.2); }
        .upac-ft-cta h2 { margin: 14px 0 0; font-size: clamp(30px, 3.6vw, 46px); color: #fff; }
        .upac-ft-cta h2 em { color: var(--yellow); }
        .upac-ft-cta-btns { display: flex; flex-wrap: wrap; gap: 12px; }
        .upac-ft-btn { display: inline-flex; align-items: center; gap: 9px; padding: 15px 26px; border-radius: 50px; font-weight: 700; font-size: 15.5px; transition: transform .3s, background-color .3s, color .3s; }
        .upac-ft-btn:hover { transform: translateY(-2px); }
        .upac-ft .upac-ft-btn.is-yellow { background: var(--yellow); color: var(--navy); }
        .upac-ft .upac-ft-btn.is-yellow:hover { background: #fff; color: var(--navy); }
        .upac-ft .upac-ft-btn.is-glass { border: 1px solid rgba(255,255,255,.3); color: #fff; }
        .upac-ft .upac-ft-btn.is-glass:hover { background: #fff; color: var(--navy); }

        /* Colonnes */
        .upac-ft-main { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 50px; padding: 80px 0 40px; }
        .upac-ft-logo { display: inline-flex; align-items: center; gap: 14px; }
        .upac-ft-logo img { width: 76px; height: 76px; object-fit: contain; }
        .upac-ft-logo strong { display: block; font-family: var(--rs-ff-title); font-size: 26px; letter-spacing: 1px; color: #fff; }
        .upac-ft-logo small { display: block; font-size: 11px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: rgba(255,255,255,.6); }
        .upac-ft-brand > p { margin: 22px 0 14px; max-width: 400px; font-size: 15.5px; line-height: 1.7; color: rgba(255,255,255,.7); }
        .upac-ft-slogan { display: inline-block; padding: 6px 14px; border-radius: 30px; border: 1px solid rgba(253,199,47,.4); color: var(--yellow); font-size: 12.5px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; }
        .upac-ft-contact { list-style: none; margin: 26px 0 0; padding: 0; display: grid; gap: 12px; }
        .upac-ft-contact li { display: flex; gap: 12px; align-items: flex-start; font-size: 15px; line-height: 1.5; }
        .upac-ft-contact i { display: inline-flex; flex: none; width: 34px; height: 34px; align-items: center; justify-content: center; border-radius: 10px; background: rgba(255,255,255,.07); color: var(--yellow); font-size: 17px; }
        .upac-ft-contact span, .upac-ft-contact a { padding-top: 6px; }
        .upac-ft-socials { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
        .upac-ft .upac-ft-socials a { display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid rgba(255,255,255,.18); color: #fff; font-size: 18px; transition: background-color .3s, color .3s, transform .3s, border-color .3s; }
        .upac-ft .upac-ft-socials a:hover { background: var(--yellow); border-color: var(--yellow); color: var(--navy); transform: translateY(-3px); }
        .upac-ft-col h3 { position: relative; margin: 6px 0 24px; padding-bottom: 14px; font-size: 19px; color: #fff; }
        .upac-ft-col h3::after { content: ""; position: absolute; left: 0; bottom: 0; width: 34px; height: 3px; border-radius: 3px; background: var(--yellow); }
        .upac-ft-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 11px; }
        .upac-ft-col a { position: relative; display: inline-flex; align-items: center; gap: 5px; font-size: 15px; line-height: 1.45; transition: color .25s, transform .25s; }
        .upac-ft-col a::before { content: ""; width: 0; height: 2px; margin-right: 0; background: var(--yellow); transition: width .25s, margin-right .25s; }
        .upac-ft-col a:hover { transform: translateX(2px); }
        .upac-ft-col a:hover::before { width: 12px; margin-right: 6px; }

        /* Signature géante */
        .upac-ft-wordmark { position: relative; z-index: 0; margin: 10px 0 -0.18em; text-align: center; font-family: var(--rs-ff-title); font-weight: 800; font-size: clamp(90px, 20vw, 300px); line-height: .9; letter-spacing: .04em; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,.1); background: linear-gradient(180deg, rgba(255,255,255,.08), transparent 80%); -webkit-background-clip: text; background-clip: text; user-select: none; pointer-events: none; }

        /* Bas de page */
        .upac-ft-bottom { position: relative; z-index: 1; background: rgba(0,0,0,.25); }
        .upac-ft-bottom-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 24px; padding: 20px 0; }
        .upac-ft-bottom p { margin: 0; font-size: 14px; color: rgba(255,255,255,.6); }
        .upac-ft-bottom a { color: #fff; font-weight: 600; }
        .upac-ft-legal { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 20px; }
        .upac-ft-bottom .upac-ft-legal a { color: rgba(255,255,255,.75); font-size: 14px; font-weight: 500; }
        .upac-ft-bottom .upac-ft-legal a:hover { color: var(--yellow); }

        @media (max-width: 1199px) {
            .upac-ft-main { grid-template-columns: 1fr 1fr 1fr; }
            .upac-ft-brand { grid-column: 1 / -1; }
        }
        @media (max-width: 767px) {
            .upac-ft-cta { padding: 50px 0 40px; }
            .upac-ft-main { grid-template-columns: 1fr 1fr; gap: 36px 24px; padding: 56px 0 30px; }
            .upac-ft-main > .upac-ft-col:last-child { grid-column: 1 / -1; }
            .upac-ft-main > .upac-ft-col:last-child ul { grid-template-columns: 1fr 1fr; }
            .upac-ft-bottom-inner { justify-content: center; text-align: center; }
        }
    </style>
</footer>
