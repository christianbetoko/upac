<div>
@section('meta_tags')
    <meta name="description" content="{{ $department->tr('meta_description') ?: \Illuminate\Support\Str::limit($department->tr('description'), 160) }}">
    <meta property="og:title" content="{{ $department->tr('name') }} - U.PA.C">
    <meta property="og:description" content="{{ $department->tr('meta_description') ?: \Illuminate\Support\Str::limit($department->tr('description'), 160) }}">
    <meta property="og:image" content="{{ $department->coverUrl() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@php
    $applyUrl = fn ($program = null) => $program?->apply_url ?: route('admission');
    $figures = collect($department->tr('key_figures') ?? []);
    $highlights = collect($department->tr('highlights') ?? []);
    $partners = collect($department->tr('partners') ?? []);
    $steps = collect($department->tr('admission_steps') ?? []);
    $careerIcons = ['ri-briefcase-4-line', 'ri-server-line', 'ri-database-2-line', 'ri-shield-keyhole-line', 'ri-user-star-line', 'ri-graduation-cap-line', 'ri-code-s-slash-line', 'ri-team-line'];
    // Le « terminal » convient aux filières numériques ; les autres ont une carte de synthèse.
    $isTech = \Illuminate\Support\Str::contains($department->slug, ['informatique', 'numerique', 'reseau']);
    $terminal = collect([
        '$ upac --filiere ' . $department->slug,
        '> ' . $department->tr('name'),
        $department->faculty ? '> ' . $department->faculty->name : null,
    ])->merge($programs->map(fn ($p) => '✔ ' . $p->label() . ($p->duration_years ? ' · ' . $p->duration_years . ' ans' : '') . ($p->credits ? ' · ' . $p->credits . ' crédits' : '')))
      ->push('$ ./candidater')
      ->filter()->values();
    // Photos selon le contexte (admin > Départements > onglet Photos), avec photos du campus par défaut
    $presentationPhotos = $department->photosOrDefault('presentation', 2);
    $practicePhotos = $department->photosOrDefault('pratique', 3);
    $careerPhoto = $department->photos('debouches')->first();
    $heroPhoto = $department->image ? $department->coverUrl() : ($presentationPhotos->first()['url'] ?? null);
    $galleryPhotos = $department->photos('vie');
    $galleryIsCampus = false;
    if ($galleryPhotos->isEmpty()) {
        $galleryIsCampus = true;
        $galleryPhotos = \App\Models\CampusLifePhoto::where('status', true)->whereNotNull('image_path')->latest()->take(8)->get()
            ->map(fn ($p) => ['url' => asset('storage/' . $p->image_path), 'caption' => $p->title, 'context' => 'vie']);
    }
    $nav = collect([
        'presentation' => 'Présentation',
        'parcours' => $programs->isNotEmpty() ? 'Parcours' : null,
        'programme' => $programs->isNotEmpty() ? 'Programme des cours' : null,
        'debouches' => $programs->isNotEmpty() ? 'Compétences & débouchés' : null,
        'galerie' => $galleryPhotos->isNotEmpty() ? 'En images' : null,
        'admission' => 'Admission',
        'contact' => 'Contact',
    ])->filter();
@endphp

<main class="upac-fil">

    <!-- ============ HERO ============ -->
    <section class="upac-fil-hero">
        @if($heroPhoto)
        <div class="upac-fil-hero-photo" style="background-image: url('{{ $heroPhoto }}')" aria-hidden="true"></div>
        @endif
        <canvas class="upac-fil-neural" data-neural aria-hidden="true"></canvas>
        <div class="upac-fil-hero-grid" aria-hidden="true"></div>
        <div class="container position-relative">
            <nav class="upac-hero-crumbs" aria-label="{{ __('Fil d\'Ariane') }}">
                <a href="{{ route('home') }}"><i class="ri-home-5-line" aria-hidden="true"></i> {{ __('Accueil') }}</a>
                <i class="ri-arrow-right-s-line"></i>
                <span>{{ __('Formations') }}</span>
                @if($department->faculty)
                    <i class="ri-arrow-right-s-line"></i>
                    <span>{{ $department->faculty->name }}</span>
                @endif
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    @if($department->faculty)
                    <span class="upac-hero-kicker">{{ $department->faculty->name }}</span>
                    @endif
                    <h1 class="upac-fil-title upac-reveal">{{ $department->tr('name') }}</h1>
                    @if($department->tr('tagline'))
                        <p class="upac-fil-tagline upac-reveal">{{ $department->tr('tagline') }}</p>
                    @endif
                    @if($department->tr('description'))
                        <p class="upac-fil-intro upac-reveal">{{ $department->tr('description') }}</p>
                    @endif
                    <div class="upac-fil-hero-actions upac-reveal">
                        <a class="rs-btn has-theme-yellow" href="{{ $applyUrl() }}">{{ __('Je candidate') }} <i class="ri-arrow-right-line ms-1"></i></a>
                        @if($programs->isNotEmpty())
                        <a class="upac-fil-ghost" href="#programme"><i class="ri-book-open-line"></i> {{ __('Explorer le programme') }}</a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-5">
                    @if(! $isTech)
                    <div class="upac-fil-summary upac-reveal" aria-label="{{ __('Résumé de la filière') }}">
                        <span class="upac-fil-summary-icon"><i class="{{ $department->icon ?: 'ri-graduation-cap-line' }}" aria-hidden="true"></i></span>
                        <strong>{{ $department->tr('name') }}</strong>
                        @if($department->faculty)<small>{{ $department->faculty->name }}</small>@endif
                        <ul>
                            @forelse($programs as $p)
                                <li><i class="ri-check-line" aria-hidden="true"></i>{{ $p->label() }}{{ $p->duration_years ? ' · ' . $p->duration_years . ' ans' : '' }}{{ $p->credits ? ' · ' . $p->credits . ' crédits' : '' }}</li>
                            @empty
                                <li><i class="ri-check-line" aria-hidden="true"></i>{{ __('Formation en système LMD') }}</li>
                            @endforelse
                            <li><i class="ri-check-line" aria-hidden="true"></i>{{ __('Cours de jour et du soir') }}</li>
                            <li><i class="ri-check-line" aria-hidden="true"></i>{{ __('Diplôme agréé par l\'État congolais') }}</li>
                        </ul>
                    </div>
                    @else
                    <div class="upac-fil-terminal upac-reveal" aria-label="{{ __('Résumé de la filière') }}">
                        <div class="upac-fil-terminal-bar">
                            <span></span><span></span><span></span>
                            <small>{{ 'upac@' . \Illuminate\Support\Str::limit($department->slug, 22, '') }}: ~</small>
                        </div>
                        <div class="upac-fil-terminal-body" data-terminal='@json($terminal)'>
                            @foreach($terminal as $line)
                                <div class="upac-fil-terminal-line">{{ $line }}</div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            @if($figures->isNotEmpty())
            <div class="upac-fil-figures">
                @foreach($figures as $figure)
                <div class="upac-fil-figure upac-reveal" style="--d: {{ $loop->index * 90 }}ms">
                    <strong>
                        @if(is_numeric($figure['value'] ?? null))
                            <span data-count="{{ $figure['value'] }}">0</span>{{ $figure['suffix'] ?? '' }}
                        @else
                            {{ $figure['value'] ?? '' }}{{ $figure['suffix'] ?? '' }}
                        @endif
                    </strong>
                    <span>{{ $figure['label'] ?? '' }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- ============ NAVIGATION DE PAGE ============ -->
    <nav class="upac-fil-subnav" aria-label="{{ __('Sections de la page') }}">
        <div class="container">
            <div class="upac-fil-subnav-inner">
                @foreach($nav as $id => $label)
                    <a href="#{{ $id }}" data-spy="{{ $id }}">{{ $label }}</a>
                @endforeach
                <a class="upac-fil-subnav-cta" href="{{ $applyUrl() }}">{{ __('Candidater') }}</a>
            </div>
        </div>
    </nav>

    <!-- ============ PRÉSENTATION ============ -->
    <section id="presentation" class="upac-fil-section bg-primary">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <span class="upac-fil-eyebrow upac-reveal">{{ __('La filière') }}</span>
                    <h2 class="upac-fil-h2 upac-reveal">{{ __('Pourquoi choisir cette filière ?') }}</h2>
                    @if($department->tr('content'))
                        <div class="upac-fil-richtext upac-reveal">{!! \App\Support\SafeHtml::clean($department->tr('content')) !!}</div>
                    @endif
                    @if($presentationPhotos->isNotEmpty())
                    <div class="upac-fil-collage upac-reveal {{ $presentationPhotos->count() > 1 ? 'is-duo' : '' }}">
                        @foreach($presentationPhotos as $photo)
                        <figure>
                            <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] ?? $department->tr('name') }}" loading="lazy">
                            @if($photo['caption'])<figcaption>{{ $photo['caption'] }}</figcaption>@endif
                        </figure>
                        @endforeach
                        <span class="upac-fil-collage-badge"><i class="{{ $department->icon ?: 'ri-graduation-cap-line' }}" aria-hidden="true"></i></span>
                    </div>
                    @endif
                </div>
                <div class="col-lg-7">
                    @if($highlights->isNotEmpty())
                    <div class="upac-fil-highlights">
                        @foreach($highlights as $item)
                        <div class="upac-fil-highlight upac-reveal" style="--d: {{ $loop->index * 80 }}ms">
                            <span class="upac-fil-highlight-icon"><i class="{{ $item['icon'] ?? 'ri-sparkling-2-line' }}"></i></span>
                            <h3>{{ $item['title'] ?? '' }}</h3>
                            @if(! empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if($programs->isNotEmpty())
    <!-- ============ PARCOURS ============ -->
    <section id="parcours" class="upac-fil-section upac-fil-dark">
        <div class="container">
            <div class="text-center mb-50">
                <span class="upac-fil-eyebrow is-light upac-reveal">{{ __('Votre trajectoire') }}</span>
                <h2 class="upac-fil-h2 text-white upac-reveal">{{ __('Du premier programme au diplôme d\'expert') }}</h2>
            </div>

            <!-- frise des années -->
            <div class="upac-fil-path upac-reveal" role="list">
                @foreach($programs as $program)
                    @for($y = 1; $y <= max(1, (int) $program->duration_years); $y++)
                    @php($isLast = $y === max(1, (int) $program->duration_years))
                    <div class="upac-fil-path-step {{ $isLast ? 'is-diploma' : '' }}" role="listitem" style="--d: {{ ($loop->index * 3 + $y) * 120 }}ms">
                        <span class="upac-fil-path-dot">{{ $program->yearPrefix() }}{{ $y }}</span>
                        <span class="upac-fil-path-label">
                            @if($isLast)
                                <i class="ri-medal-line"></i> {{ $program->degreeLabel() }}
                            @else
                                {{ $program->degreeLabel() }} {{ $y }}
                            @endif
                        </span>
                    </div>
                    @endfor
                @endforeach
            </div>

            <div class="row g-4 mt-30">
                @foreach($programs as $program)
                <div class="col-lg-6">
                    <article class="upac-fil-program upac-reveal" style="--d: {{ $loop->index * 120 }}ms">
                        <div class="upac-fil-program-head">
                            <span class="upac-fil-program-degree">{{ $program->degreeLabel() }}</span>
                            @if($program->tr('mention'))<span class="upac-fil-program-mention">{{ __('Mention') }} {{ $program->tr('mention') }}</span>@endif
                        </div>
                        <h3>{{ $program->tr('name') }}</h3>
                        @if($program->tr('summary'))<p>{{ $program->tr('summary') }}</p>@endif
                        <div class="upac-fil-program-meta">
                            @if($program->duration_years)<span><i class="ri-time-line"></i> {{ $program->duration_years }} {{ __('ans') }}</span>@endif
                            @if($program->credits)<span><i class="ri-stack-line"></i> {{ $program->credits }} {{ __('crédits') }}</span>@endif
                            <span><i class="ri-book-open-line"></i> {{ $program->courses->count() }} {{ __('unités d\'enseignement') }}</span>
                            <span><i class="ri-calendar-check-line"></i> {{ $program->tr('hours_label') ?: number_format($program->totalHours(), 0, ',', ' ') . ' h' }}</span>
                        </div>
                        @if($program->listOf('specialties')->isNotEmpty())
                        <div class="upac-fil-chips">
                            @foreach($program->listOf('specialties') as $specialty)
                                <span>{{ $specialty }}</span>
                            @endforeach
                        </div>
                        @endif
                        @if($program->tr('diploma'))
                            <p class="upac-fil-program-diploma"><i class="ri-graduation-cap-line"></i> {{ $program->tr('diploma') }}</p>
                        @endif
                        <div class="upac-fil-program-actions">
                            <a href="#programme" class="upac-fil-link" onclick="window.dispatchEvent(new CustomEvent('filiere-program', { detail: {{ $program->id }} }))">
                                {{ __('Voir le programme') }} <i class="ri-arrow-right-line"></i>
                            </a>
                            @if($program->hasDocument())
                            <a href="{{ route('program-document', $program->slug) }}" class="upac-fil-link is-muted"><i class="ri-download-2-line"></i> {{ __('Brochure') }}</a>
                            @endif
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($practicePhotos->isNotEmpty())
    <!-- ============ EN PRATIQUE (photos) ============ -->
    <section class="upac-fil-practice" aria-label="{{ __('La formation en pratique') }}">
        <div class="upac-fil-practice-grid count-{{ $practicePhotos->count() }}">
            @foreach($practicePhotos as $photo)
            <figure class="upac-reveal" style="--d: {{ $loop->index * 110 }}ms">
                <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] ?? $department->tr('name') }}" loading="lazy">
                <figcaption>
                    @if($loop->first)<span>{{ __('En pratique') }}</span>@endif
                    {{ $photo['caption'] ?? $department->tr('name') }}
                </figcaption>
            </figure>
            @endforeach
        </div>
    </section>
    @endif

    @if($programs->isNotEmpty())
    <!-- ============ PROGRAMME DES COURS ============ -->
    <section id="programme" class="upac-fil-section bg-primary"
             x-data="filiereExplorer(@js($explorer))"
             x-on:filiere-program.window="selectProgram($event.detail)">
        <div class="container">
            <div class="upac-fil-explorer-head">
                <div>
                    <span class="upac-fil-eyebrow upac-reveal">{{ __('Programme des cours') }}</span>
                    <h2 class="upac-fil-h2 upac-reveal">{{ __('Explorez chaque semestre, cours par cours') }}</h2>
                </div>
                <div class="upac-fil-search">
                    <i class="ri-search-line"></i>
                    <input type="search" x-model.debounce.200ms="query" placeholder="{{ __('Chercher un cours ou un code (ex : réseaux, ALG1113)') }}" aria-label="{{ __('Chercher un cours') }}">
                    <button type="button" x-show="query" x-on:click="query = ''" aria-label="{{ __('Effacer') }}"><i class="ri-close-line"></i></button>
                </div>
            </div>

            <!-- choix du parcours -->
            <div class="upac-fil-programs-switch" x-show="programs.length > 1" role="tablist">
                <template x-for="p in programs" :key="p.id">
                    <button type="button" role="tab" :class="{ 'is-active': p.id === programId }" :aria-selected="p.id === programId" x-on:click="selectProgram(p.id)" x-text="p.label"></button>
                </template>
            </div>

            <!-- semestres -->
            <div class="upac-fil-semesters" x-show="!query" role="tablist">
                <template x-for="s in program.semesters" :key="program.id + '-' + s.number">
                    <button type="button" role="tab" :class="{ 'is-active': s.number === semester }" x-on:click="semester = s.number">
                        <small x-text="program.prefix + s.year"></small>
                        <span x-text="'Semestre ' + s.number"></span>
                    </button>
                </template>
            </div>

            <div class="upac-fil-explorer" :class="{ 'is-search': query }">
                <!-- résumé du semestre -->
                <aside class="upac-fil-summary" x-show="!query && current">
                    <div class="upac-fil-summary-credits">
                        <svg viewBox="0 0 120 120" aria-hidden="true">
                            <circle cx="60" cy="60" r="52" class="track"></circle>
                            <circle cx="60" cy="60" r="52" class="value" :style="`stroke-dashoffset: ${326.7 - 326.7 * Math.min(1, (current?.credits || 0) / 30)}`"></circle>
                        </svg>
                        <div><strong x-text="current?.credits"></strong><span>{{ __('crédits') }}</span></div>
                    </div>
                    <p class="upac-fil-summary-title">
                        <span x-text="program.prefix + current?.year"></span> {{ __('· Semestre') }} <span x-text="current?.number"></span>
                    </p>
                    <ul class="upac-fil-summary-list">
                        <li><span><i class="is-cm"></i> {{ __('Cours magistraux') }}</span><strong x-text="current?.cm + ' h'"></strong></li>
                        <li><span><i class="is-td"></i> {{ __('Travaux dirigés') }}</span><strong x-text="current?.td + ' h'"></strong></li>
                        <li><span><i class="is-tp"></i> {{ __('Travaux pratiques') }}</span><strong x-text="current?.tp + ' h'"></strong></li>
                        <li class="is-total"><span>{{ __('Volume total') }}</span><strong x-text="current?.hours + ' h'"></strong></li>
                    </ul>
                    <div class="upac-fil-summary-bar" aria-hidden="true">
                        <span class="is-cm" :style="`width: ${pct(current?.cm, current?.hours)}%`"></span>
                        <span class="is-td" :style="`width: ${pct(current?.td, current?.hours)}%`"></span>
                        <span class="is-tp" :style="`width: ${pct(current?.tp, current?.hours)}%`"></span>
                    </div>
                    <p class="upac-fil-summary-count"><strong x-text="current?.courses.length"></strong> {{ __('unités d\'enseignement') }}</p>
                </aside>

                <!-- liste des cours -->
                <div class="upac-fil-courses">
                    <template x-if="query">
                        <p class="upac-fil-results"><strong x-text="results.length"></strong> résultat(s) pour « <span x-text="query"></span> {{ __('» dans') }} <span x-text="program.label"></span></p>
                    </template>

                    <template x-for="group in groups" :key="group.key">
                        <div class="upac-fil-group">
                            <h4 class="upac-fil-group-title" x-show="group.label" :class="'is-' + group.key">
                                <span x-text="group.label"></span>
                                <small x-text="group.credits + ' crédits'"></small>
                            </h4>
                            <template x-for="(course, index) in group.courses" :key="course.id">
                                <div class="upac-fil-course" :style="`--d: ${index * 35}ms`">
                                    <span class="upac-fil-course-code" x-text="course.code || '—'"></span>
                                    <div class="upac-fil-course-body">
                                        <span class="upac-fil-course-group" x-show="course.group" x-text="course.group"></span>
                                        <h5 x-text="course.title"></h5>
                                        <small class="upac-fil-course-note" x-show="course.note" x-text="course.note"></small>
                                        <div class="upac-fil-course-bar" :title="`CM ${course.cm} h · TD ${course.td} h · TP ${course.tp} h`">
                                            <span class="is-cm" :style="`width: ${pct(course.cm, maxHours)}%`"></span>
                                            <span class="is-td" :style="`width: ${pct(course.td, maxHours)}%`"></span>
                                            <span class="is-tp" :style="`width: ${pct(course.tp, maxHours)}%`"></span>
                                        </div>
                                        <span class="upac-fil-course-hours">
                                            <template x-if="query"><b class="upac-fil-course-sem" x-text="program.prefix + Math.ceil(course.semester / 2) + ' · S' + course.semester"></b></template>
                                            {{ __('CM') }} <b x-text="course.cm"></b> {{ __('h · TD') }} <b x-text="course.td"></b> {{ __('h · TP') }} <b x-text="course.tp"></b> h
                                        </span>
                                    </div>
                                    <span class="upac-fil-course-credits" :class="{ 'is-zero': !course.credits }">
                                        <strong x-text="course.credits"></strong>
                                        <small>{{ __('crédit') }}<span x-show="course.credits > 1">s</span></small>
                                    </span>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="query && results.length === 0">
                        <div class="upac-fil-noresult">
                            <i class="ri-search-eye-line"></i>
                            <p>{{ __('Aucun cours ne correspond à cette recherche.') }}</p>
                        </div>
                    </template>

                    <div class="upac-fil-legend">
                        <span><i class="is-cm"></i> {{ __('CM : cours magistraux') }}</span>
                        <span><i class="is-td"></i> {{ __('TD : travaux dirigés') }}</span>
                        <span><i class="is-tp"></i> {{ __('TP : travaux pratiques') }}</span>
                    </div>
                </div>
            </div>

            <!-- documents officiels -->
            @foreach($programs->filter->hasDocument() as $program)
            <div class="upac-fil-official" x-show="programId === {{ $program->id }}" x-data="{ open: false }">
                <div class="upac-fil-official-bar">
                    <span><i class="ri-file-pdf-2-line"></i> <strong>{{ $program->documentLabel() }}</strong> <small>{{ __('Document officiel de l\'université') }}</small></span>
                    <span class="d-flex gap-2 flex-wrap">
                        @if($program->isReadableOnline())
                        <button type="button" class="upac-fil-official-btn" x-on:click="open = !open">
                            <i :class="open ? 'ri-eye-off-line' : 'ri-eye-line'"></i> <span x-text="open ? 'Masquer' : 'Lire en ligne'"></span>
                        </button>
                        @endif
                        <a class="upac-fil-official-btn is-light" href="{{ route('program-document', $program->slug) }}"><i class="ri-download-2-line"></i> {{ __('Télécharger') }}</a>
                    </span>
                </div>
                @if($program->isReadableOnline())
                <div x-show="open" x-collapse.duration.400ms>
                    <x-document-viewer class="mt-20"
                        :url="$program->documentUrl()"
                        :download-url="route('program-document', $program->slug)"
                        :type="$program->isPdf() ? 'pdf' : 'image'"
                        :title="$program->documentLabel()"
                        :file-name="$program->document_name" />
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </section>

    <!-- ============ COMPÉTENCES & DÉBOUCHÉS ============ -->
    <section id="debouches" class="upac-fil-section" x-data="{ tab: {{ $programs->first()->id }} }">
        <div class="container">
            <div class="upac-fil-explorer-head">
                <div>
                    <span class="upac-fil-eyebrow upac-reveal">{{ __('Après la formation') }}</span>
                    <h2 class="upac-fil-h2 upac-reveal">{{ __('Ce que vous saurez faire, et où vous l\'exercerez') }}</h2>
                </div>
                @if($careerPhoto)
                <figure class="upac-fil-career-photo upac-reveal">
                    <img src="{{ $careerPhoto['url'] }}" alt="{{ $careerPhoto['caption'] ?? 'Débouchés' }}" loading="lazy">
                    @if($careerPhoto['caption'])<figcaption><i class="ri-briefcase-4-line" aria-hidden="true"></i> {{ $careerPhoto['caption'] }}</figcaption>@endif
                </figure>
                @endif
                @if($programs->count() > 1)
                <div class="upac-fil-programs-switch mb-0" role="tablist">
                    @foreach($programs as $program)
                        <button type="button" role="tab" :class="{ 'is-active': tab === {{ $program->id }} }" x-on:click="tab = {{ $program->id }}">{{ $program->label() }}</button>
                    @endforeach
                </div>
                @endif
            </div>

            @foreach($programs as $program)
            <div x-show="tab === {{ $program->id }}" x-transition.opacity.duration.300ms @if(! $loop->first) style="display: none" @endif>
                <div class="row g-4">
                    @if($program->listOf('skills')->isNotEmpty())
                    <div class="col-lg-6">
                        <div class="upac-fil-skills">
                            <h3><i class="ri-lightbulb-flash-line"></i> {{ __('Compétences visées') }}</h3>
                            <p class="upac-fil-muted">{{ __('Le diplômé est capable de :') }}</p>
                            <ul>
                                @foreach($program->listOf('skills') as $skill)
                                    <li style="--d: {{ $loop->index * 60 }}ms"><i class="ri-checkbox-circle-fill"></i> {{ $skill }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                    @if($program->listOf('careers')->isNotEmpty())
                    <div class="col-lg-6">
                        <h3 class="upac-fil-h3"><i class="ri-briefcase-4-line"></i> {{ __('Débouchés') }}</h3>
                        <div class="upac-fil-careers">
                            @foreach($program->listOf('careers') as $career)
                            <div class="upac-fil-career" style="--d: {{ $loop->index * 60 }}ms">
                                <i class="{{ $careerIcons[$loop->index % count($careerIcons)] }}"></i>
                                <span>{{ $career }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                @if($program->listOf('key_courses')->isNotEmpty())
                <div class="upac-fil-keycourses">
                    <h3 class="upac-fil-h3"><i class="ri-sparkling-2-line"></i> {{ __('Enseignements phares') }}</h3>
                    <div class="upac-fil-marquee" aria-label="{{ __('Enseignements phares') }}">
                        <div class="upac-fil-marquee-track">
                            @foreach([1, 2] as $copy)
                                @foreach($program->listOf('key_courses') as $course)
                                    <span @if($copy === 2) aria-hidden="true" @endif>{{ $course }}</span>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($galleryPhotos->isNotEmpty())
    <!-- ============ EN IMAGES ============ -->
    <section id="galerie" class="upac-fil-section upac-fil-gallery"
             x-data="{ photos: @js($galleryPhotos->values()), open: null,
                       show(i) { this.open = i; document.documentElement.style.overflow = 'hidden'; },
                       close() { this.open = null; document.documentElement.style.overflow = ''; },
                       move(step) { this.open = (this.open + step + this.photos.length) % this.photos.length; } }"
             x-on:keydown.escape.window="open !== null && close()"
             x-on:keydown.arrow-right.window="open !== null && move(1)"
             x-on:keydown.arrow-left.window="open !== null && move(-1)">
        <div class="container">
            <div class="text-center mb-50">
                <span class="upac-fil-eyebrow upac-reveal">{{ $galleryIsCampus ? 'Vie étudiante' : 'La filière en images' }}</span>
                <h2 class="upac-fil-h2 upac-reveal">{{ $galleryIsCampus ? 'Le campus en images' : 'Au cœur de la filière' }}</h2>
            </div>
            <div class="upac-fil-mosaic count-{{ min($galleryPhotos->count(), 6) }}">
                @foreach($galleryPhotos->take(6) as $photo)
                <button type="button" class="upac-fil-mosaic-item upac-reveal" style="--d: {{ $loop->index * 70 }}ms" x-on:click="show({{ $loop->index }})" aria-label="Agrandir : {{ $photo['caption'] ?? 'photo ' . $loop->iteration }}">
                    <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] ?? $department->tr('name') }}" loading="lazy">
                    @if($photo['caption'])<span>{{ $photo['caption'] }}</span>@endif
                    <i class="ri-zoom-in-line" aria-hidden="true"></i>
                </button>
                @endforeach
            </div>
        </div>

        <template x-teleport="body">
            <div class="upac-fil-lightbox" :class="{ 'is-open': open !== null }" :aria-hidden="open === null" x-on:click.self="close()" role="dialog" aria-modal="true" aria-label="{{ __('Visionneuse de photos') }}">
                <button type="button" class="upac-fil-lb-close" x-on:click="close()" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
                <template x-if="photos.length > 1">
                    <button type="button" class="upac-fil-lb-nav is-prev" x-on:click="move(-1)" aria-label="{{ __('Photo précédente') }}"><i class="ri-arrow-left-s-line"></i></button>
                </template>
                <figure>
                    <img :src="open !== null ? photos[open].url : ''" :alt="open !== null ? (photos[open].caption || '') : ''">
                    <figcaption>
                        <span x-text="open !== null ? (photos[open].caption || '') : ''"></span>
                        <small x-text="(open + 1) + ' / ' + photos.length"></small>
                    </figcaption>
                </figure>
                <template x-if="photos.length > 1">
                    <button type="button" class="upac-fil-lb-nav is-next" x-on:click="move(1)" aria-label="{{ __('Photo suivante') }}"><i class="ri-arrow-right-s-line"></i></button>
                </template>
            </div>
        </template>
    </section>
    @endif

    <!-- ============ ADMISSION ============ -->
    <section id="admission" class="upac-fil-section bg-primary">
        <div class="container">
            <div class="text-center mb-50">
                <span class="upac-fil-eyebrow upac-reveal">{{ __('Admission') }}</span>
                <h2 class="upac-fil-h2 upac-reveal">{{ __('Rejoindre la filière en quelques étapes') }}</h2>
            </div>

            @if($steps->isNotEmpty())
            <ol class="upac-fil-steps">
                @foreach($steps as $step)
                <li class="upac-reveal" style="--d: {{ $loop->index * 100 }}ms">
                    <span class="upac-fil-step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $step['title'] ?? '' }}</h3>
                    @if(! empty($step['text']))<p>{{ $step['text'] }}</p>@endif
                </li>
                @endforeach
            </ol>
            @endif

            @if($programs->filter(fn ($p) => filled($p->tr('admission_requirements')))->isNotEmpty())
            <div class="row g-4 mt-20">
                @foreach($programs->filter(fn ($p) => filled($p->tr('admission_requirements'))) as $program)
                <div class="col-lg-6">
                    <div class="upac-fil-requirement upac-reveal">
                        <h3><span>{{ $program->degreeLabel() }}</span> {{ __('Qui peut postuler ?') }}</h3>
                        <div class="upac-fil-richtext">{!! \App\Support\SafeHtml::clean($program->tr('admission_requirements')) !!}</div>
                        <a class="upac-fil-link" href="{{ $applyUrl($program) }}">{{ __('Candidater en :program', ['program' => $program->label()]) }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div class="upac-fil-cta upac-reveal">
                <div>
                    <h3>{{ __('Prêt à écrire la prochaine ligne de votre avenir ?') }}</h3>
                    <p>{{ __('Déposez votre candidature en ligne, notre équipe vous accompagne à chaque étape.') }}</p>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <a class="rs-btn has-theme-yellow" href="{{ $applyUrl() }}">{{ __('Je candidate maintenant') }}</a>
                    @if($contactPhones)
                    <a class="upac-fil-ghost" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhones[0]) }}"><i class="ri-phone-line"></i> {{ __('Nous appeler') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ============ PARTENAIRES & CONTACT ============ -->
    <section id="contact" class="upac-fil-section">
        <div class="container">
            <div class="row g-5">
                @if($partners->isNotEmpty())
                <div class="col-lg-6">
                    <span class="upac-fil-eyebrow upac-reveal">{{ __('Ils nous accompagnent') }}</span>
                    <h2 class="upac-fil-h2 upac-reveal">{{ __('Partenaires') }}</h2>
                    <div class="upac-fil-partners">
                        @foreach($partners as $partner)
                        @php($tag = ! empty($partner['url']) ? 'a' : 'div')
                        <{{ $tag }} class="upac-fil-partner upac-reveal" @if($tag === 'a') href="{{ $partner['url'] }}" target="_blank" rel="noopener" @endif style="--d: {{ $loop->index * 80 }}ms">
                            @if(! empty($partner['logo']))
                                <img src="{{ asset('storage/'.$partner['logo']) }}" alt="{{ $partner['name'] ?? '' }}">
                            @else
                                <span class="upac-fil-partner-initials">{{ collect(explode(' ', $partner['name'] ?? ''))->filter(fn ($w) => mb_strlen($w) > 2)->take(3)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}</span>
                            @endif
                            <span>
                                <strong>{{ $partner['name'] ?? '' }}</strong>
                                @if(! empty($partner['description']))<small>{{ $partner['description'] }}</small>@endif
                            </span>
                            @if($tag === 'a')<i class="ri-arrow-right-up-line"></i>@endif
                        </{{ $tag }}>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="{{ $partners->isNotEmpty() ? 'col-lg-6' : 'col-lg-8 mx-auto' }}">
                    <span class="upac-fil-eyebrow upac-reveal">{{ __('Une question ?') }}</span>
                    <h2 class="upac-fil-h2 upac-reveal">{{ __('Contactez la filière') }}</h2>
                    <div class="upac-fil-contact upac-reveal">
                        @if($contactPhones)
                        <div><i class="ri-phone-line"></i><span><small>{{ __('Téléphone') }}</small>
                            @foreach($contactPhones as $phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@if(! $loop->last)<br>@endif
                            @endforeach
                        </span></div>
                        @endif
                        @if($contactEmail)
                        <div><i class="ri-mail-line"></i><span><small>{{ __('Email') }}</small><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></span></div>
                        @endif
                        @if($department->location)
                        <div><i class="ri-map-pin-2-line"></i><span><small>{{ __('Lieu de formation') }}</small>{{ $department->location }}</span></div>
                        @endif
                        <a class="upac-fil-contact-btn" href="{{ route('contact') }}"><i class="ri-mail-send-line"></i> {{ __('Écrire à l\'université') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    .upac-fil { --blue: var(--rs-theme-blue, var(--upac-blue)); --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --ink: var(--rs-title-tertiary, var(--upac-ink)); --cm: var(--upac-blue); --td: #2b8fd6; --tp: var(--upac-yellow); }
    .upac-fil section[id] { scroll-margin-top: 150px; }
    .upac-fil-section { padding: 110px 0; position: relative; }
    .upac-fil-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--blue); }
    .upac-fil-eyebrow::before { content: ""; width: 26px; height: 2px; background: var(--yellow); }
    .upac-fil-eyebrow.is-light { color: var(--yellow); }
    .upac-fil-h2 { font-size: clamp(28px, 3.4vw, 44px); line-height: 1.15; margin: 12px 0 26px; text-wrap: balance; }
    .upac-fil-h3 { display: flex; align-items: center; gap: 10px; font-size: 22px; margin-bottom: 20px; }
    .upac-fil-h3 i { color: var(--blue); }
    .upac-fil-muted { color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-richtext p, .upac-fil-richtext li { font-size: 16px; line-height: 1.75; }
    .upac-fil-richtext h3 { font-size: 20px; margin: 24px 0 10px; }
    .upac-fil-richtext ul { padding-left: 20px; }
    .upac-fil-richtext li { list-style: disc; }

    /* Apparition au défilement */
    .upac-reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms), transform .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms); }
    .upac-reveal.is-visible { opacity: 1; transform: none; }

    /* ---------- Hero ---------- */
    .upac-fil-hero { position: relative; overflow: hidden; padding: 160px 0 0; color: #fff; background: radial-gradient(1200px 600px at 85% 10%, rgba(43, 143, 214, .35), transparent 60%), radial-gradient(900px 500px at 0% 100%, rgba(253, 199, 47, .12), transparent 60%), linear-gradient(160deg, #00182c 0%, #002a4b 45%, var(--upac-blue) 100%); }
    .upac-fil-neural { position: absolute; inset: 0; width: 100%; height: 100%; }
    .upac-fil-hero-grid { position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px); background-size: 48px 48px; mask-image: radial-gradient(ellipse at 50% 30%, #000 30%, transparent 75%); pointer-events: none; }
    .upac-fil-title { margin: 22px 0 18px; color: #fff; font-size: clamp(36px, 5.2vw, 68px); line-height: 1.05; letter-spacing: -.5px; text-wrap: balance; background: linear-gradient(90deg, #fff 0%, #fff 55%, var(--yellow) 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    .upac-fil-tagline { font-size: clamp(18px, 1.6vw, 22px); font-weight: 500; color: #fff; margin-bottom: 14px; }
    .upac-fil-intro { color: rgba(255,255,255,.75); font-size: 16px; line-height: 1.75; max-width: 600px; }
    .upac-fil-hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
    .upac-fil-ghost { display: inline-flex; align-items: center; gap: 8px; padding: 14px 22px; border-radius: 6px; border: 1px solid rgba(255,255,255,.35); color: #fff; font-weight: 600; transition: background .3s, color .3s; }
    .upac-fil-ghost:hover { background: #fff; color: var(--blue); }

    .upac-fil-terminal { border-radius: 16px; overflow: hidden; background: rgba(0, 14, 28, .78); border: 1px solid rgba(255,255,255,.12); box-shadow: 0 40px 80px -30px rgba(0,0,0,.7), 0 0 0 1px rgba(43,143,214,.15), 0 0 60px -10px rgba(43,143,214,.35); backdrop-filter: blur(10px); transform: perspective(1200px) rotateY(-6deg) rotateX(3deg); transition: transform .6s; }
    .upac-fil-summary { position: relative; padding: 34px 32px; border-radius: 24px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); backdrop-filter: blur(10px); box-shadow: 0 40px 80px -30px rgba(0,0,0,.6); color: #fff; }
    .upac-fil-summary-icon { display: inline-flex; width: 64px; height: 64px; align-items: center; justify-content: center; border-radius: 18px; background: var(--yellow); color: #0b1b33; font-size: 30px; margin-bottom: 18px; }
    .upac-fil-summary strong { display: block; font-family: var(--rs-ff-title); font-size: 26px; line-height: 1.25; }
    .upac-fil-summary small { display: block; margin-top: 6px; color: rgba(255,255,255,.65); font-size: 14px; }
    .upac-fil-summary ul { margin: 22px 0 0; padding: 20px 0 0; list-style: none; border-top: 1px solid rgba(255,255,255,.14); display: grid; gap: 12px; }
    .upac-fil-summary li { display: flex; align-items: center; gap: 10px; font-size: 15.5px; color: rgba(255,255,255,.9); }
    .upac-fil-summary li i { display: inline-flex; width: 26px; height: 26px; flex: none; align-items: center; justify-content: center; border-radius: 50%; background: rgba(94,224,138,.18); color: #5ee08a; }
    .upac-fil-terminal:hover { transform: perspective(1200px) rotateY(0) rotateX(0); }
    .upac-fil-terminal-bar { display: flex; align-items: center; gap: 7px; padding: 12px 16px; background: rgba(255,255,255,.05); border-bottom: 1px solid rgba(255,255,255,.08); }
    .upac-fil-terminal-bar > span { width: 11px; height: 11px; border-radius: 50%; background: #ff5f57; }
    .upac-fil-terminal-bar > span:nth-child(2) { background: #febc2e; }
    .upac-fil-terminal-bar > span:nth-child(3) { background: #28c840; }
    .upac-fil-terminal-bar small { margin-left: 10px; color: rgba(255,255,255,.5); font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; }
    .upac-fil-terminal-body { min-height: 230px; padding: 20px 22px 26px; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 14px; line-height: 1.9; color: #cfe6ff; }
    .upac-fil-terminal-line { white-space: pre-wrap; word-break: break-word; }
    .upac-fil-terminal-line.is-cmd { color: var(--yellow); }
    .upac-fil-terminal-line.is-ok { color: #5ee08a; }
    .upac-fil-terminal-cursor { display: inline-block; width: 9px; height: 17px; margin-left: 3px; vertical-align: -3px; background: var(--yellow); animation: upac-blink 1s steps(1) infinite; }
    @keyframes upac-blink { 50% { opacity: 0; } }

    .upac-fil-figures { position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); margin-top: 80px; border-top: 1px solid rgba(255,255,255,.12); }
    .upac-fil-figure { padding: 34px 20px 40px; border-right: 1px solid rgba(255,255,255,.12); }
    .upac-fil-figure:last-child { border-right: 0; }
    .upac-fil-figure strong { display: block; font-family: var(--rs-ff-title); font-size: clamp(38px, 4vw, 56px); line-height: 1; color: #fff; font-variant-numeric: tabular-nums; }
    .upac-fil-figure > span { display: block; margin-top: 10px; color: rgba(255,255,255,.7); font-size: 15px; }
    @media (max-width: 767px) { .upac-fil-figure { border-right: 0; border-bottom: 1px solid rgba(255,255,255,.12); padding: 24px 0; } .upac-fil-terminal { transform: none; } }

    /* ---------- Sous-navigation ---------- */
    .upac-fil-subnav { position: sticky; top: var(--upac-header-offset, 0px); transition: top .3s; z-index: 50; background: rgba(255,255,255,.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--rs-border-primary, #eee); box-shadow: 0 10px 30px -25px rgba(0,0,0,.5); }
    .upac-fil-subnav-inner { display: flex; align-items: center; gap: 4px; overflow-x: auto; scrollbar-width: none; }
    .upac-fil-subnav-inner::-webkit-scrollbar { display: none; }
    .upac-fil-subnav a { position: relative; flex: none; padding: 20px 16px; font-weight: 600; font-size: 15px; color: var(--ink); white-space: nowrap; }
    .upac-fil-subnav a::after { content: ""; position: absolute; left: 16px; right: 16px; bottom: 0; height: 3px; border-radius: 3px 3px 0 0; background: var(--blue); transform: scaleX(0); transition: transform .35s; }
    .upac-fil-subnav a.is-active { color: var(--blue); }
    .upac-fil-subnav a.is-active::after { transform: scaleX(1); }
    .upac-fil-subnav a.upac-fil-subnav-cta { margin-left: auto; padding: 10px 20px; border-radius: 30px; background: var(--yellow); color: var(--ink); }
    .upac-fil-subnav a.upac-fil-subnav-cta::after { display: none; }

    /* ---------- Atouts ---------- */
    .upac-fil-highlights { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
    @media (max-width: 575px) { .upac-fil-highlights { grid-template-columns: 1fr; } }
    .upac-fil-highlight { position: relative; padding: 28px; border-radius: 18px; background: #fff; overflow: hidden; transition: transform .45s cubic-bezier(.2,.8,.2,1), box-shadow .45s; }
    .upac-fil-highlight::before { content: ""; position: absolute; inset: 0; background: linear-gradient(135deg, var(--blue), var(--upac-blue-2)); opacity: 0; transition: opacity .45s; }
    .upac-fil-highlight > * { position: relative; }
    .upac-fil-highlight:hover { transform: translateY(-6px); box-shadow: 0 25px 45px -25px rgba(0,58,101,.6); }
    .upac-fil-highlight:hover::before { opacity: 1; }
    .upac-fil-highlight:hover h3, .upac-fil-highlight:hover p { color: #fff; }
    .upac-fil-highlight-icon { display: inline-flex; width: 54px; height: 54px; align-items: center; justify-content: center; border-radius: 14px; background: var(--rs-bg-primary, var(--upac-cream)); color: var(--blue); font-size: 26px; margin-bottom: 18px; transition: background .45s, color .45s, transform .45s; }
    .upac-fil-highlight:hover .upac-fil-highlight-icon { background: var(--yellow); color: var(--ink); transform: rotate(-8deg); }
    .upac-fil-highlight h3 { font-size: 19px; margin-bottom: 8px; transition: color .45s; }
    .upac-fil-highlight p { font-size: 15px; line-height: 1.6; margin: 0; transition: color .45s; }

    /* ---------- Parcours ---------- */
    .upac-fil-dark { color: #fff; background: linear-gradient(180deg, var(--upac-navy), var(--upac-blue)); overflow: hidden; }
    .upac-fil-dark::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size: 26px 26px; pointer-events: none; }
    .upac-fil-path { position: relative; display: flex; justify-content: space-between; gap: 10px; padding: 10px 0 0; }
    .upac-fil-path::before { content: ""; position: absolute; top: 38px; left: 4%; right: 4%; height: 3px; border-radius: 3px; background: linear-gradient(90deg, rgba(255,255,255,.15), var(--yellow)); transform-origin: left; transform: scaleX(0); transition: transform 1.6s cubic-bezier(.2,.8,.2,1); }
    .upac-fil-path.is-visible::before { transform: scaleX(1); }
    .upac-fil-path-step { position: relative; flex: 1; display: flex; flex-direction: column; align-items: center; gap: 12px; text-align: center; opacity: 0; transform: translateY(12px); transition: all .6s var(--d, 0ms); }
    .upac-fil-path.is-visible .upac-fil-path-step { opacity: 1; transform: none; }
    .upac-fil-path-dot { display: flex; width: 58px; height: 58px; align-items: center; justify-content: center; border-radius: 50%; background: #0b2c48; border: 2px solid rgba(255,255,255,.3); font-family: var(--rs-ff-title); font-weight: 700; font-size: 18px; color: #fff; }
    .upac-fil-path-step.is-diploma .upac-fil-path-dot { width: 66px; height: 66px; margin-top: -4px; background: var(--yellow); border-color: var(--yellow); color: var(--ink); box-shadow: 0 0 0 8px rgba(253,199,47,.15), 0 0 30px rgba(253,199,47,.45); }
    .upac-fil-path-label { font-size: 14px; color: rgba(255,255,255,.75); }
    .upac-fil-path-step.is-diploma .upac-fil-path-label { color: var(--yellow); font-weight: 700; }
    @media (max-width: 575px) { .upac-fil-path-dot { width: 44px; height: 44px; font-size: 14px; } .upac-fil-path-step.is-diploma .upac-fil-path-dot { width: 50px; height: 50px; } .upac-fil-path::before { top: 30px; } .upac-fil-path-label { font-size: 11px; } }
    .upac-fil-program { height: 100%; display: flex; flex-direction: column; padding: 36px; border-radius: 22px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); backdrop-filter: blur(8px); transition: transform .45s, border-color .45s, background .45s; }
    .upac-fil-program:hover { transform: translateY(-6px); border-color: rgba(253,199,47,.6); background: rgba(255,255,255,.09); }
    .upac-fil-program-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 16px; }
    .upac-fil-program-degree { padding: 6px 14px; border-radius: 30px; background: var(--yellow); color: var(--ink); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    .upac-fil-program-mention { font-size: 14px; color: rgba(255,255,255,.7); }
    .upac-fil-program h3 { color: #fff; font-size: 26px; margin-bottom: 12px; }
    .upac-fil-program p { color: rgba(255,255,255,.75); }
    .upac-fil-program-meta { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px 16px; margin: 10px 0 18px; font-size: 14.5px; color: rgba(255,255,255,.85); }
    .upac-fil-program-meta i { color: var(--yellow); margin-right: 4px; }
    .upac-fil-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .upac-fil-chips span { padding: 6px 14px; border-radius: 30px; border: 1px solid rgba(255,255,255,.25); font-size: 13.5px; }
    .upac-fil-program-diploma { font-size: 14px; }
    .upac-fil-program-diploma i { color: var(--yellow); }
    .upac-fil-program-actions { display: flex; gap: 20px; flex-wrap: wrap; margin-top: auto; padding-top: 18px; border-top: 1px dashed rgba(255,255,255,.18); }
    .upac-fil-link { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: var(--blue); }
    .upac-fil-link i { transition: transform .3s; }
    .upac-fil-link:hover i { transform: translateX(4px); }
    .upac-fil-dark .upac-fil-link { color: var(--yellow); }
    .upac-fil-dark .upac-fil-link.is-muted { color: rgba(255,255,255,.8); }

    /* ---------- Explorateur du programme ---------- */
    .upac-fil-explorer-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 26px; }
    .upac-fil-explorer-head .upac-fil-h2 { margin-bottom: 0; }
    .upac-fil-search { position: relative; flex: 0 1 420px; }
    .upac-fil-search > i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--blue); font-size: 18px; }
    .upac-fil-search input { width: 100%; height: 54px; padding: 0 44px 0 48px; border-radius: 30px; border: 1px solid var(--rs-border-primary, #ddd); background: #fff; }
    .upac-fil-search input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0,58,101,.1); }
    .upac-fil-search button { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: var(--rs-text-secondary, var(--upac-muted)); font-size: 18px; }
    .upac-fil-programs-switch { display: inline-flex; padding: 6px; margin-bottom: 20px; border-radius: 50px; background: #fff; box-shadow: 0 8px 24px -14px rgba(0,58,101,.4); }
    .upac-fil-programs-switch button { padding: 10px 24px; border: 0; border-radius: 50px; background: transparent; font-weight: 700; color: var(--ink); transition: background .3s, color .3s; }
    .upac-fil-programs-switch button.is-active { background: var(--blue); color: #fff; }
    .upac-fil-semesters { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 26px; scrollbar-width: thin; }
    .upac-fil-semesters button { flex: none; display: flex; flex-direction: column; align-items: flex-start; gap: 2px; min-width: 130px; padding: 12px 18px; border-radius: 14px; border: 1px solid var(--rs-border-primary, #e3e3e3); background: #fff; text-align: left; transition: all .3s; }
    .upac-fil-semesters button small { font-size: 12px; font-weight: 700; letter-spacing: 1px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-semesters button span { font-weight: 700; color: var(--ink); }
    .upac-fil-semesters button:hover { border-color: var(--blue); }
    .upac-fil-semesters button.is-active { background: var(--blue); border-color: var(--blue); box-shadow: 0 14px 26px -14px rgba(0,58,101,.8); }
    .upac-fil-semesters button.is-active small { color: var(--yellow); }
    .upac-fil-semesters button.is-active span { color: #fff; }

    .upac-fil-explorer { display: grid; grid-template-columns: 300px 1fr; gap: 26px; align-items: start; }
    .upac-fil-explorer.is-search { grid-template-columns: 1fr; }
    @media (max-width: 991px) { .upac-fil-explorer { grid-template-columns: 1fr; } }
    .upac-fil-search input::-webkit-search-cancel-button { -webkit-appearance: none; display: none; }
    .upac-fil-summary { position: sticky; top: calc(var(--upac-header-offset, 0px) + 80px); padding: 28px; border-radius: 20px; background: var(--ink); color: #fff; }
    @media (max-width: 991px) { .upac-fil-summary { position: static; } }
    .upac-fil-summary-credits { position: relative; width: 140px; height: 140px; margin: 0 auto 14px; }
    .upac-fil-summary-credits svg { width: 100%; height: 100%; transform: rotate(-90deg); }
    .upac-fil-summary-credits circle { fill: none; stroke-width: 10; }
    .upac-fil-summary-credits .track { stroke: rgba(255,255,255,.1); }
    .upac-fil-summary-credits .value { stroke: var(--yellow); stroke-linecap: round; stroke-dasharray: 326.7; transition: stroke-dashoffset 1s cubic-bezier(.2,.8,.2,1); }
    .upac-fil-summary-credits > div { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .upac-fil-summary-credits strong { font-family: var(--rs-ff-title); font-size: 42px; line-height: 1; }
    .upac-fil-summary-credits span { font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,.65); }
    .upac-fil-summary-title { text-align: center; font-weight: 700; color: var(--yellow); margin-bottom: 18px; }
    .upac-fil-summary-list { list-style: none; padding: 0; margin: 0 0 14px; }
    .upac-fil-summary-list li { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,.08); font-size: 14.5px; color: rgba(255,255,255,.8); }
    .upac-fil-summary-list li.is-total { border: 0; color: #fff; font-weight: 700; }
    .upac-fil-summary-list i, .upac-fil-legend i { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 8px; }
    .is-cm { background: var(--cm); } .is-td { background: var(--td); } .is-tp { background: var(--tp); }
    .upac-fil-summary .is-cm { background: #6fb3ff; }
    .upac-fil-summary-bar { display: flex; height: 10px; border-radius: 10px; overflow: hidden; background: rgba(255,255,255,.1); }
    .upac-fil-summary-bar span { height: 100%; transition: width .8s cubic-bezier(.2,.8,.2,1); }
    .upac-fil-summary-count { margin: 16px 0 0; text-align: center; color: rgba(255,255,255,.7); font-size: 14px; }
    .upac-fil-summary-count strong { color: #fff; }

    .upac-fil-group { margin-bottom: 22px; }
    .upac-fil-group-title { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 0 4px 10px; margin-bottom: 10px; font-size: 15px; text-transform: uppercase; letter-spacing: 1.2px; border-bottom: 2px solid var(--rs-border-primary, #e3e3e3); }
    .upac-fil-group-title small { font-size: 13px; text-transform: none; letter-spacing: 0; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-group-title.is-majeure { border-color: var(--cm); }
    .upac-fil-group-title.is-mineure { border-color: var(--td); }
    .upac-fil-group-title.is-decouverte { border-color: var(--tp); }
    .upac-fil-group-title.is-stage { border-color: var(--upac-green); }
    .upac-fil-course { display: grid; grid-template-columns: 96px 1fr auto; align-items: center; gap: 18px; padding: 16px 20px; margin-bottom: 10px; border-radius: 14px; background: #fff; border: 1px solid transparent; animation: upac-course-in .5s cubic-bezier(.2,.8,.2,1) both var(--d, 0ms); transition: border-color .25s, box-shadow .25s, transform .25s; }
    .upac-fil-course:hover { border-color: rgba(0,58,101,.25); box-shadow: 0 14px 28px -22px rgba(0,58,101,.6); transform: translateX(4px); }
    @keyframes upac-course-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .upac-fil-course-code { justify-self: start; padding: 5px 10px; border-radius: 8px; background: var(--rs-bg-primary, var(--upac-cream)); font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px; font-weight: 700; color: var(--blue); }
    .upac-fil-course-group { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-course h5 { margin: 2px 0 8px; font-size: 16.5px; line-height: 1.4; }
    .upac-fil-course-note { display: block; margin: -4px 0 8px; font-style: italic; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-course-bar { display: flex; gap: 2px; height: 6px; max-width: 360px; margin-bottom: 6px; }
    .upac-fil-course-bar span { height: 100%; border-radius: 4px; transition: width .6s; }
    .upac-fil-course-hours { font-size: 12.5px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-course-sem { margin-right: 8px; padding: 2px 8px; border-radius: 6px; background: var(--yellow); color: var(--ink); }
    .upac-fil-course-credits { display: flex; flex-direction: column; align-items: center; min-width: 64px; padding: 8px 10px; border-radius: 12px; background: var(--blue); color: #fff; line-height: 1.1; }
    .upac-fil-course-credits strong { font-family: var(--rs-ff-title); font-size: 22px; }
    .upac-fil-course-credits small { font-size: 11px; opacity: .8; }
    .upac-fil-course-credits.is-zero { background: var(--rs-bg-primary, var(--upac-cream)); color: var(--rs-text-secondary, var(--upac-muted)); }
    @media (max-width: 575px) { .upac-fil-course { grid-template-columns: 1fr auto; gap: 10px; } .upac-fil-course-code { grid-column: 1 / -1; } }
    .upac-fil-results { margin-bottom: 16px; }
    .upac-fil-noresult { padding: 50px 20px; text-align: center; border-radius: 16px; background: #fff; }
    .upac-fil-noresult i { font-size: 40px; color: var(--blue); }
    .upac-fil-legend { display: flex; flex-wrap: wrap; gap: 8px 22px; margin-top: 6px; font-size: 13px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-official { margin-top: 30px; }
    .upac-fil-official-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 20px 24px; border-radius: 16px; background: #fff; border: 1px dashed rgba(0,58,101,.35); }
    .upac-fil-official-bar > span:first-child { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .upac-fil-official-bar i.ri-file-pdf-2-line { font-size: 26px; color: #c0392b; }
    .upac-fil-official-bar small { color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-official-btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 30px; border: 0; background: var(--blue); color: #fff; font-weight: 600; font-size: 14.5px; transition: transform .25s; }
    .upac-fil-official-btn:hover { transform: translateY(-2px); color: #fff; }
    .upac-fil-official-btn.is-light { background: var(--rs-bg-primary, var(--upac-cream)); color: var(--blue); }
    .upac-fil-official-btn.is-light:hover { color: var(--blue); }

    /* ---------- Compétences & débouchés ---------- */
    .upac-fil-skills { height: 100%; padding: 34px; border-radius: 22px; background: var(--rs-bg-primary, var(--upac-cream)); }
    .upac-fil-skills h3 { display: flex; align-items: center; gap: 10px; font-size: 22px; margin-bottom: 6px; }
    .upac-fil-skills h3 i { color: var(--blue); }
    .upac-fil-skills ul { list-style: none; padding: 0; margin: 14px 0 0; }
    .upac-fil-skills li { display: flex; gap: 12px; padding: 10px 0; font-size: 15.5px; color: var(--ink); animation: upac-course-in .5s both var(--d, 0ms); }
    .upac-fil-skills li i { flex: none; font-size: 20px; color: var(--upac-green); }
    .upac-fil-careers { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    @media (max-width: 575px) { .upac-fil-careers { grid-template-columns: 1fr; } }
    .upac-fil-career { display: flex; align-items: center; gap: 14px; padding: 18px; border-radius: 16px; border: 1px solid var(--rs-border-primary, #e8e8e8); background: #fff; font-weight: 600; color: var(--ink); animation: upac-course-in .5s both var(--d, 0ms); transition: transform .3s, border-color .3s, box-shadow .3s; }
    .upac-fil-career:hover { transform: translateY(-4px); border-color: var(--blue); box-shadow: 0 16px 30px -22px rgba(0,58,101,.7); }
    .upac-fil-career i { flex: none; width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, var(--blue), var(--upac-blue-2)); color: var(--yellow); font-size: 22px; }
    .upac-fil-keycourses { margin-top: 50px; }
    .upac-fil-marquee { overflow: hidden; mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); }
    .upac-fil-marquee-track { display: flex; gap: 14px; width: max-content; animation: upac-marquee 40s linear infinite; }
    .upac-fil-marquee:hover .upac-fil-marquee-track { animation-play-state: paused; }
    .upac-fil-marquee-track span { flex: none; padding: 14px 24px; border-radius: 40px; background: var(--ink); color: #fff; font-weight: 600; }
    .upac-fil-marquee-track span:nth-child(3n+2) { background: var(--blue); }
    .upac-fil-marquee-track span:nth-child(3n) { background: var(--yellow); color: var(--ink); }
    @keyframes upac-marquee { to { transform: translateX(calc(-50% - 7px)); } }

    /* ---------- Admission ---------- */
    .upac-fil-steps { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; counter-reset: step; }
    .upac-fil-steps li { position: relative; padding: 30px 26px; border-radius: 20px; background: #fff; }
    .upac-fil-steps li:not(:last-child)::after { content: "\ea6c"; font-family: remixicon; position: absolute; right: -16px; top: 42px; z-index: 2; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--yellow); color: var(--ink); font-size: 16px; }
    @media (max-width: 991px) { .upac-fil-steps li::after { display: none; } }
    .upac-fil-step-num { display: block; font-family: var(--rs-ff-title); font-size: 46px; font-weight: 700; line-height: 1; color: transparent; -webkit-text-stroke: 1.5px var(--blue); margin-bottom: 16px; }
    .upac-fil-steps h3 { font-size: 19px; margin-bottom: 8px; }
    .upac-fil-steps p { font-size: 15px; margin: 0; }
    .upac-fil-requirement { height: 100%; display: flex; flex-direction: column; padding: 32px; border-radius: 20px; background: #fff; border-top: 4px solid var(--blue); }
    .upac-fil-requirement h3 { display: flex; align-items: center; gap: 10px; font-size: 21px; }
    .upac-fil-requirement h3 span { padding: 4px 12px; border-radius: 20px; background: var(--yellow); color: var(--ink); font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
    .upac-fil-requirement .upac-fil-link { margin-top: auto; }
    .upac-fil-cta { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 30px; flex-wrap: wrap; margin-top: 60px; padding: 50px; border-radius: 26px; color: #fff; background: linear-gradient(120deg, var(--upac-navy), var(--upac-blue) 60%, var(--upac-blue-2)); }
    .upac-fil-cta::after { content: "</>"; position: absolute; right: 30px; bottom: -40px; font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 180px; font-weight: 700; color: rgba(255,255,255,.05); pointer-events: none; }
    .upac-fil-cta h3 { color: #fff; font-size: clamp(24px, 2.6vw, 34px); margin-bottom: 8px; }
    .upac-fil-cta p { color: rgba(255,255,255,.8); margin: 0; }
    .upac-fil-cta > * { position: relative; z-index: 1; }
    @media (max-width: 575px) { .upac-fil-cta { padding: 34px 24px; } }

    /* ---------- Partenaires & contact ---------- */
    .upac-fil-partners { display: flex; flex-direction: column; gap: 14px; }
    .upac-fil-partner { display: flex; align-items: center; gap: 18px; padding: 20px 22px; border-radius: 18px; border: 1px solid var(--rs-border-primary, #e8e8e8); background: #fff; color: var(--ink); transition: transform .3s, border-color .3s, box-shadow .3s; }
    a.upac-fil-partner:hover { transform: translateY(-3px); border-color: var(--blue); box-shadow: 0 16px 30px -22px rgba(0,58,101,.7); color: var(--ink); }
    .upac-fil-partner img { width: 64px; height: 64px; object-fit: contain; }
    .upac-fil-partner-initials { flex: none; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: var(--rs-bg-primary, var(--upac-cream)); font-family: var(--rs-ff-title); font-weight: 700; font-size: 20px; color: var(--blue); }
    .upac-fil-partner strong { display: block; font-size: 17px; }
    .upac-fil-partner small { color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-partner > i { margin-left: auto; font-size: 22px; color: var(--blue); }
    .upac-fil-contact { padding: 30px; border-radius: 22px; background: var(--rs-bg-primary, var(--upac-cream)); }
    .upac-fil-contact > div { display: flex; gap: 16px; padding: 14px 0; border-bottom: 1px solid rgba(0,0,0,.06); }
    .upac-fil-contact > div > i { flex: none; width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: var(--blue); color: var(--yellow); font-size: 20px; }
    .upac-fil-contact small { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-fil-contact a { color: var(--ink); font-weight: 600; }
    .upac-fil-contact a:hover { color: var(--blue); }
    .upac-fil-contact a.upac-fil-contact-btn { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 18px; padding: 15px 20px; border-radius: 8px; background: var(--blue); color: #fff; transition: background .3s, color .3s; }
    .upac-fil-contact a.upac-fil-contact-btn:hover { background: var(--yellow); color: var(--ink); }

    @media (prefers-reduced-motion: reduce) {
        .upac-reveal, .upac-fil-path-step { opacity: 1; transform: none; transition: none; }
        .upac-fil-marquee-track { animation: none; flex-wrap: wrap; width: auto; }
        .upac-fil-course, .upac-fil-skills li, .upac-fil-career { animation: none; }
    }
    /* Photos */
    .upac-fil-hero-photo { position: absolute; inset: 0; background-size: cover; background-position: center; opacity: .2; mix-blend-mode: luminosity; filter: saturate(.6); mask-image: linear-gradient(90deg, rgba(0,0,0,.35) 0%, #000 60%); -webkit-mask-image: linear-gradient(90deg, rgba(0,0,0,.35) 0%, #000 60%); pointer-events: none; }
    .upac-fil-collage { position: relative; display: grid; gap: 14px; margin-top: 34px; }
    .upac-fil-collage.is-duo { grid-template-columns: 1.25fr 1fr; align-items: end; }
    .upac-fil-collage figure { position: relative; margin: 0; overflow: hidden; border-radius: 22px; box-shadow: 0 30px 50px -34px rgba(0,31,56,.6); }
    .upac-fil-collage figure img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
    .upac-fil-collage.is-duo figure:first-child img { aspect-ratio: 3 / 4; }
    .upac-fil-collage.is-duo figure:last-child { margin-bottom: 40px; }
    .upac-fil-collage figure:hover img { transform: scale(1.06); }
    .upac-fil-collage figcaption { position: absolute; left: 10px; right: 10px; bottom: 10px; padding: 7px 12px; border-radius: 12px; background: rgba(0,31,56,.72); backdrop-filter: blur(6px); color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.35; }
    .upac-fil-collage-badge { position: absolute; right: -8px; top: -16px; display: flex; width: 64px; height: 64px; align-items: center; justify-content: center; border-radius: 50%; background: var(--yellow); color: var(--ink); font-size: 28px; box-shadow: 0 14px 28px -14px rgba(0,0,0,.5); }

    .upac-fil-practice { padding: 0; background: var(--upac-navy); }
    .upac-fil-practice-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; }
    .upac-fil-practice-grid.count-1 { grid-template-columns: 1fr; }
    .upac-fil-practice-grid.count-1 figure { height: 420px; }
    .upac-fil-practice-grid.count-1 figcaption { left: max(26px, calc((100% - 1290px) / 2 + 12px)); font-size: 24px; }
    .upac-fil-practice-grid.count-2 { grid-template-columns: 1.3fr 1fr; }
    .upac-fil-practice figure { position: relative; margin: 0; height: 360px; overflow: hidden; }
    .upac-fil-practice img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s cubic-bezier(.2,.8,.2,1), filter .6s; filter: saturate(.85); }
    .upac-fil-practice figure::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 45%, rgba(0,20,40,.85)); transition: opacity .5s; }
    .upac-fil-practice figure:hover img { transform: scale(1.07); filter: saturate(1.05); }
    .upac-fil-practice figcaption { position: absolute; left: 26px; right: 26px; bottom: 22px; z-index: 1; color: #fff; font-family: var(--rs-ff-title); font-size: 19px; font-weight: 600; line-height: 1.3; transform: translateY(6px); transition: transform .5s; }
    .upac-fil-practice figure:hover figcaption { transform: none; }
    .upac-fil-practice figcaption span { display: block; margin-bottom: 6px; font-family: inherit; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--yellow); }

    .upac-fil-career-photo { position: relative; flex: 0 1 380px; margin: 0; overflow: hidden; border-radius: 20px; }
    .upac-fil-career-photo img { display: block; width: 100%; height: 170px; object-fit: cover; }
    .upac-fil-career-photo figcaption { position: absolute; left: 10px; bottom: 10px; right: 10px; display: flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 12px; background: rgba(255,255,255,.92); color: var(--ink); font-size: 13px; font-weight: 600; }
    .upac-fil-career-photo figcaption i { color: var(--blue); }

    .upac-fil-gallery { background: #fff; }
    .upac-fil-mosaic { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 210px; gap: 14px; }
    .upac-fil-mosaic-item { position: relative; padding: 0; border: 0; overflow: hidden; border-radius: 20px; background: #e9eef3; cursor: zoom-in; }
    .upac-fil-mosaic-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
    .upac-fil-mosaic-item:hover img { transform: scale(1.07); }
    .upac-fil-mosaic-item::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(0,20,40,.75)); opacity: .85; transition: opacity .4s; }
    .upac-fil-mosaic-item > span { position: absolute; left: 16px; right: 50px; bottom: 14px; z-index: 1; color: #fff; font-size: 14px; font-weight: 600; text-align: left; line-height: 1.35; }
    .upac-fil-mosaic-item > i { position: absolute; right: 14px; bottom: 12px; z-index: 1; display: flex; width: 34px; height: 34px; align-items: center; justify-content: center; border-radius: 50%; background: var(--yellow); color: var(--ink); font-size: 17px; transform: scale(.6); opacity: 0; transition: transform .35s, opacity .35s; }
    .upac-fil-mosaic-item:hover > i, .upac-fil-mosaic-item:focus-visible > i { transform: none; opacity: 1; }
    .upac-fil-mosaic.count-1 { grid-template-columns: 1fr; grid-auto-rows: 440px; }
    .upac-fil-mosaic.count-2 { grid-template-columns: 1fr 1fr; grid-auto-rows: 360px; }
    .upac-fil-mosaic.count-3 { grid-template-columns: 2fr 1fr; }
    .upac-fil-mosaic.count-3 .upac-fil-mosaic-item:first-child { grid-row: span 2; }
    .upac-fil-mosaic.count-4 .upac-fil-mosaic-item:first-child,
    .upac-fil-mosaic.count-5 .upac-fil-mosaic-item:first-child,
    .upac-fil-mosaic.count-6 .upac-fil-mosaic-item:first-child { grid-column: span 2; grid-row: span 2; }
    .upac-fil-mosaic.count-4 .upac-fil-mosaic-item:nth-child(4) { grid-column: span 2; }
    .upac-fil-mosaic.count-6 .upac-fil-mosaic-item:nth-child(6) { grid-column: span 2; }

    .upac-fil-lightbox { position: fixed; inset: 0; z-index: 99999; opacity: 0; visibility: hidden; transition: opacity .3s ease, visibility 0s linear .3s; display: flex; align-items: center; justify-content: center; gap: 16px; padding: 30px 20px; background: rgba(0,12,24,.94); backdrop-filter: blur(6px); }
    .upac-fil-lightbox.is-open { opacity: 1; visibility: visible; transition: opacity .3s ease; }
    .upac-fil-lightbox figure { margin: 0; max-width: min(1100px, 100%); }
    .upac-fil-lightbox img { display: block; max-width: 100%; max-height: 78vh; margin: 0 auto; border-radius: 14px; object-fit: contain; }
    .upac-fil-lightbox figcaption { display: flex; justify-content: space-between; gap: 14px; margin-top: 14px; color: #fff; font-size: 15px; }
    .upac-fil-lightbox figcaption small { color: rgba(255,255,255,.6); white-space: nowrap; }
    .upac-fil-lb-close, .upac-fil-lb-nav { display: flex; flex: none; width: 50px; height: 50px; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: rgba(255,255,255,.12); color: #fff; font-size: 26px; transition: background .25s, color .25s; }
    .upac-fil-lb-close:hover, .upac-fil-lb-nav:hover { background: var(--yellow); color: var(--ink); }
    .upac-fil-lb-close { position: absolute; top: 18px; right: 18px; }

    @media (max-width: 991px) {
        .upac-fil-practice-grid { grid-template-columns: 1fr 1fr; }
        .upac-fil-practice-grid.count-3 figure:first-child { grid-column: 1 / -1; }
        .upac-fil-practice-grid.count-2 { grid-template-columns: 1fr 1fr; }
        .upac-fil-practice figure { height: 280px; }
        .upac-fil-mosaic, .upac-fil-mosaic.count-3, .upac-fil-mosaic.count-1 { grid-template-columns: 1fr 1fr; grid-auto-rows: 200px; }
        .upac-fil-mosaic .upac-fil-mosaic-item { grid-column: auto !important; grid-row: auto !important; }
        .upac-fil-mosaic .upac-fil-mosaic-item:first-child { grid-column: 1 / -1 !important; grid-row: span 1 !important; }
        .upac-fil-career-photo { flex-basis: 100%; }
    }
    @media (max-width: 575px) {
        .upac-fil-practice-grid, .upac-fil-practice-grid.count-2 { grid-template-columns: 1fr; }
        .upac-fil-practice figure, .upac-fil-practice-grid.count-1 figure { height: 230px; }
        .upac-fil-mosaic, .upac-fil-mosaic.count-1, .upac-fil-mosaic.count-2, .upac-fil-mosaic.count-3 { grid-template-columns: 1fr 1fr; grid-auto-rows: 150px; }
        .upac-fil-collage-badge { width: 52px; height: 52px; font-size: 22px; right: 0; }
        .upac-fil-lightbox { padding: 70px 10px 20px; gap: 4px; }
        .upac-fil-lb-nav { position: absolute; bottom: 20px; }
        .upac-fil-lb-nav.is-prev { left: 20px; }
        .upac-fil-lb-nav.is-next { right: 20px; }
    }
</style>

<script>
    // Explorateur du programme des cours (Alpine.js, fourni par Livewire)
    window.filiereExplorer = (programs) => ({
        programs,
        programId: programs[0]?.id,
        semester: programs[0]?.semesters[0]?.number,
        query: '',
        typeLabels: { majeure: 'UE majeures', mineure: 'UE mineures', decouverte: 'UE de découverte', stage: 'Stages & projets', autre: '' },
        get program() { return this.programs.find((p) => p.id === this.programId) || { semesters: [] }; },
        get current() { return this.program.semesters.find((s) => s.number === this.semester); },
        get allCourses() { return this.program.semesters.flatMap((s) => s.courses.map((c) => ({ ...c, semester: s.number }))); },
        get results() {
            const q = this.normalize(this.query);
            if (!q) return [];
            return this.allCourses.filter((c) => this.normalize([c.code, c.title, c.group, c.note].join(' ')).includes(q));
        },
        get maxHours() { return Math.max(1, ...this.allCourses.map((c) => c.hours)); },
        get groups() {
            const courses = this.query ? this.results : (this.current?.courses || []);
            const order = ['majeure', 'mineure', 'decouverte', 'stage', 'autre'];
            const groups = order.map((key) => {
                const items = courses.filter((c) => (c.type || 'autre') === key);
                return { key, label: this.typeLabels[key], courses: items, credits: items.reduce((t, c) => t + c.credits, 0) };
            }).filter((g) => g.courses.length);
            // Un seul groupe sans type (ex. Master) : pas de titre
            if (groups.length === 1 && groups[0].key === 'autre') groups[0].label = '';
            return groups;
        },
        selectProgram(id) {
            this.programId = id;
            this.semester = this.program.semesters[0]?.number;
        },
        pct(value, total) { return total ? Math.round((value / total) * 1000) / 10 : 0; },
        normalize(text) { return (text || '').toString().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim(); },
    });

    (() => {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Apparition au défilement + compteurs
        const animateCount = (el) => {
            const target = parseFloat(el.dataset.count);
            if (reduced || !target) { el.textContent = el.dataset.count; return; }
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / 1400);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step); else el.textContent = el.dataset.count;
            };
            requestAnimationFrame(step);
        };
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                entry.target.querySelectorAll('[data-count]').forEach(animateCount);
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.15 });
        document.querySelectorAll('.upac-fil .upac-reveal, .upac-fil-path').forEach((el) => revealObserver.observe(el));

        // La sous-navigation se place sous l'en-tête fixe du site
        const header = document.getElementById('rs-sticky-header');
        const root = document.querySelector('.upac-fil');
        const syncOffset = () => {
            const fixed = header && getComputedStyle(header).position === 'fixed';
            const offset = fixed ? Math.max(0, Math.round(header.getBoundingClientRect().bottom)) : 0;
            root.style.setProperty('--upac-header-offset', offset + 'px');
        };
        let ticking = false;
        window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(() => { syncOffset(); ticking = false; }); } }, { passive: true });
        window.addEventListener('resize', syncOffset);
        syncOffset();

        // Sous-navigation : section active
        const links = document.querySelectorAll('.upac-fil-subnav [data-spy]');
        const spy = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((a) => a.classList.toggle('is-active', a.dataset.spy === entry.target.id));
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        links.forEach((a) => { const s = document.getElementById(a.dataset.spy); s && spy.observe(s); });

        // Terminal : saisie animée
        const term = document.querySelector('[data-terminal]');
        if (term) {
            const lines = JSON.parse(term.dataset.terminal);
            const classFor = (l) => l.startsWith('$') ? 'is-cmd' : (l.startsWith('✔') ? 'is-ok' : '');
            const cursor = document.createElement('span');
            cursor.className = 'upac-fil-terminal-cursor';
            if (reduced) {
                term.querySelectorAll('.upac-fil-terminal-line').forEach((el, i) => el.classList.add(classFor(lines[i]) || 'x'));
                term.lastElementChild.appendChild(cursor);
            } else {
                term.replaceChildren();
                let i = 0;
                const typeLine = () => {
                    if (i >= lines.length) return;
                    const line = lines[i];
                    const el = document.createElement('div');
                    el.className = 'upac-fil-terminal-line ' + classFor(line);
                    term.appendChild(el);
                    el.appendChild(cursor);
                    const isCmd = line.startsWith('$');
                    let c = 0;
                    const typeChar = () => {
                        c++;
                        el.textContent = line.slice(0, c);
                        el.appendChild(cursor);
                        if (c < line.length) setTimeout(typeChar, isCmd ? 45 : 12);
                        else { i++; setTimeout(typeLine, isCmd ? 380 : 160); }
                    };
                    isCmd ? typeChar() : (el.textContent = line, el.appendChild(cursor), i++, setTimeout(typeLine, 220));
                };
                setTimeout(typeLine, 600);
            }
        }

        // Réseau de neurones animé en fond du hero
        const canvas = document.querySelector('[data-neural]');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            const hero = canvas.parentElement;
            let w, h, nodes = [], running = true;
            const mouse = { x: -9999, y: -9999 };
            const resize = () => {
                const ratio = window.devicePixelRatio || 1;
                w = hero.clientWidth; h = hero.clientHeight;
                canvas.width = w * ratio; canvas.height = h * ratio;
                ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
                const count = Math.min(90, Math.round(w * h / 16000));
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * w, y: Math.random() * h,
                    vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35,
                    r: Math.random() * 1.8 + .8, gold: Math.random() < .12,
                }));
            };
            const draw = () => {
                ctx.clearRect(0, 0, w, h);
                const max = 140;
                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    if (!reduced) {
                        a.x += a.vx; a.y += a.vy;
                        if (a.x < 0 || a.x > w) a.vx *= -1;
                        if (a.y < 0 || a.y > h) a.vy *= -1;
                    }
                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const d = Math.hypot(a.x - b.x, a.y - b.y);
                        if (d < max) {
                            ctx.strokeStyle = `rgba(120, 190, 255, ${(1 - d / max) * .22})`;
                            ctx.lineWidth = 1;
                            ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
                        }
                    }
                    const dm = Math.hypot(a.x - mouse.x, a.y - mouse.y);
                    if (dm < 180) {
                        ctx.strokeStyle = `rgba(253, 199, 47, ${(1 - dm / 180) * .55})`;
                        ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke();
                    }
                    ctx.fillStyle = a.gold ? 'rgba(253, 199, 47, .9)' : 'rgba(190, 225, 255, .75)';
                    ctx.beginPath(); ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2); ctx.fill();
                }
            };
            const loop = () => { if (running) draw(); if (!reduced) requestAnimationFrame(loop); };
            resize();
            reduced ? draw() : requestAnimationFrame(loop);
            window.addEventListener('resize', () => { resize(); if (reduced) draw(); });
            hero.addEventListener('mousemove', (e) => { const r = hero.getBoundingClientRect(); mouse.x = e.clientX - r.left; mouse.y = e.clientY - r.top; });
            hero.addEventListener('mouseleave', () => { mouse.x = mouse.y = -9999; });
            new IntersectionObserver(([entry]) => { running = entry.isIntersecting; }).observe(hero);
        }
    })();
</script>
</div>
