<div>
    @include('partials.upac-media')

    <x-upac-hero
        kicker="Recherche & savoirs"
        title="Publications <em>&amp; revues</em>"
        subtitle="Articles scientifiques, ouvrages, actes de colloques et travaux des enseignants-chercheurs et étudiants de l'UPAC, en libre consultation."
        :image="asset('storage/pages/seed/bibliotheque.jpg')"
        :crumbs="['Médias', 'Publications & revues']">
        @if($total)
            <div class="upac-hero-stats">
                <span><i class="ri-book-open-line"></i><strong>{{ $total }}</strong> publication{{ $total > 1 ? 's' : '' }}</span>
                @if($departments->count())<span><i class="ri-graduation-cap-line"></i><strong>{{ $departments->count() }}</strong> filière{{ $departments->count() > 1 ? 's' : '' }}</span>@endif
            </div>
        @endif
    </x-upac-hero>

    <main class="upac-list upac-md">
        <div class="container">
            @if($total)
                <div class="upac-list-toolbar">
                    <label class="upac-list-search">
                        <i class="ri-search-line" aria-hidden="true"></i>
                        <input type="search" wire:model.live.debounce.400ms="search" placeholder="Titre, auteur, revue, mot-clé…" aria-label="Rechercher une publication">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" aria-label="Effacer la recherche"><i class="ri-close-line"></i></button>
                        @endif
                    </label>
                    <div class="upac-pub-selects">
                        @if($departments->count())
                            <label class="upac-pub-select">
                                <i class="ri-graduation-cap-line" aria-hidden="true"></i>
                                <select wire:model.live="department" aria-label="Filière">
                                    <option value="">Toutes les filières</option>
                                    @foreach($departments as $d)<option value="{{ $d->slug }}">{{ $d->name }}</option>@endforeach
                                </select>
                            </label>
                        @endif
                        @if($years->count() > 1)
                            <label class="upac-pub-select">
                                <i class="ri-calendar-line" aria-hidden="true"></i>
                                <select wire:model.live="year" aria-label="Année">
                                    <option value="">Toutes les années</option>
                                    @foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                                </select>
                            </label>
                        @endif
                    </div>
                </div>
                @if($types->count() > 1)
                    <div class="upac-list-chips upac-pub-chips" role="tablist" aria-label="Types de publication">
                        <button type="button" wire:click="setType('')" class="{{ $type === '' ? 'is-active' : '' }}">Tout</button>
                        @foreach($types as $key => $label)
                            <button type="button" wire:click="setType('{{ $key }}')" class="{{ $type === $key ? 'is-active' : '' }}"><i class="{{ \App\Models\Publication::TYPE_ICONS[$key] ?? 'ri-article-line' }}"></i> {{ $label }}</button>
                        @endforeach
                    </div>
                @endif
            @endif

            @if($filtering)
                <div class="upac-list-result">
                    <span><strong>{{ $publications->total() }}</strong> résultat{{ $publications->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">Réinitialiser</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setType,department,year,resetFilters,gotoPage,nextPage,previousPage">
                @if($publications->isNotEmpty())
                    <div class="upac-pub-list">
                        @foreach($publications as $pub)
                            <article class="upac-pub upac-list-enter" style="animation-delay: {{ min($loop->index, 6) * 50 }}ms" wire:key="pub-{{ $pub->id }}">
                                <a href="{{ route('media.publication', $pub->slug) }}" class="upac-pub-cover" tabindex="-1" aria-hidden="true">
                                    @if($pub->coverUrl())
                                        <img src="{{ $pub->coverUrl() }}" alt="" loading="lazy">
                                    @else
                                        <span class="upac-pub-cover-ph"><i class="{{ $pub->typeIcon() }}"></i><small>{{ $pub->published_at->format('Y') }}</small></span>
                                    @endif
                                </a>
                                <div class="upac-pub-body">
                                    <div class="upac-md-meta">
                                        <span class="upac-pub-type"><i class="{{ $pub->typeIcon() }}"></i> {{ $pub->typeLabel() }}</span>
                                        <span><i class="ri-calendar-line"></i> {{ $pub->published_at->translatedFormat('F Y') }}</span>
                                        @if($pub->department)<span><i class="ri-graduation-cap-line"></i> {{ $pub->department->name }}</span>@endif
                                        @if($pub->is_featured)<span class="upac-pub-feat"><i class="ri-star-fill"></i> À la une</span>@endif
                                    </div>
                                    <h3><a href="{{ route('media.publication', $pub->slug) }}">{{ $pub->title }}</a></h3>
                                    @if($pub->author)<p class="upac-pub-authors"><i class="ri-user-3-line"></i> {{ $pub->author }}</p>@endif
                                    @if($pub->journal)<p class="upac-pub-journal"><em>{{ $pub->journal }}</em>@if($pub->volume), vol. {{ $pub->volume }}@endif @if($pub->issue)n° {{ $pub->issue }}@endif @if($pub->pages), p. {{ $pub->pages }}@endif</p>@endif
                                    @if($pub->description)<p class="upac-pub-excerpt">{{ $pub->excerpt(200) }}</p>@endif
                                    <div class="upac-pub-actions">
                                        <a href="{{ route('media.publication', $pub->slug) }}" class="upac-pub-link">Consulter <i class="ri-arrow-right-line"></i></a>
                                        @if($pub->hasFile())<a href="{{ route('media.publication.download', $pub->slug) }}" class="upac-pub-link is-ghost" rel="nofollow"><i class="ri-download-2-line"></i> PDF</a>@endif
                                        @if($pub->doiUrl())<a href="{{ $pub->doiUrl() }}" class="upac-pub-link is-ghost" target="_blank" rel="noopener">DOI</a>@endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    {{ $publications->links() }}
                @else
                    <div class="upac-list-empty">
                        <i class="ri-book-open-line" aria-hidden="true"></i>
                        @if($filtering)
                            <h3>Aucune publication ne correspond</h3>
                            <p>Modifiez vos critères de recherche ou affichez toutes les publications.</p>
                            <button type="button" class="upac-list-btn" wire:click="resetFilters">Tout afficher</button>
                        @else
                            <h3>Les publications arrivent bientôt</h3>
                            <p>Les travaux de recherche et revues de l'université seront mis en ligne ici très prochainement.</p>
                            <a href="{{ route('contact') }}" class="upac-list-btn"><i class="ri-mail-line"></i> Proposer une publication</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    <style>
        .upac-pub-selects { display: flex; flex-wrap: wrap; gap: 10px; }
        .upac-pub-select { position: relative; display: flex; align-items: center; margin: 0; }
        .upac-pub-select i { position: absolute; left: 16px; color: var(--upac-blue); pointer-events: none; }
        .upac-pub-select select { height: 52px; padding: 0 40px 0 42px; border: 1px solid var(--upac-line); border-radius: 40px; background: #fff; color: var(--upac-ink); font-weight: 600; cursor: pointer; }
        .upac-pub-chips { margin: -10px 0 30px; }
        .upac-pub-chips i { margin-right: 4px; }
        .upac-pub-list { display: grid; gap: 22px; }
        .upac-pub { display: grid; grid-template-columns: 150px 1fr; gap: 28px; padding: 22px; border-radius: var(--upac-radius); background: #fff; box-shadow: 0 24px 50px -40px rgba(0, 31, 56, .55); border-left: 4px solid transparent; transition: border-color .3s, transform .35s var(--upac-ease); }
        .upac-pub:hover { border-left-color: var(--upac-yellow); transform: translateX(4px); }
        .upac-pub-cover { display: block; aspect-ratio: 3 / 4; overflow: hidden; border-radius: 12px; box-shadow: 0 16px 30px -18px rgba(0, 31, 56, .6); }
        .upac-pub-cover img { width: 100%; height: 100%; object-fit: cover; }
        .upac-pub-cover-ph { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; height: 100%; background: linear-gradient(160deg, var(--upac-blue), var(--upac-navy)); color: var(--upac-yellow); font-size: 42px; }
        .upac-pub-cover-ph small { color: rgba(255,255,255,.75); font-size: 14px; font-weight: 700; letter-spacing: 2px; }
        .upac-pub-body h3 { margin: 4px 0 10px; font-size: 21px; line-height: 1.35; }
        .upac-pub-body h3 a { color: var(--upac-ink); }
        .upac-pub-body h3 a:hover { color: var(--upac-blue); }
        .upac-pub-type { padding: 4px 10px; border-radius: 20px; background: var(--upac-mist); color: var(--upac-blue); font-weight: 700; }
        .upac-pub-feat { color: #a87b00; font-weight: 700; }
        .upac-pub-feat i { color: var(--upac-yellow) !important; }
        .upac-pub-authors { margin: 0 0 4px; font-weight: 600; color: var(--upac-ink); }
        .upac-pub-authors i { color: var(--upac-blue); }
        .upac-pub-journal { margin: 0 0 10px; color: var(--upac-muted); font-size: 14.5px; }
        .upac-pub-excerpt { margin: 0 0 14px; color: var(--upac-muted); line-height: 1.65; }
        .upac-pub-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .upac-pub-link { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 30px; background: var(--upac-blue); color: #fff; font-size: 14px; font-weight: 700; }
        .upac-pub-link:hover { background: var(--upac-yellow); color: var(--upac-navy); }
        .upac-pub-link.is-ghost { background: var(--upac-mist); color: var(--upac-blue); }
        @media (max-width: 767px) {
            .upac-pub { grid-template-columns: 84px 1fr; gap: 16px; padding: 16px; }
            .upac-pub-body h3 { font-size: 18px; }
            .upac-pub-excerpt { display: none; }
            .upac-pub-select, .upac-pub-select select { width: 100%; }
            .upac-pub-selects { width: 100%; }
        }
    </style>
</div>
