@php
    // Diapositives : celles de l'administration, sinon des diapositives de repli.
    // La description sert d'accroche si elle est courte, de paragraphe sinon.
    $heroSlides = $slides->isNotEmpty()
        ? $slides->values()->map(fn ($s) => [
            'image' => asset('storage/' . $s->image),
            'kicker' => $s->description && mb_strlen($s->description) <= 70 ? $s->description : null,
            'title' => $s->name,
            'text' => $s->description && mb_strlen($s->description) > 70 ? $s->description : null,
            'link' => $s->link,
            'cta' => 'Découvrir',
        ])
        : collect([
            ['image' => asset('storage/pages/seed/amphitheatre.jpg'), 'kicker' => 'Université Panafricaine du Congo', 'title' => 'Former l\'élite qui bâtira l\'Afrique de demain', 'text' => 'Des formations exigeantes, des enseignants de haut niveau et un suivi personnalisé pour révéler votre potentiel.', 'link' => route('page', 'a-propos'), 'cta' => 'Découvrir l\'UPAC'],
            ['image' => asset('storage/pages/seed/salle-informatique.jpg'), 'kicker' => 'Apprendre en pratiquant', 'title' => 'Des laboratoires et des salles équipées', 'text' => 'Informatique, sciences, économie, droit : chaque filière allie théorie et pratique pour préparer au monde professionnel.', 'link' => '#formations', 'cta' => 'Voir les formations'],
            ['image' => asset('storage/pages/seed/facade-upac.jpg'), 'kicker' => 'Pionnière du système LMD en RDC', 'title' => 'Élitisme, innovation, épanouissement', 'text' => 'Un établissement agréé par l\'État, des diplômes Licence-Master-Doctorat et une communauté ouverte sur l\'Afrique et le monde.', 'link' => route('page', 'a-propos'), 'cta' => 'Notre histoire'],
            ['image' => asset('storage/pages/seed/salle-de-cours.jpg'), 'kicker' => 'Cours de jour & du soir', 'title' => 'Étudiez à votre rythme, même en travaillant', 'text' => 'Deux vacations pour concilier études et vie professionnelle, avec le même niveau d\'exigence.', 'link' => route('admission'), 'cta' => 'Déposer mon dossier'],
        ]);
    $shortFaculty = fn ($name) => (string) \Illuminate\Support\Str::of($name)->replaceMatches('/^Facult\x{e9}\s+(de\s+la\s+|de\s+l\'|des\s+|de\s+|du\s+)?/iu', '')->ucfirst();
    $isExternal = fn ($url) => $url && ! str_starts_with($url, url('/')) && ! str_starts_with($url, '/');
    $year = $academicYear . '-' . ($academicYear + 1);
    $reasons = [
        ['ri-flag-2-line', 'Pionnière du LMD', 'Engagée dès sa fondation dans le système Licence-Master-Doctorat, dont elle est un laboratoire en RDC.'],
        ['ri-medal-line', 'Un enseignement d\'élite', 'Des enseignants de haut niveau et des classes à effectif réduit pour un vrai degré d\'interaction.'],
        ['ri-user-heart-line', 'Un suivi personnalisé', 'Chaque étudiant est accompagné et encadré tout au long de son parcours.'],
        ['ri-flask-line', 'Des laboratoires', 'Des laboratoires de recherche et des salles équipées pour apprendre en pratiquant.'],
        ['ri-global-line', 'Un diplôme reconnu', 'Un établissement agréé par l\'État congolais et des diplômes conformes au système LMD.'],
        ['ri-sun-line', 'Jour & soir', 'Deux vacations pour étudier tout en travaillant, à votre rythme.'],
    ];
    $marquee = ['Inscriptions ' . $year . ' ouvertes', 'Pionnière du système LMD', 'Cours de jour & du soir', 'Diplômes agréés par l\'État', 'Une communauté panafricaine', 'Laboratoires de recherche'];
@endphp

<div class="upac-hm">
    <main>

        {{-- ============ SLIDER D'ACCUEIL ============ --}}
        @php($slideCount = $heroSlides->count())
        <section class="upac-hs" wire:ignore aria-roledescription="carrousel" aria-label="{{ __('À la une') }}"
                 x-data="{
                    i: 0, n: {{ $slideCount }}, delay: 7000, elapsed: 0, last: null,
                    paused: false, hover: false, reduce: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                    touchX: null,
                    init() {
                        this.$el.setAttribute('data-ready', '');
                        if (this.n < 2) return;
                        const tick = (t) => {
                            if (this.last !== null && !this.paused && !this.hover) {
                                this.elapsed += t - this.last;
                                if (this.elapsed >= this.delay) this.go(this.i + 1);
                            }
                            this.last = t;
                            this.$el.style.setProperty('--hs-p', Math.min(1, this.elapsed / this.delay));
                            requestAnimationFrame(tick);
                        };
                        requestAnimationFrame(tick);
                        document.addEventListener('visibilitychange', () => { this.last = null; });
                    },
                    go(k) { this.i = (k + this.n) % this.n; this.elapsed = 0; },
                    next() { this.go(this.i + 1); },
                    prev() { this.go(this.i - 1); },
                    swipeStart(e) { this.touchX = e.touches[0].clientX; },
                    swipeEnd(e) { if (this.touchX === null) return; const dx = e.changedTouches[0].clientX - this.touchX; if (Math.abs(dx) > 50) dx < 0 ? this.next() : this.prev(); this.touchX = null; },
                 }"
                 @keydown.arrow-right="next()" @keydown.arrow-left="prev()"
                 @touchstart.passive="swipeStart($event)" @touchend.passive="swipeEnd($event)">

            <!-- Photos -->
            <div class="upac-hs-media" aria-hidden="true">
                @foreach($heroSlides as $k => $slide)
                    <div class="upac-hs-img" :class="{ 'is-active': i === {{ $k }} }" @if($k === 0) data-first @endif
                         style="background-image: url('{{ $slide['image'] }}')"></div>
                @endforeach
                <div class="upac-hs-shade"></div>
                <span class="upac-hs-ring"></span>
            </div>

            <div class="container upac-hs-inner">
                <!-- Textes (empilés dans la même cellule : la hauteur suit le plus long) -->
                <div class="upac-hs-stack">
                    @foreach($heroSlides as $k => $slide)
                        <div class="upac-hs-slide" :class="{ 'is-active': i === {{ $k }} }" @if($k === 0) data-first @endif
                             role="group" aria-roledescription="diapositive" aria-label="{{ $k + 1 }} sur {{ $slideCount }}"
                             :aria-hidden="i !== {{ $k }}" :inert="i !== {{ $k }}">
                            @if($k === 0)
                                <span class="upac-hs-live"><span aria-hidden="true"></span> {{ __('Inscriptions :year ouvertes', ['year' => $year]) }}</span>
                            @endif
                            @if($slide['kicker'])
                                <span class="upac-hs-kicker">{{ $slide['kicker'] }}</span>
                            @endif
                            @if($k === 0)
                                <h1 class="upac-hs-title">{{ $slide['title'] }}</h1>
                            @else
                                <h2 class="upac-hs-title">{{ $slide['title'] }}</h2>
                            @endif
                            @if($slide['text'])
                                <p class="upac-hs-text">{{ $slide['text'] }}</p>
                            @endif
                            <div class="upac-hs-btns">
                                <a class="upac-hm-btn is-yellow" href="{{ route('admission') }}">{{ __('Candidater maintenant') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                                @if($slide['link'])
                                    <a class="upac-hm-btn is-glass" href="{{ $slide['link'] }}" @if($isExternal($slide['link'])) target="_blank" rel="noopener" @endif>{{ $slide['cta'] }}</a>
                                @else
                                    <a class="upac-hm-btn is-glass" href="#formations">{{ __('Nos formations') }}</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

            @if($slideCount > 1)
                <!-- Navigation -->
                <div class="upac-hs-navwrap">
                    <div class="container">
                    <div class="upac-hs-nav">
                        <div class="upac-hs-tabs" role="tablist" aria-label="{{ __('Choisir une diapositive') }}">
                            @foreach($heroSlides as $k => $slide)
                                <button type="button" role="tab" class="upac-hs-tab" :class="{ 'is-active': i === {{ $k }}, 'is-done': i > {{ $k }} }"
                                        :aria-selected="i === {{ $k }}" @click="go({{ $k }})">
                                    <span class="upac-hs-tab-num">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="upac-hs-tab-title">{{ $slide['title'] }}</span>
                                    <span class="upac-hs-tab-bar"><span></span></span>
                                </button>
                            @endforeach
                        </div>
                        <div class="upac-hs-controls">
                            <span class="upac-hs-count"><b x-text="String(i + 1).padStart(2, '0')">01</b> / {{ str_pad($slideCount, 2, '0', STR_PAD_LEFT) }}</span>
                            <button type="button" @click="prev()" aria-label="{{ __('Diapositive précédente') }}"><i class="ri-arrow-left-line" aria-hidden="true"></i></button>
                            <button type="button" @click="paused = !paused" :aria-label="paused ? @js(__('Reprendre le défilement')) : @js(__('Mettre en pause le défilement'))" :class="{ 'is-paused': paused }">
                                <i :class="paused ? 'ri-play-fill' : 'ri-pause-fill'" aria-hidden="true"></i>
                            </button>
                            <button type="button" @click="next()" aria-label="{{ __('Diapositive suivante') }}"><i class="ri-arrow-right-line" aria-hidden="true"></i></button>
                        </div>
                    </div>
                    </div>
                </div>
            @endif

            <a href="#formations" class="upac-hs-scroll" aria-label="{{ __('Défiler vers les formations') }}"><span></span></a>
        </section>

        {{-- ============ ACCÈS RAPIDES ============ --}}
        <div class="upac-hm-quick">
            <div class="container">
                <div class="upac-hm-quick-grid upac-reveal">
                    <a href="{{ route('admission') }}" class="upac-hm-quick-item is-primary">
                        <i class="ri-user-add-line" aria-hidden="true"></i>
                        <span><strong>{{ __('Admission') }}</strong><small>{{ __('Inscriptions :year ouvertes', ['year' => $year]) }}</small></span>
                        <i class="ri-arrow-right-up-line upac-hm-quick-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="#formations" class="upac-hm-quick-item">
                        <i class="ri-graduation-cap-line" aria-hidden="true"></i>
                        <span><strong>{{ __('Nos formations') }}</strong><small>{{ $departments->count() }} filières en LMD</small></span>
                        <i class="ri-arrow-right-up-line upac-hm-quick-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('communiques') }}" class="upac-hm-quick-item">
                        <i class="ri-megaphone-line" aria-hidden="true"></i>
                        <span><strong>{{ __('Communiqués') }}</strong><small>{{ __('Informations officielles') }}</small></span>
                        <i class="ri-arrow-right-up-line upac-hm-quick-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url(config('app.ent_url')) }}" target="_blank" rel="noopener" class="upac-hm-quick-item">
                        <i class="ri-door-open-line" aria-hidden="true"></i>
                        <span><strong>{{ __('Espace étudiant') }}</strong><small>{{ __('Cours, notes et suivi') }}</small></span>
                        <i class="ri-arrow-right-up-line upac-hm-quick-arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- ============ BANDEAU DÉFILANT ============ --}}
        <div class="upac-hm-marquee" aria-hidden="true">
            <div class="upac-hm-marquee-track">
                @foreach([1, 2] as $copy)
                    @foreach($marquee as $item)
                        <span>{{ $item }}</span><i class="ri-star-s-fill"></i>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- ============ L'UPAC EN BREF ============ --}}
        <section class="upac-hm-section upac-hm-intro">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="upac-hm-collage upac-reveal">
                            <figure class="upac-hm-collage-main"><img src="{{ asset('storage/pages/seed/facade-upac.jpg') }}" alt="{{ __('Le campus de l\'UPAC à Mont-Ngafula') }}" loading="lazy"></figure>
                            <figure class="upac-hm-collage-small"><img src="{{ asset('storage/pages/seed/amphitheatre.jpg') }}" alt="{{ __('Un amphithéâtre de l\'UPAC') }}" loading="lazy"></figure>
                            <div class="upac-hm-collage-badge">
                                <strong>2010</strong>
                                <span>{{ __('Agréée par l\'État congolais') }}</span>
                            </div>
                            <div class="upac-hm-collage-chip"><i class="ri-shield-check-line" aria-hidden="true"></i> {{ __('Diplômes conformes LMD') }}</div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="upac-hm-head upac-reveal" style="--d: 100ms">
                            <span class="upac-hm-eyebrow">{{ __('L\'UPAC en bref') }}</span>
                            <h2 class="upac-hm-title">{{ __('Une université') }} <em>{{ __('panafricaine') }}</em> {{ __('au cœur de Kinshasa') }}</h2>
                        </div>
                        <div class="upac-reveal" style="--d: 180ms">
                            <p class="upac-hm-lead">{{ __('Implantée à Mont-Ngafula, l\'Université Panafricaine du Congo a fait dès sa fondation le choix audacieux de l\'excellence, de l\'innovation et de l\'épanouissement.') }}</p>
                            <p>{{ __('Laboratoire pionnier du système Licence-Master-Doctorat en République démocratique du Congo, l\'UPAC accueille des étudiants venus de toute l\'Afrique et forme des cadres compétents, engagés et ouverts sur le monde.') }}</p>
                            <ul class="upac-hm-checks">
                                <li><i class="ri-check-line" aria-hidden="true"></i> {{ __('Un environnement international et des enseignements adossés à la recherche') }}</li>
                                <li><i class="ri-check-line" aria-hidden="true"></i> {{ __('Des classes à effectif réduit et un accompagnement personnalisé') }}</li>
                                <li><i class="ri-check-line" aria-hidden="true"></i> {{ __('Une formation ancrée dans les réalités technologiques et numériques') }}</li>
                            </ul>
                            <div class="upac-hm-actions">
                                <a href="{{ route('page', 'a-propos') }}" class="upac-hm-btn is-blue">{{ __('Découvrir l\'université') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                                <a href="{{ route('page', 'historique') }}" class="upac-hm-link">{{ __('Notre histoire') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ CHIFFRES ============ --}}
        <section class="upac-hm-stats">
            <div class="container">
                <div class="upac-hm-stats-grid">
                    @foreach($stats as $stat)
                        <div class="upac-hm-stat upac-reveal" style="--d: {{ $loop->index * 90 }}ms">
                            <strong><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</strong>
                            <span class="upac-hm-stat-label">{{ $stat['label'] }}</span>
                            @if($stat['text'])<small>{{ $stat['text'] }}</small>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ FORMATIONS ============ --}}
        @if($departments->isNotEmpty())
        <section class="upac-hm-section is-cream" id="formations" x-data="{ faculty: 'all' }">
            <div class="container">
                <div class="upac-hm-head is-split upac-reveal">
                    <div>
                        <span class="upac-hm-eyebrow">{{ __('Nos formations') }}</span>
                        <h2 class="upac-hm-title">{{ __('Trouvez la filière') }} <em>{{ __('qui vous ressemble') }}</em></h2>
                    </div>
                    <p>{{ $departments->count() }} filières en système LMD, réparties en {{ $faculties->count() }} facultés, pour construire un parcours de la Licence au Master.</p>
                </div>

                @if($faculties->count() > 1)
                    <div class="upac-hm-filters upac-reveal" role="tablist" aria-label="{{ __('Filtrer par faculté') }}">
                        <button type="button" role="tab" :aria-selected="faculty === 'all'" :class="{ 'is-active': faculty === 'all' }" @click="faculty = 'all'">{{ __('Toutes') }} <span>{{ $departments->count() }}</span></button>
                        @foreach($faculties as $faculty)
                            <button type="button" role="tab" :aria-selected="faculty === '{{ $faculty->id }}'" :class="{ 'is-active': faculty === '{{ $faculty->id }}' }" @click="faculty = '{{ $faculty->id }}'">
                                {{ $shortFaculty($faculty->tr('name')) }}
                                <span>{{ $departments->where('faculty_id', $faculty->id)->count() }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="upac-hm-programs">
                    @foreach($departments as $department)
                        @php($featured = $department->programs_count > 0)
                        <a href="{{ route('filiere', $department->slug) }}"
                           class="upac-hm-program upac-reveal {{ $featured ? 'is-featured' : '' }}"
                           style="--d: {{ ($loop->index % 4) * 70 }}ms"
                           x-show="faculty === 'all' || faculty === '{{ $department->faculty_id }}'"
                           x-transition.opacity.duration.300ms>
                            <span class="upac-hm-program-icon"><i class="{{ $department->icon ?: 'ri-graduation-cap-line' }}" aria-hidden="true"></i></span>
                            @if($department->faculty)<span class="upac-hm-program-faculty">{{ $shortFaculty($department->faculty->name) }}</span>@endif
                            <h3>{{ $department->tr('name') }}</h3>
                            @if($department->tr('tagline'))<p>{{ $department->tr('tagline') }}</p>@endif
                            <span class="upac-hm-program-foot">
                                @if($degrees->has($department->id))
                                    <span class="upac-hm-program-tags">
                                        @foreach($degrees[$department->id] as $degree)<span>{{ $degree }}</span>@endforeach
                                        <span>{{ $department->programs_count }} parcours</span>
                                    </span>
                                @else
                                    <span class="upac-hm-program-tags"><span>{{ __('Système LMD') }}</span></span>
                                @endif
                                <i class="ri-arrow-right-up-line upac-hm-program-arrow" aria-hidden="true"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ============ POURQUOI L'UPAC ============ --}}
        <section class="upac-hm-section upac-hm-why">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5">
                        <div class="upac-hm-why-aside upac-reveal">
                            <span class="upac-hm-eyebrow">{{ __('Pourquoi l\'UPAC ?') }}</span>
                            <h2 class="upac-hm-title">{{ __('Six raisons de nous') }} <em>{{ __('rejoindre') }}</em></h2>
                            <p>{{ __('Une université à taille humaine, exigeante et bienveillante, qui prépare ses étudiants aux défis du continent.') }}</p>
                            <figure>
                                <img src="{{ asset('storage/pages/seed/salle-informatique.jpg') }}" alt="{{ __('Étudiants en salle informatique') }}" loading="lazy">
                                <figcaption><i class="ri-map-pin-2-fill" aria-hidden="true"></i> {{ __('Campus de Mont-Ngafula, Kinshasa') }}</figcaption>
                            </figure>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="upac-hm-reasons">
                            @foreach($reasons as [$icon, $title, $text])
                                <div class="upac-hm-reason upac-reveal" style="--d: {{ ($loop->index % 2) * 90 }}ms">
                                    <span class="upac-hm-reason-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <i class="{{ $icon }}" aria-hidden="true"></i>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ LA GOUVERNANCE PREND LA PAROLE ============ --}}
        @if($leaders->isNotEmpty())
        <section class="upac-hm-section is-dark upac-hm-leaders">
            <div class="container">
                <div class="upac-hm-head is-center upac-reveal">
                    <span class="upac-hm-eyebrow">{{ __('Ils portent la vision') }}</span>
                    <h2 class="upac-hm-title">{{ __('Le mot de la') }} <em>{{ __('gouvernance') }}</em></h2>
                </div>
                <div class="row g-4">
                    @foreach($leaders as $leader)
                        <div class="col-lg-6">
                            <article class="upac-hm-leader upac-reveal" style="--d: {{ $loop->index * 120 }}ms">
                                <div class="upac-hm-leader-photo">
                                    @if($leader['member']->photoUrl())
                                        <img src="{{ $leader['member']->photoUrl() }}" alt="{{ $leader['member']->name }}" loading="lazy">
                                    @else
                                        <span>{{ $leader['member']->initials() }}</span>
                                    @endif
                                </div>
                                <div class="upac-hm-leader-body">
                                    <i class="ri-double-quotes-l" aria-hidden="true"></i>
                                    <blockquote>{{ $leader['quote'] }}</blockquote>
                                    <strong>{{ $leader['member']->name }}</strong>
                                    <span>{{ $leader['member']->role }}</span>
                                    <a href="{{ route('page', $leader['page']) }}" class="upac-hm-link is-light">{{ __('Lire son message') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ============ ACTUALITÉS & COMMUNIQUÉS ============ --}}
        @if($posts->isNotEmpty() || $communiques->isNotEmpty())
        <section class="upac-hm-section">
            <div class="container">
                <div class="upac-hm-head is-split upac-reveal">
                    <div>
                        <span class="upac-hm-eyebrow">{{ __('À la une') }}</span>
                        <h2 class="upac-hm-title">@if($posts->isNotEmpty())Actualités & <em>{{ __('communiqués') }}</em>@else Les derniers <em>{{ __('communiqués') }}</em>@endif</h2>
                    </div>
                    <div class="upac-hm-actions">
                        @if($posts->isNotEmpty())<a href="{{ route('blog') }}" class="upac-hm-link">{{ __('Toutes les actualités') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>@endif
                    </div>
                </div>
                <div class="row g-4">
                    @if($posts->isNotEmpty())
                        <div class="{{ $communiques->isNotEmpty() ? 'col-lg-8' : 'col-12' }}">
                            <div class="upac-hm-news {{ $communiques->isNotEmpty() ? '' : 'is-wide' }}">
                                @foreach($posts as $post)
                                    @php($postUrl = $post->subCategory ? route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug]) : route('blog'))
                                    <article class="upac-hm-news-card upac-reveal {{ $loop->first ? 'is-lead' : '' }}" style="--d: {{ $loop->index * 90 }}ms">
                                        <a href="{{ $postUrl }}" class="upac-hm-news-thumb">
                                            <img src="{{ $post->image_cover ? asset('storage/' . $post->image_cover) : asset('storage/pages/seed/facade-upac.jpg') }}" alt="{{ $post->title }}" loading="lazy">
                                            @if($post->subCategory)<span>{{ $post->subCategory->name }}</span>@endif
                                        </a>
                                        <div class="upac-hm-news-body">
                                            <time>{{ ($post->published_at ?? $post->created_at)?->translatedFormat('d F Y') }}</time>
                                            <h3><a href="{{ $postUrl }}">{{ $post->title }}</a></h3>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($communiques->isNotEmpty())
                        <div class="{{ $posts->isNotEmpty() ? 'col-lg-4' : 'col-12' }}">
                            <aside class="upac-hm-board upac-reveal {{ $posts->isEmpty() ? 'is-wide' : '' }}" style="--d: 150ms">
                                <div class="upac-hm-board-head">
                                    <i class="ri-megaphone-line" aria-hidden="true"></i>
                                    <span>{{ __('Communiqués officiels') }}</span>
                                </div>
                                <ul>
                                    @foreach($communiques as $communique)
                                        <li>
                                            <a href="{{ route('communique-details', $communique->slug) }}">
                                                <span class="upac-hm-board-meta">
                                                    @if($communique->is_pinned)<i class="ri-pushpin-2-fill" aria-label="{{ __('Épinglé') }}"></i>@endif
                                                    {{ $communique->categoryLabel() }} · {{ $communique->published_at?->translatedFormat('d M Y') }}
                                                </span>
                                                <strong>{{ $communique->title }}</strong>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('communiques') }}" class="upac-hm-board-more">{{ __('Tous les communiqués') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                            </aside>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        @endif

        {{-- ============ ÉVÉNEMENTS ============ --}}
        @if($events->isNotEmpty())
        <section class="upac-hm-section is-cream">
            <div class="container">
                <div class="upac-hm-head is-split upac-reveal">
                    <div>
                        <span class="upac-hm-eyebrow">{{ __('Agenda') }}</span>
                        <h2 class="upac-hm-title">{{ __('Nos prochains') }} <em>{{ __('événements') }}</em></h2>
                    </div>
                    <a href="{{ route('events') }}" class="upac-hm-link">{{ __('Tout l\'agenda') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach($events as $event)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('event-details', $event->slug) }}" class="upac-hm-event upac-reveal" style="--d: {{ $loop->index * 90 }}ms">
                                <span class="upac-hm-event-thumb"><img src="{{ $event->coverUrl() }}" alt="{{ $event->title }}" loading="lazy"></span>
                                <span class="upac-hm-event-date">
                                    <strong>{{ $event->event_date?->format('d') }}</strong>
                                    <small>{{ $event->event_date?->translatedFormat('M Y') }}</small>
                                </span>
                                <span class="upac-hm-event-body">
                                    <span class="upac-hm-event-meta"><i class="ri-map-pin-line" aria-hidden="true"></i> {{ $event->placeLabel() }}@if($event->timeRange()) · {{ $event->timeRange() }}@endif</span>
                                    <strong>{{ $event->title }}</strong>
                                    <span class="upac-hm-link">{{ __('Voir le détail') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ============ VIE AU CAMPUS ============ --}}
        <section class="upac-hm-section upac-hm-campus" x-data="{ open: null, photos: @js($campus->values()) }">
            <div class="container">
                <div class="upac-hm-head is-split upac-reveal">
                    <div>
                        <span class="upac-hm-eyebrow">{{ __('Vie au campus') }}</span>
                        <h2 class="upac-hm-title">{{ __('Un cadre pensé pour') }} <em>{{ __('réussir') }}</em></h2>
                    </div>
                    <a href="{{ route('page', 'infrastructures') }}" class="upac-hm-link">{{ __('Nos infrastructures') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="upac-hm-mosaic">
                    @foreach($campus->take(5) as $photo)
                        <button type="button" class="upac-hm-mosaic-item upac-reveal" style="--d: {{ $loop->index * 70 }}ms" @click="open = {{ $loop->index }}" aria-label="Agrandir : {{ $photo['title'] }}">
                            <img src="{{ $photo['src'] }}" alt="{{ $photo['title'] }}" loading="lazy">
                            <span><i class="ri-zoom-in-line" aria-hidden="true"></i> {{ $photo['title'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <template x-teleport="body">
                <div class="upac-hm-lightbox" x-show="open !== null" x-transition.opacity @keydown.escape.window="open = null" @click.self="open = null" role="dialog" aria-modal="true" style="display: none">
                    <button type="button" class="upac-hm-lightbox-close" @click="open = null" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
                    <button type="button" class="upac-hm-lightbox-nav is-prev" @click="open = (open + photos.length - 1) % photos.length" aria-label="{{ __('Photo précédente') }}"><i class="ri-arrow-left-s-line"></i></button>
                    <figure x-show="open !== null">
                        <img :src="open !== null ? photos[open].src : ''" :alt="open !== null ? photos[open].title : ''">
                        <figcaption x-text="open !== null ? photos[open].title : ''"></figcaption>
                    </figure>
                    <button type="button" class="upac-hm-lightbox-nav is-next" @click="open = (open + 1) % photos.length" aria-label="{{ __('Photo suivante') }}"><i class="ri-arrow-right-s-line"></i></button>
                </div>
            </template>
        </section>

        {{-- ============ ALUMNI ============ --}}
        @if($alumni->isNotEmpty())
        <section class="upac-hm-section is-cream upac-hm-alumni" x-data="{
                scroll(dir) { const t = this.$refs.track; t.scrollBy({ left: dir * (t.firstElementChild.offsetWidth + 24), behavior: 'smooth' }); }
            }">
            <div class="container">
                <div class="upac-hm-head is-split upac-reveal">
                    <div>
                        <span class="upac-hm-eyebrow">{{ __('Nos alumni') }}</span>
                        <h2 class="upac-hm-title">{{ __('Ils sont passés par') }} <em>{{ __('l\'UPAC') }}</em></h2>
                    </div>
                    <div class="upac-hm-arrows">
                        <button type="button" @click="scroll(-1)" aria-label="{{ __('Témoignage précédent') }}"><i class="ri-arrow-left-line"></i></button>
                        <button type="button" @click="scroll(1)" aria-label="{{ __('Témoignage suivant') }}"><i class="ri-arrow-right-line"></i></button>
                    </div>
                </div>
            </div>
            <div class="upac-hm-alumni-track" x-ref="track">
                @foreach($alumni as $alumnus)
                    <article class="upac-hm-alumnus">
                        <div class="upac-hm-alumnus-top">
                            <span class="upac-hm-alumnus-photo">
                                @if($alumnus->photoUrl())
                                    <img src="{{ $alumnus->photoUrl() }}" alt="{{ $alumnus->name }}" loading="lazy">
                                @else
                                    {{ $alumnus->initials() }}
                                @endif
                            </span>
                            <span>
                                <strong>{{ $alumnus->name }}</strong>
                                @if($alumnus->current_position)<small>{{ $alumnus->current_position }}</small>@endif
                            </span>
                        </div>
                        @if($alumnus->headline)<h3>{{ $alumnus->headline }}</h3>@endif
                        <p>{{ \Illuminate\Support\Str::limit((string) $alumnus->testimony, 210) }}</p>
                        <div class="upac-hm-alumnus-foot">
                            @if($alumnus->degree)<span><i class="ri-graduation-cap-line" aria-hidden="true"></i> {{ $alumnus->degree }}</span>@endif
                            @if($alumnus->country)<span><i class="ri-map-pin-2-line" aria-hidden="true"></i> {{ $alumnus->country }}</span>@endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="container">
                <a href="{{ route('page', 'alumni') }}" class="upac-hm-link">{{ __('Lire tous les témoignages') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            </div>
        </section>
        @endif

        {{-- ============ ADMISSION ============ --}}
        <section class="upac-hm-section upac-hm-cta-wrap">
            <div class="container">
                <div class="upac-hm-cta upac-reveal">
                    <div class="upac-hm-cta-text">
                        <span class="upac-hm-cta-badge"><span></span> {{ __('Inscriptions :year ouvertes', ['year' => $year]) }}</span>
                        <h2>{{ __('Votre avenir commence') }} <em>{{ __('à l\'UPAC') }}</em></h2>
                        <p>{{ __('Rejoignez une communauté panafricaine exigeante et bienveillante. L\'inscription se fait en ligne, puis par le dépôt de votre dossier au campus.') }}</p>
                        <div class="upac-hm-actions">
                            <a href="{{ route('admission') }}" class="upac-hm-btn is-yellow">{{ __('Je m\'inscris') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                            <a href="{{ route('contact') }}" class="upac-hm-btn is-glass">{{ __('Poser une question') }}</a>
                        </div>
                    </div>
                    <ol class="upac-hm-cta-steps">
                        <li><span>1</span><div><strong>{{ __('Inscription en ligne') }}</strong><small>{{ __('Remplissez le formulaire sur notre site.') }}</small></div></li>
                        <li><span>2</span><div><strong>{{ __('Constitution du dossier') }}</strong><small>{{ __('Diplôme d\'État, bulletins, photos, attestations.') }}</small></div></li>
                        <li><span>3</span><div><strong>{{ __('Dépôt au campus') }}</strong><small>{{ __('En présence du candidat, au service des inscriptions.') }}</small></div></li>
                    </ol>
                </div>
            </div>
        </section>

    </main>

    <style>
        .upac-hm { --blue: var(--rs-theme-blue, var(--upac-blue)); --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --red: var(--upac-red); --navy: var(--upac-navy); --ink: var(--rs-title-tertiary, var(--upac-ink)); --cream: var(--upac-cream); --muted: var(--upac-muted); overflow-x: clip; }
        .upac-hm .upac-reveal { opacity: 0; transform: translateY(28px); transition: opacity .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms), transform .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms); }
        .upac-hm .upac-reveal.is-visible { opacity: 1; transform: none; }
        .upac-hm section[id] { scroll-margin-top: 110px; }

        /* Boutons & liens */
        .upac-hm-btn { display: inline-flex; align-items: center; gap: 10px; padding: 15px 26px; border-radius: 50px; font-weight: 700; font-size: 15.5px; line-height: 1; transition: transform .3s, background-color .3s, color .3s, box-shadow .3s; }
        .upac-hm-btn i { font-size: 18px; transition: transform .3s; }
        .upac-hm-btn:hover { transform: translateY(-2px); }
        .upac-hm-btn:hover i { transform: translateX(3px); }
        .upac-hm-btn.is-yellow { background: var(--yellow); color: var(--navy); box-shadow: 0 14px 30px -12px rgba(253,199,47,.7); }
        .upac-hm-btn.is-yellow:hover { background: #fff; color: var(--navy); }
        .upac-hm-btn.is-blue { background: var(--blue); color: #fff; box-shadow: 0 14px 30px -14px rgba(0,58,101,.8); }
        .upac-hm-btn.is-blue:hover { background: var(--navy); color: #fff; }
        .upac-hm-btn.is-glass { background: rgba(255,255,255,.1); color: #fff; border: 1px solid rgba(255,255,255,.35); backdrop-filter: blur(8px); }
        .upac-hm-btn.is-glass:hover { background: #fff; color: var(--navy); }
        .upac-hm-link { display: inline-flex; align-items: center; gap: 8px; font-weight: 700; color: var(--blue); border-bottom: 2px solid var(--yellow); padding-bottom: 3px; transition: gap .3s, color .3s; }
        .upac-hm-link:hover { gap: 13px; color: var(--navy); }
        .upac-hm-link.is-light { color: #fff; }
        .upac-hm-link.is-light:hover { color: var(--yellow); }
        .upac-hm-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 26px; margin-top: 30px; }

        /* Slider d'accueil */
        .upac-hs { --hs-p: 0; position: relative; isolation: isolate; overflow: hidden; display: flex; flex-direction: column; min-height: clamp(680px, 94vh, 920px); padding: 150px 0 155px; background: var(--navy); color: #fff; }
        .upac-hs-media { position: absolute; inset: 0; z-index: -1; }
        .upac-hs-img { position: absolute; inset: 0; background-size: cover; background-position: center; opacity: 0; transform: scale(1.14); transition: opacity 1.2s ease, transform 1.2s ease; }
        .upac-hs-img.is-active, .upac-hs:not([data-ready]) .upac-hs-img[data-first] { opacity: 1; transform: scale(1); transition: opacity 1.2s ease, transform 9s cubic-bezier(.2,.6,.3,1); }
        .upac-hs-shade { position: absolute; inset: 0; background:
            linear-gradient(90deg, rgba(0,18,36,.96) 0%, rgba(0,26,52,.88) 34%, rgba(0,40,80,.45) 62%, rgba(0,40,80,.12) 100%),
            linear-gradient(180deg, rgba(0,18,36,.55) 0%, transparent 28%, transparent 62%, rgba(0,18,36,.9) 100%); }
        .upac-hs-ring { position: absolute; left: -180px; bottom: -260px; width: 620px; height: 620px; border-radius: 50%; border: 80px solid rgba(253,199,47,.07); }
        .upac-hs-inner { position: relative; flex: 1; display: flex; align-items: center; width: 100%; }

        .upac-hs-stack { display: grid; max-width: 720px; }
        .upac-hs-slide { grid-area: 1 / 1; align-self: center; visibility: hidden; }
        .upac-hs-slide.is-active, .upac-hs:not([data-ready]) .upac-hs-slide[data-first] { visibility: visible; }
        .upac-hs-slide > * { opacity: 0; transform: translateY(26px); transition: opacity .5s ease, transform .5s ease; }
        .upac-hs-slide.is-active > *, .upac-hs:not([data-ready]) .upac-hs-slide[data-first] > * { opacity: 1; transform: none; transition: opacity .9s cubic-bezier(.2,.8,.2,1), transform .9s cubic-bezier(.2,.8,.2,1); }
        .upac-hs-slide.is-active > :nth-child(2) { transition-delay: .1s; }
        .upac-hs-slide.is-active > :nth-child(3) { transition-delay: .2s; }
        .upac-hs-slide.is-active > :nth-child(4) { transition-delay: .3s; }
        .upac-hs-slide.is-active > :nth-child(5) { transition-delay: .4s; }

        .upac-hs-live { display: inline-flex; align-items: center; gap: 9px; margin: 0 12px 16px 0; padding: 7px 15px 7px 12px; border-radius: 40px; background: var(--upac-green); color: #fff; font-size: 13.5px; font-weight: 700; box-shadow: 0 10px 30px -10px rgba(21,166,86,.7); }
        .upac-hs-live span { width: 9px; height: 9px; border-radius: 50%; background: #fff; animation: upac-hs-pulse 1.6s infinite; }
        @keyframes upac-hs-pulse { 0% { box-shadow: 0 0 0 0 rgba(255,255,255,.8); } 100% { box-shadow: 0 0 0 10px rgba(255,255,255,0); } }
        .upac-hs-kicker { display: inline-flex; align-items: center; gap: 12px; margin-bottom: 18px; color: var(--yellow); font-size: 14px; font-weight: 700; letter-spacing: 2.4px; text-transform: uppercase; }
        .upac-hs-kicker::before { content: ""; width: 34px; height: 2px; background: var(--yellow); }
        .upac-hs-title { margin: 0 0 22px; color: #fff; font-size: clamp(38px, 5.6vw, 76px); line-height: 1.04; letter-spacing: -.5px; text-wrap: balance; text-shadow: 0 8px 40px rgba(0,0,0,.3); }
        .upac-hs-text { max-width: 580px; margin: 0 0 34px; color: rgba(255,255,255,.82); font-size: clamp(16.5px, 1.4vw, 19px); line-height: 1.65; }
        .upac-hs-btns { display: flex; flex-wrap: wrap; gap: 14px; }

        /* Onglets + contrôles */
        .upac-hs-navwrap { position: relative; z-index: 2; width: 100%; margin-top: 46px; }
        .upac-hs-nav { display: flex; align-items: flex-end; gap: 30px; }
        .upac-hs-tabs { flex: 1; display: grid; grid-auto-columns: 1fr; grid-auto-flow: column; gap: 22px; }
        .upac-hs-tab { position: relative; display: grid; gap: 6px; padding: 0 0 14px; border: 0; background: none; text-align: left; color: rgba(255,255,255,.55); transition: color .3s; }
        .upac-hs-tab:hover, .upac-hs-tab.is-active { color: #fff; }
        .upac-hs-tab-num { font-family: var(--rs-ff-title); font-size: 13px; font-weight: 700; letter-spacing: 1px; color: var(--yellow); }
        .upac-hs-tab-title { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; font-size: 14.5px; font-weight: 600; }
        .upac-hs-tab-bar { position: absolute; left: 0; right: 0; bottom: 0; height: 3px; border-radius: 3px; background: rgba(255,255,255,.2); overflow: hidden; }
        .upac-hs-tab-bar span { display: block; height: 100%; width: 100%; background: var(--yellow); transform-origin: 0 50%; transform: scaleX(0); }
        .upac-hs-tab.is-done .upac-hs-tab-bar span { transform: scaleX(1); background: rgba(255,255,255,.55); }
        .upac-hs-tab.is-active .upac-hs-tab-bar span { transform: scaleX(var(--hs-p)); }
        .upac-hs-controls { flex: none; display: flex; align-items: center; gap: 8px; }
        .upac-hs-count { margin-right: 10px; font-family: var(--rs-ff-title); font-size: 15px; color: rgba(255,255,255,.6); }
        .upac-hs-count b { font-size: 22px; color: #fff; }
        .upac-hs-controls button { display: grid; place-items: center; width: 48px; height: 48px; border: 1px solid rgba(255,255,255,.28); border-radius: 50%; background: rgba(255,255,255,.08); color: #fff; font-size: 20px; backdrop-filter: blur(8px); transition: background-color .25s, color .25s, border-color .25s, transform .25s; }
        .upac-hs-controls button:hover { background: var(--yellow); border-color: var(--yellow); color: var(--navy); transform: translateY(-2px); }
        .upac-hs-controls button.is-paused { background: #fff; color: var(--navy); }
        .upac-hs-controls button:focus-visible, .upac-hs-tab:focus-visible { outline: 2px solid var(--yellow); outline-offset: 4px; }

        .upac-hs-scroll { position: absolute; right: 40px; top: 50%; display: grid; place-items: center; width: 30px; height: 50px; border: 2px solid rgba(255,255,255,.5); border-radius: 20px; transform: translateY(-50%); }
        .upac-hs-scroll span { width: 4px; height: 9px; border-radius: 4px; background: var(--yellow); animation: upac-hs-mouse 1.8s infinite; }
        @keyframes upac-hs-mouse { 0% { transform: translateY(-8px); opacity: 0; } 40% { opacity: 1; } 100% { transform: translateY(8px); opacity: 0; } }

        @media (max-width: 1199px) { .upac-hs-scroll { display: none; } }
        @media (max-width: 991px) {
            .upac-hs-tab-title { display: none; }
            .upac-hs-tabs { gap: 10px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .upac-hs-img, .upac-hs-img.is-active { transform: none !important; transition: opacity .4s !important; }
            .upac-hs-slide > * { transition: opacity .3s !important; transform: none !important; }
            .upac-hs-live span, .upac-hs-scroll span { animation: none; }
        }

        /* Accès rapides */
        .upac-hm-quick { position: relative; z-index: 5; margin-top: -120px; }
        .upac-hm-quick-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; border-radius: 26px; overflow: hidden; background: #fff; box-shadow: 0 40px 80px -36px rgba(0,31,56,.55); }
        .upac-hm-quick-item { position: relative; display: flex; align-items: center; gap: 16px; padding: 30px 26px; color: var(--ink); transition: background-color .35s, color .35s; }
        .upac-hm-quick-item + .upac-hm-quick-item { border-left: 1px solid #edf0f3; }
        .upac-hm-quick-item > i:first-child { display: inline-flex; flex: none; width: 54px; height: 54px; align-items: center; justify-content: center; border-radius: 16px; background: rgba(0,58,101,.07); color: var(--blue); font-size: 25px; transition: background-color .35s, color .35s, transform .4s; }
        .upac-hm-quick-item strong { display: block; font-size: 17px; line-height: 1.25; }
        .upac-hm-quick-item small { display: block; margin-top: 3px; font-size: 13.5px; color: var(--muted); transition: color .35s; }
        .upac-hm-quick-arrow { margin-left: auto; font-size: 20px; color: #a9b4c0; transition: transform .35s, color .35s; }
        .upac-hm-quick-item:hover, .upac-hm-quick-item.is-primary { background: var(--blue); color: #fff; }
        .upac-hm-quick-item:hover small, .upac-hm-quick-item.is-primary small { color: rgba(255,255,255,.72); }
        .upac-hm-quick-item:hover > i:first-child, .upac-hm-quick-item.is-primary > i:first-child { background: var(--yellow); color: var(--navy); }
        .upac-hm-quick-item:hover > i:first-child { transform: rotate(-8deg) scale(1.05); }
        .upac-hm-quick-item:hover .upac-hm-quick-arrow, .upac-hm-quick-item.is-primary .upac-hm-quick-arrow { color: var(--yellow); }
        .upac-hm-quick-item:hover .upac-hm-quick-arrow { transform: translate(3px, -3px); }
        .upac-hm-quick-grid:hover .upac-hm-quick-item.is-primary:not(:hover) { background: #fff; color: var(--ink); }
        .upac-hm-quick-grid:hover .upac-hm-quick-item.is-primary:not(:hover) small { color: var(--muted); }
        .upac-hm-quick-grid:hover .upac-hm-quick-item.is-primary:not(:hover) > i:first-child { background: rgba(0,58,101,.07); color: var(--blue); }

        /* Bandeau défilant */
        .upac-hm-marquee { margin-top: 70px; overflow: hidden; background: var(--yellow); transform: rotate(-1.2deg); padding: 16px 0; box-shadow: 0 20px 40px -26px rgba(0,31,56,.5); }
        .upac-hm-marquee-track { display: flex; align-items: center; gap: 30px; width: max-content; animation: upac-hm-marquee 38s linear infinite; }
        .upac-hm-marquee span { font-family: var(--rs-ff-title); font-size: 21px; font-weight: 700; color: var(--navy); white-space: nowrap; }
        .upac-hm-marquee i { font-size: 20px; color: var(--red); }
        @keyframes upac-hm-marquee { to { transform: translateX(-50%); } }

        /* Sections & titres */
        .upac-hm-section { position: relative; padding: 120px 0; }
        .upac-hm-section.is-cream { background: var(--cream); }
        .upac-hm-section.is-dark { background: var(--navy); color: rgba(255,255,255,.78); }
        .upac-hm-head { margin-bottom: 50px; }
        .upac-hm-head.is-center { text-align: center; max-width: 720px; margin-inline: auto; }
        .upac-hm-head.is-split { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px 60px; }
        .upac-hm-head.is-split > p { max-width: 440px; margin: 0; color: var(--muted); font-size: 16.5px; }
        .upac-hm-eyebrow { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 16px; font-size: 13px; font-weight: 700; letter-spacing: 2.4px; text-transform: uppercase; color: var(--blue); }
        .upac-hm-eyebrow::before { content: ""; width: 30px; height: 2px; background: var(--yellow); }
        .is-dark .upac-hm-eyebrow { color: var(--yellow); }
        .upac-hm-title { margin: 0; font-size: clamp(32px, 4vw, 50px); line-height: 1.12; color: var(--ink); text-wrap: balance; }
        .upac-hm-title em { font-style: italic; color: var(--blue); background: linear-gradient(transparent 62%, rgba(253,199,47,.55) 62%); padding: 0 4px; }
        .is-dark .upac-hm-title { color: #fff; }
        .is-dark .upac-hm-title em { color: var(--yellow); background: none; }

        /* L'UPAC en bref */
        .upac-hm-intro { padding-top: 130px; }
        .upac-hm-lead { font-size: 19px; line-height: 1.65; color: var(--ink); font-weight: 500; }
        .upac-hm-checks { list-style: none; margin: 26px 0 0; padding: 0; display: grid; gap: 12px; }
        .upac-hm-checks li { display: flex; gap: 12px; align-items: flex-start; font-weight: 500; color: var(--ink); }
        .upac-hm-checks i { display: inline-flex; flex: none; width: 26px; height: 26px; align-items: center; justify-content: center; border-radius: 50%; background: var(--yellow); color: var(--navy); font-size: 16px; margin-top: 1px; }
        .upac-hm-collage { position: relative; padding: 0 70px 80px 0; }
        .upac-hm-collage figure { margin: 0; overflow: hidden; border-radius: 26px; }
        .upac-hm-collage img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s cubic-bezier(.2,.8,.2,1); }
        .upac-hm-collage figure:hover img { transform: scale(1.06); }
        .upac-hm-collage-main { aspect-ratio: 4 / 4.3; box-shadow: 0 40px 80px -40px rgba(0,31,56,.6); }
        .upac-hm-collage-small { position: absolute; right: 0; bottom: 0; width: 52%; aspect-ratio: 1; border: 8px solid #fff; box-shadow: 0 30px 60px -30px rgba(0,31,56,.6); }
        .upac-hm-collage-badge { position: absolute; left: -24px; top: 40px; display: grid; gap: 2px; padding: 22px 26px; border-radius: 22px; background: var(--blue); color: #fff; box-shadow: 0 24px 50px -20px rgba(0,58,101,.8); animation: upac-hm-float 6s ease-in-out infinite; }
        .upac-hm-collage-badge strong { font-family: var(--rs-ff-title); font-size: 44px; line-height: 1; color: var(--yellow); }
        .upac-hm-collage-badge span { max-width: 150px; font-size: 13.5px; font-weight: 600; line-height: 1.35; }
        .upac-hm-collage-chip { position: absolute; left: 30px; bottom: 30px; display: inline-flex; align-items: center; gap: 8px; padding: 12px 18px; border-radius: 40px; background: #fff; color: var(--ink); font-weight: 700; font-size: 14px; box-shadow: 0 20px 40px -20px rgba(0,31,56,.5); animation: upac-hm-float 7s ease-in-out -2s infinite; }
        .upac-hm-collage-chip i { color: #1f9d55; font-size: 19px; }
        @keyframes upac-hm-float { 50% { transform: translateY(-10px); } }

        /* Chiffres */
        .upac-hm-stats { position: relative; padding: 90px 0; background: var(--navy); overflow: hidden; }
        .upac-hm-stats::before { content: ""; position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse at center, #000 20%, transparent 75%); }
        .upac-hm-stats::after { content: ""; position: absolute; width: 520px; height: 520px; right: -160px; top: -220px; border-radius: 50%; background: radial-gradient(circle, rgba(253,199,47,.22), transparent 65%); }
        .upac-hm-stats-grid { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(4, 1fr); }
        .upac-hm-stat { padding: 10px 30px; color: #fff; }
        .upac-hm-stat + .upac-hm-stat { border-left: 1px solid rgba(255,255,255,.12); }
        .upac-hm-stat strong { display: block; font-family: var(--rs-ff-title); font-size: clamp(46px, 5vw, 66px); line-height: 1; color: var(--yellow); }
        .upac-hm-stat-label { display: block; margin-top: 12px; font-size: 18px; font-weight: 700; }
        .upac-hm-stat small { display: block; margin-top: 4px; font-size: 14px; color: rgba(255,255,255,.6); }

        /* Formations */
        .upac-hm-filters { display: flex; flex-wrap: wrap; gap: 10px; margin: -18px 0 36px; }
        .upac-hm-filters button { display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border-radius: 40px; border: 1px solid rgba(0,31,56,.12); background: #fff; font-weight: 600; font-size: 14.5px; color: var(--ink); transition: background-color .3s, color .3s, border-color .3s; }
        .upac-hm-filters button span { display: inline-flex; min-width: 24px; height: 24px; padding: 0 6px; align-items: center; justify-content: center; border-radius: 20px; background: rgba(0,58,101,.08); font-size: 12px; font-weight: 700; }
        .upac-hm-filters button:hover { border-color: var(--blue); }
        .upac-hm-filters button.is-active { background: var(--blue); border-color: var(--blue); color: #fff; }
        .upac-hm-filters button.is-active span { background: var(--yellow); color: var(--navy); }
        .upac-hm-programs { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; }
        .upac-hm-program { position: relative; display: flex; flex-direction: column; min-height: 290px; padding: 28px; border-radius: 24px; background: #fff; color: var(--ink); border: 1px solid rgba(0,31,56,.06); overflow: hidden; transition: transform .45s cubic-bezier(.2,.8,.2,1), box-shadow .45s, background-color .45s; }
        .upac-hm-program::before { content: ""; position: absolute; inset: auto 0 0 0; height: 4px; background: linear-gradient(90deg, var(--blue) 0 33%, var(--yellow) 33% 66%, var(--red) 66%); transform: scaleX(0); transform-origin: left; transition: transform .5s; }
        .upac-hm-program:hover { transform: translateY(-8px); box-shadow: 0 36px 60px -34px rgba(0,31,56,.55); color: var(--ink); }
        .upac-hm-program:hover::before { transform: scaleX(1); }
        .upac-hm-program-icon { display: inline-flex; width: 58px; height: 58px; align-items: center; justify-content: center; border-radius: 18px; background: var(--blue); color: var(--yellow); font-size: 27px; margin-bottom: 22px; transition: transform .45s; }
        .upac-hm-program:hover .upac-hm-program-icon { transform: rotate(-8deg) scale(1.06); }
        .upac-hm-program-faculty { font-size: 12px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--muted); line-height: 1.4; }
        .upac-hm-program h3 { margin: 8px 0 10px; font-size: 22px; line-height: 1.25; color: inherit; }
        .upac-hm-program p { margin: 0; font-size: 15px; line-height: 1.55; color: var(--muted); }
        .upac-hm-program-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; padding-top: 22px; }
        .upac-hm-program-tags { display: flex; flex-wrap: wrap; gap: 6px; }
        .upac-hm-program-tags span { padding: 5px 11px; border-radius: 20px; background: var(--cream); font-size: 12.5px; font-weight: 700; color: var(--blue); }
        .upac-hm-program-arrow { display: inline-flex; flex: none; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid rgba(0,31,56,.12); font-size: 19px; transition: background-color .35s, color .35s, transform .35s, border-color .35s; }
        .upac-hm-program:hover .upac-hm-program-arrow { background: var(--yellow); border-color: var(--yellow); color: var(--navy); transform: rotate(45deg); }
        .upac-hm-program.is-featured { grid-column: span 2; background: linear-gradient(135deg, var(--blue), var(--navy)); color: #fff; border: 0; }
        .upac-hm-program.is-featured::after { content: ""; position: absolute; width: 300px; height: 300px; right: -90px; top: -110px; border-radius: 50%; background: radial-gradient(circle, rgba(253,199,47,.28), transparent 65%); }
        .upac-hm-program.is-featured:hover { color: #fff; }
        .upac-hm-program.is-featured .upac-hm-program-icon { background: var(--yellow); color: var(--navy); }
        .upac-hm-program.is-featured h3 { font-size: 30px; }
        .upac-hm-program.is-featured p, .upac-hm-program.is-featured .upac-hm-program-faculty { color: rgba(255,255,255,.72); }
        .upac-hm-program.is-featured .upac-hm-program-tags span { background: rgba(255,255,255,.12); color: #fff; }
        .upac-hm-program.is-featured .upac-hm-program-arrow { border-color: rgba(255,255,255,.3); }

        /* Pourquoi l'UPAC */
        .upac-hm-why-aside { position: sticky; top: 130px; }
        .upac-hm-why-aside > p { margin: 20px 0 30px; font-size: 17px; color: var(--muted); }
        .upac-hm-why-aside figure { position: relative; margin: 0; overflow: hidden; border-radius: 24px; aspect-ratio: 4 / 3; }
        .upac-hm-why-aside img { width: 100%; height: 100%; object-fit: cover; }
        .upac-hm-why-aside figcaption { position: absolute; left: 16px; bottom: 16px; display: inline-flex; align-items: center; gap: 6px; padding: 9px 15px; border-radius: 30px; background: rgba(255,255,255,.92); font-size: 13.5px; font-weight: 700; color: var(--ink); backdrop-filter: blur(6px); }
        .upac-hm-why-aside figcaption i { color: var(--red); }
        .upac-hm-reasons { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }
        .upac-hm-reason { position: relative; padding: 32px 28px; border-radius: 24px; background: var(--cream); overflow: hidden; transition: background-color .45s, transform .45s; }
        .upac-hm-reason:nth-child(even) { transform: translateY(40px); }
        .upac-hm-reason.is-visible:nth-child(even) { transform: translateY(40px); }
        .upac-hm-reason-num { position: absolute; right: 20px; top: 12px; font-family: var(--rs-ff-title); font-size: 64px; font-weight: 700; line-height: 1; color: transparent; -webkit-text-stroke: 1.5px rgba(0,58,101,.18); transition: -webkit-text-stroke-color .45s; }
        .upac-hm-reason > i { display: inline-flex; width: 54px; height: 54px; align-items: center; justify-content: center; border-radius: 16px; background: #fff; color: var(--blue); font-size: 25px; margin-bottom: 20px; transition: background-color .45s, color .45s; }
        .upac-hm-reason h3 { margin: 0 0 8px; font-size: 20px; color: var(--ink); transition: color .45s; }
        .upac-hm-reason p { margin: 0; font-size: 15px; line-height: 1.6; color: var(--muted); transition: color .45s; }
        .upac-hm-reason:hover { background: var(--blue); }
        .upac-hm-reason:hover h3 { color: #fff; }
        .upac-hm-reason:hover p { color: rgba(255,255,255,.75); }
        .upac-hm-reason:hover > i { background: var(--yellow); color: var(--navy); }
        .upac-hm-reason:hover .upac-hm-reason-num { -webkit-text-stroke-color: rgba(253,199,47,.5); }

        /* Gouvernance */
        .upac-hm-leaders { overflow: hidden; }
        .upac-hm-leaders::before { content: ""; position: absolute; width: 700px; height: 700px; left: -300px; bottom: -400px; border-radius: 50%; background: radial-gradient(circle, rgba(0,94,160,.45), transparent 65%); }
        .upac-hm-leader { position: relative; display: grid; grid-template-columns: 190px 1fr; gap: 30px; align-items: center; height: 100%; padding: 30px; border-radius: 28px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); transition: border-color .4s, background-color .4s; }
        .upac-hm-leader:hover { border-color: rgba(253,199,47,.5); background: rgba(255,255,255,.08); }
        .upac-hm-leader-photo { aspect-ratio: 3 / 4; border-radius: 20px; overflow: hidden; background: linear-gradient(135deg, var(--blue), var(--upac-blue-2)); display: flex; align-items: center; justify-content: center; font-family: var(--rs-ff-title); font-size: 44px; color: #fff; }
        .upac-hm-leader-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .upac-hm-leader-body > i { font-size: 46px; line-height: 1; color: var(--yellow); }
        .upac-hm-leader blockquote { margin: 8px 0 22px; font-family: var(--rs-ff-title); font-size: clamp(20px, 1.8vw, 25px); font-style: italic; line-height: 1.4; color: #fff; }
        .upac-hm-leader-body > strong { display: block; font-size: 16.5px; color: #fff; }
        .upac-hm-leader-body > span { display: block; margin: 2px 0 18px; font-size: 14px; color: var(--yellow); }

        /* Actualités */
        .upac-hm-news { display: grid; grid-template-columns: 1.25fr 1fr; grid-template-rows: auto auto; gap: 22px; }
        .upac-hm-news.is-wide { grid-template-columns: 1.4fr 1fr 1fr; }
        .upac-hm-news-card { display: flex; flex-direction: column; border-radius: 22px; overflow: hidden; background: #fff; border: 1px solid rgba(0,31,56,.07); transition: transform .4s, box-shadow .4s; }
        .upac-hm-news-card:hover { transform: translateY(-6px); box-shadow: 0 30px 50px -30px rgba(0,31,56,.5); }
        .upac-hm-news:not(.is-wide) .upac-hm-news-card.is-lead { grid-row: span 2; }
        .upac-hm-news-thumb { position: relative; display: block; aspect-ratio: 16 / 10; overflow: hidden; }
        .upac-hm-news-card.is-lead .upac-hm-news-thumb { flex: 1; min-height: 240px; }
        .upac-hm-news-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
        .upac-hm-news-card:hover .upac-hm-news-thumb img { transform: scale(1.06); }
        .upac-hm-news-thumb span { position: absolute; left: 14px; top: 14px; padding: 6px 12px; border-radius: 20px; background: var(--yellow); color: var(--navy); font-size: 12px; font-weight: 700; }
        .upac-hm-news-body { padding: 20px 22px 24px; }
        .upac-hm-news-body time { font-size: 13px; font-weight: 600; color: var(--muted); }
        .upac-hm-news-body h3 { margin: 6px 0 0; font-size: 18px; line-height: 1.4; }
        .upac-hm-news-card.is-lead h3 { font-size: 23px; }
        .upac-hm-news-body h3 a { color: var(--ink); background: linear-gradient(var(--yellow), var(--yellow)) 0 100% / 0 2px no-repeat; transition: background-size .4s; }
        .upac-hm-news-card:hover h3 a { background-size: 100% 2px; }
        .upac-hm-board { height: 100%; display: flex; flex-direction: column; padding: 28px; border-radius: 24px; background: var(--navy); color: #fff; }
        .upac-hm-board-head { display: flex; align-items: center; gap: 12px; padding-bottom: 18px; border-bottom: 1px solid rgba(255,255,255,.12); font-family: var(--rs-ff-title); font-size: 20px; font-weight: 700; }
        .upac-hm-board-head i { display: inline-flex; width: 44px; height: 44px; align-items: center; justify-content: center; border-radius: 14px; background: var(--yellow); color: var(--navy); font-size: 21px; }
        .upac-hm-board ul { list-style: none; margin: 0; padding: 0; }
        .upac-hm-board.is-wide ul { display: grid; grid-template-columns: repeat(2, 1fr); column-gap: 40px; }
        @media (max-width: 767px) { .upac-hm-board.is-wide ul { grid-template-columns: 1fr; } }
        .upac-hm-board li { border-bottom: 1px solid rgba(255,255,255,.08); }
        .upac-hm-board li a { display: block; padding: 16px 0; color: #fff; transition: padding .3s; }
        .upac-hm-board li a:hover { padding-left: 8px; }
        .upac-hm-board-meta { display: flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,.55); text-transform: uppercase; letter-spacing: .6px; }
        .upac-hm-board-meta i { color: var(--yellow); }
        .upac-hm-board li strong { display: block; margin-top: 4px; font-size: 15.5px; line-height: 1.45; }
        .upac-hm-board li a:hover strong { color: var(--yellow); }
        .upac-hm-board-more { display: inline-flex; align-items: center; gap: 8px; margin-top: auto; padding-top: 20px; font-weight: 700; color: var(--yellow); }

        /* Événements */
        .upac-hm-event { position: relative; display: flex; flex-direction: column; height: 100%; border-radius: 24px; overflow: hidden; background: #fff; color: var(--ink); transition: transform .4s, box-shadow .4s; }
        .upac-hm-event:hover { transform: translateY(-6px); box-shadow: 0 30px 50px -30px rgba(0,31,56,.5); color: var(--ink); }
        .upac-hm-event-thumb { display: block; aspect-ratio: 16 / 10; overflow: hidden; }
        .upac-hm-event-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s; }
        .upac-hm-event:hover .upac-hm-event-thumb img { transform: scale(1.06); }
        .upac-hm-event-date { position: absolute; left: 18px; top: 18px; display: grid; place-items: center; width: 70px; padding: 10px 0; border-radius: 16px; background: var(--yellow); color: var(--navy); text-align: center; line-height: 1.1; }
        .upac-hm-event-date strong { font-family: var(--rs-ff-title); font-size: 28px; }
        .upac-hm-event-date small { font-size: 11.5px; font-weight: 700; text-transform: uppercase; }
        .upac-hm-event-body { display: flex; flex-direction: column; gap: 10px; flex: 1; padding: 22px 24px 26px; }
        .upac-hm-event-meta { font-size: 13.5px; font-weight: 600; color: var(--muted); }
        .upac-hm-event-body > strong { font-size: 19px; line-height: 1.4; }
        .upac-hm-event-body .upac-hm-link { align-self: flex-start; margin-top: auto; }

        /* Vie au campus */
        .upac-hm-mosaic { display: grid; grid-template-columns: 1.3fr 1fr 1fr; grid-template-rows: 250px 250px; gap: 18px; }
        .upac-hm-mosaic-item { position: relative; padding: 0; border: 0; border-radius: 22px; overflow: hidden; background: var(--navy); cursor: zoom-in; }
        .upac-hm-mosaic-item:first-child { grid-row: span 2; }
        .upac-hm-mosaic-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s cubic-bezier(.2,.8,.2,1), opacity .5s; }
        .upac-hm-mosaic-item:hover img { transform: scale(1.07); opacity: .85; }
        .upac-hm-mosaic-item span { position: absolute; left: 14px; bottom: 14px; display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 30px; background: rgba(255,255,255,.92); color: var(--ink); font-size: 13.5px; font-weight: 700; transform: translateY(6px); opacity: .95; transition: transform .4s, background-color .4s; }
        .upac-hm-mosaic-item:hover span { transform: none; background: var(--yellow); }
        .upac-hm-lightbox { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 60px 80px; background: rgba(0,15,30,.92); backdrop-filter: blur(6px); }
        .upac-hm-lightbox figure { margin: 0; text-align: center; }
        .upac-hm-lightbox img { max-width: min(1100px, 100%); max-height: 78vh; border-radius: 18px; box-shadow: 0 40px 80px -20px rgba(0,0,0,.6); }
        .upac-hm-lightbox figcaption { margin-top: 14px; color: #fff; font-weight: 600; }
        .upac-hm-lightbox button { position: absolute; display: inline-flex; width: 52px; height: 52px; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid rgba(255,255,255,.25); background: rgba(255,255,255,.08); color: #fff; font-size: 26px; transition: background-color .3s, color .3s; }
        .upac-hm-lightbox button:hover { background: var(--yellow); color: var(--navy); }
        .upac-hm-lightbox-close { top: 22px; right: 22px; }
        .upac-hm-lightbox-nav.is-prev { left: 20px; top: 50%; transform: translateY(-50%); }
        .upac-hm-lightbox-nav.is-next { right: 20px; top: 50%; transform: translateY(-50%); }

        /* Alumni */
        .upac-hm-arrows { display: flex; gap: 10px; }
        .upac-hm-arrows button { display: inline-flex; width: 54px; height: 54px; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid rgba(0,31,56,.15); background: #fff; color: var(--ink); font-size: 21px; transition: background-color .3s, color .3s, border-color .3s; }
        .upac-hm-arrows button:hover { background: var(--blue); border-color: var(--blue); color: #fff; }
        .upac-hm-alumni-track { display: flex; gap: 24px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding: 6px max(20px, calc((100vw - 1296px) / 2)) 40px; scroll-padding-inline: max(20px, calc((100vw - 1296px) / 2)); }
        .upac-hm-alumni-track::-webkit-scrollbar { display: none; }
        .upac-hm-alumnus { flex: 0 0 min(400px, 84vw); scroll-snap-align: start; display: flex; flex-direction: column; padding: 30px; border-radius: 26px; background: #fff; border: 1px solid rgba(0,31,56,.06); transition: transform .4s, box-shadow .4s; }
        .upac-hm-alumnus:hover { transform: translateY(-6px); box-shadow: 0 30px 50px -32px rgba(0,31,56,.5); }
        .upac-hm-alumnus-top { display: flex; align-items: center; gap: 16px; }
        .upac-hm-alumnus-photo { display: inline-flex; flex: none; width: 68px; height: 68px; align-items: center; justify-content: center; border-radius: 50%; overflow: hidden; border: 3px solid var(--yellow); background: var(--blue); color: #fff; font-weight: 700; }
        .upac-hm-alumnus-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .upac-hm-alumnus-top strong { display: block; font-family: var(--rs-ff-title); font-size: 18px; line-height: 1.3; color: var(--ink); }
        .upac-hm-alumnus-top small { display: block; margin-top: 3px; font-size: 13.5px; font-weight: 600; color: var(--blue); }
        .upac-hm-alumnus h3 { margin: 22px 0 10px; font-size: 18.5px; line-height: 1.4; color: var(--ink); }
        .upac-hm-alumnus p { margin: 0 0 20px; font-size: 15px; line-height: 1.65; color: var(--muted); }
        .upac-hm-alumnus-foot { display: flex; flex-wrap: wrap; gap: 8px; margin-top: auto; }
        .upac-hm-alumnus-foot span { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 20px; background: var(--cream); font-size: 12.5px; font-weight: 700; color: var(--blue); }

        /* Admission */
        .upac-hm-cta-wrap { padding-top: 40px; }
        .upac-hm-cta { position: relative; display: grid; grid-template-columns: 1.1fr .9fr; gap: 50px; align-items: center; padding: 70px; border-radius: 36px; overflow: hidden; color: rgba(255,255,255,.8); background: linear-gradient(120deg, rgba(0,31,56,.96), rgba(0,58,101,.86)), url('{{ asset('storage/pages/seed/amphitheatre.jpg') }}') center / cover; }
        .upac-hm-cta::after { content: ""; position: absolute; width: 460px; height: 460px; right: -120px; bottom: -220px; border-radius: 50%; background: radial-gradient(circle, rgba(253,199,47,.3), transparent 65%); }
        .upac-hm-cta > * { position: relative; z-index: 1; }
        .upac-hm-cta-badge { display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border-radius: 30px; background: rgba(255,255,255,.1); color: #fff; font-size: 13.5px; font-weight: 700; }
        .upac-hm-cta-badge span { width: 9px; height: 9px; border-radius: 50%; background: #3ee07f; box-shadow: 0 0 0 0 rgba(62,224,127,.7); animation: upac-hm-pulse 1.8s infinite; }
        @keyframes upac-hm-pulse { 70% { box-shadow: 0 0 0 10px rgba(62,224,127,0); } 100% { box-shadow: 0 0 0 0 rgba(62,224,127,0); } }
        .upac-hm-cta h2 { margin: 20px 0 16px; font-size: clamp(32px, 3.6vw, 48px); line-height: 1.12; color: #fff; }
        .upac-hm-cta h2 em { color: var(--yellow); }
        .upac-hm-cta p { font-size: 17px; color: rgba(255,255,255,.78); }
        .upac-hm-cta-steps { list-style: none; margin: 0; padding: 0; display: grid; gap: 14px; }
        .upac-hm-cta-steps li { display: flex; gap: 16px; align-items: center; padding: 18px 20px; border-radius: 20px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); backdrop-filter: blur(6px); transition: transform .35s, background-color .35s; }
        .upac-hm-cta-steps li:hover { transform: translateX(-6px); background: rgba(255,255,255,.12); }
        .upac-hm-cta-steps li > span { display: inline-flex; flex: none; width: 46px; height: 46px; align-items: center; justify-content: center; border-radius: 14px; background: var(--yellow); color: var(--navy); font-family: var(--rs-ff-title); font-size: 21px; font-weight: 700; }
        .upac-hm-cta-steps strong { display: block; color: #fff; font-size: 16.5px; }
        .upac-hm-cta-steps small { display: block; font-size: 14px; color: rgba(255,255,255,.65); }

        /* Responsive */
        @media (max-width: 1199px) {
            .upac-hm-quick-grid { grid-template-columns: repeat(2, 1fr); }
            .upac-hm-quick-item:nth-child(3) { border-left: 0; }
            .upac-hm-quick-item:nth-child(n+3) { border-top: 1px solid #edf0f3; }
            .upac-hm-programs { grid-template-columns: repeat(3, 1fr); }
            .upac-hm-leader { grid-template-columns: 140px 1fr; gap: 22px; }
            .upac-hm-cta { padding: 50px; }
        }
        @media (max-width: 991px) {
            .upac-hm-section { padding: 90px 0; }
            .upac-hm-stats-grid { grid-template-columns: repeat(2, 1fr); row-gap: 40px; }
            .upac-hm-stat:nth-child(3) { border-left: 0; }
            .upac-hm-programs { grid-template-columns: repeat(2, 1fr); }
            .upac-hm-why-aside { position: static; }
            .upac-hm-news, .upac-hm-news.is-wide { grid-template-columns: 1fr 1fr; }
            .upac-hm-news:not(.is-wide) .upac-hm-news-card.is-lead { grid-row: auto; grid-column: span 2; }
            .upac-hm-mosaic { grid-template-columns: 1fr 1fr; grid-template-rows: 300px 200px 200px; }
            .upac-hm-mosaic-item:first-child { grid-row: auto; grid-column: span 2; }
            .upac-hm-cta { grid-template-columns: 1fr; }
        }
        @media (max-width: 767px) {
            .upac-hs { min-height: 0; padding: 120px 0 118px; }
            .upac-hs-inner { align-items: flex-end; }
            .upac-hs-shade { background: linear-gradient(180deg, rgba(0,18,36,.55) 0%, rgba(0,24,48,.55) 35%, rgba(0,18,36,.95) 78%); }
            .upac-hs-title { font-size: clamp(32px, 9vw, 44px); }
            .upac-hs-text { margin-bottom: 26px; font-size: 16px; }
            .upac-hs-btns .upac-hm-btn { padding-left: 20px; padding-right: 20px; }
            .upac-hs-navwrap { margin-top: 30px; }
            .upac-hs-nav { gap: 14px; align-items: center; }
            .upac-hs-tab { padding-bottom: 0; }
            .upac-hs-tab-num { display: none; }
            .upac-hs-count { display: none; }
            .upac-hs-controls button { width: 40px; height: 40px; font-size: 17px; }
            .upac-hm-quick { margin-top: -90px; }
            .upac-hm-quick-grid { grid-template-columns: 1fr 1fr; gap: 1px; background: #edf0f3; border-radius: 22px; }
            .upac-hm-quick-item { flex-direction: column; align-items: flex-start; gap: 12px; padding: 18px 16px; background: #fff; border: 0 !important; }
            .upac-hm-quick-item strong { font-size: 15.5px; }
            .upac-hm-quick-item small { font-size: 12.5px; }
            .upac-hm-quick-arrow { position: absolute; top: 16px; right: 14px; }
            .upac-hm-quick-item > i:first-child { width: 44px; height: 44px; font-size: 20px; }
            .upac-hm-marquee { margin-top: 50px; }
            .upac-hm-marquee span { font-size: 17px; }
            .upac-hm-section { padding: 72px 0; }
            .upac-hm-intro { padding-top: 80px; }
            .upac-hm-collage { padding: 0 34px 50px 0; }
            .upac-hm-collage-badge { left: -8px; top: 20px; padding: 14px 18px; }
            .upac-hm-collage-badge strong { font-size: 32px; }
            .upac-hm-collage-chip { left: 14px; bottom: 14px; font-size: 12.5px; }
            .upac-hm-stat { padding: 0 16px; }
            .upac-hm-programs { grid-template-columns: 1fr; }
            .upac-hm-program.is-featured { grid-column: auto; }
            .upac-hm-program { min-height: 0; }
            .upac-hm-reasons { grid-template-columns: 1fr; }
            .upac-hm-reason:nth-child(even), .upac-hm-reason.is-visible:nth-child(even) { transform: none; }
            .upac-hm-leader { grid-template-columns: 1fr; padding: 24px; }
            .upac-hm-leader-photo { max-width: 200px; }
            .upac-hm-news, .upac-hm-news.is-wide { grid-template-columns: 1fr; }
            .upac-hm-news:not(.is-wide) .upac-hm-news-card.is-lead { grid-column: auto; }
            .upac-hm-mosaic { grid-template-columns: 1fr 1fr; grid-template-rows: 220px 150px 150px; gap: 12px; }
            .upac-hm-mosaic-item span { font-size: 12px; padding: 6px 10px; }
            .upac-hm-cta { padding: 36px 24px; border-radius: 26px; gap: 30px; }
            .upac-hm-lightbox { padding: 70px 14px; }
            .upac-hm-lightbox-nav.is-prev, .upac-hm-lightbox-nav.is-next { top: auto; bottom: 18px; transform: none; }
            .upac-hm-lightbox-nav.is-prev { left: calc(50% - 62px); }
            .upac-hm-lightbox-nav.is-next { right: calc(50% - 62px); }
        }
        @media (prefers-reduced-motion: reduce) {
            .upac-hm .upac-reveal { opacity: 1; transform: none; transition: none; }
            .upac-hm-marquee-track, .upac-hm-collage-badge, .upac-hm-collage-chip { animation: none; }
        }
    </style>

    <script>
        (() => {
            const root = document.querySelector('.upac-hm');
            if (!root) return;
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Compteurs animés
            const animateCount = (el) => {
                const target = parseFloat(el.dataset.count);
                if (reduced || !target) return;
                const from = target >= 1900 ? target - 40 : 0; // une année compte depuis peu avant
                const start = performance.now();
                const step = (now) => {
                    const p = Math.min(1, (now - start) / 1600);
                    el.textContent = Math.round(from + (target - from) * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            };

            // Apparition au défilement
            const reveal = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    entry.target.querySelectorAll('[data-count]').forEach(animateCount);
                    // Une fois apparu, l'élément retrouve ses propres effets de survol
                    entry.target.addEventListener('transitionend', () => entry.target.classList.remove('upac-reveal', 'is-visible'), { once: true });
                    reveal.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            root.querySelectorAll('.upac-reveal').forEach((el) => reveal.observe(el));
        })();
    </script>
</div>
