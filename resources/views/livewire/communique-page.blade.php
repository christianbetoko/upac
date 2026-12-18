@php
    $catIcons = [
        'academique' => 'ri-graduation-cap-line',
        'administratif' => 'ri-building-2-line',
        'admissions' => 'ri-user-add-line',
        'examens' => 'ri-file-list-3-line',
        'vie_etudiante' => 'ri-team-line',
        'autre' => 'ri-megaphone-line',
    ];
@endphp

<div>
    <x-upac-hero
        :kicker="__('Communication officielle')"
        :title="__('Communiqués <em>officiels</em>')"
        :subtitle="__('Calendriers académiques, inscriptions, examens et décisions administratives : consultez et téléchargez les communiqués de l\'université.')"
        :image="asset('storage/pages/seed/facade-upac.jpg')"
        :crumbs="['Communiqués']">
        <div class="upac-hero-stats">
            <span><i class="ri-file-text-line"></i><strong>{{ $total }}</strong> communiqué{{ $total > 1 ? 's' : '' }}</span>
            @if($pinned)
                <span><i class="ri-pushpin-2-line"></i><strong>{{ $pinned }}</strong> important{{ $pinned > 1 ? 's' : '' }}</span>
            @endif
            @if($latest)
                <span><i class="ri-time-line"></i>Dernier : {{ \Carbon\Carbon::parse($latest)->translatedFormat('d F Y') }}</span>
            @endif
        </div>
    </x-upac-hero>

    <main class="upac-list upac-com" data-list-top>
        <div class="container">

            <div class="upac-list-toolbar">
                <label class="upac-list-search">
                    <i class="ri-search-line" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('Objet, référence, mot-clé…') }}" aria-label="{{ __('Rechercher un communiqué') }}">
                    @if($search !== '')
                        <button type="button" wire:click="$set('search', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                    @endif
                </label>
                @if($categories->count() > 1)
                    <div class="upac-list-chips" role="tablist" aria-label="{{ __('Catégories') }}">
                        <button type="button" wire:click="setCategory('')" class="{{ $category === '' ? 'is-active' : '' }}">{{ __('Tous') }}</button>
                        @foreach($categories as $key => $label)
                            <button type="button" wire:click="setCategory('{{ $key }}')" class="{{ $category === $key ? 'is-active' : '' }}"><i class="{{ $catIcons[$key] ?? 'ri-megaphone-line' }}" aria-hidden="true"></i> {{ $label }}</button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($search !== '' || $category !== '')
                <div class="upac-list-result">
                    <span><strong>{{ $communiques->total() }}</strong> communiqué{{ $communiques->total() > 1 ? 's' : '' }} trouvé{{ $communiques->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setCategory,resetFilters,gotoPage,nextPage,previousPage">
                @if($communiques->isNotEmpty())
                    <div class="upac-com-list">
                        @foreach($communiques as $communique)
                            @php($url = route('communique-details', $communique->slug))
                            <article class="upac-com-item upac-list-enter {{ $communique->is_pinned ? 'is-pinned' : '' }}" style="animation-delay: {{ min($loop->index, 6) * 60 }}ms" wire:key="communique-{{ $communique->id }}">
                                <a href="{{ $url }}" class="upac-com-date" aria-hidden="true" tabindex="-1">
                                    <strong>{{ $communique->published_at->format('d') }}</strong>
                                    <span>{{ $communique->published_at->translatedFormat('M') }}</span>
                                    <small>{{ $communique->published_at->format('Y') }}</small>
                                </a>

                                <div class="upac-com-body">
                                    <div class="upac-com-tags">
                                        <span class="upac-com-cat"><i class="{{ $catIcons[$communique->category] ?? 'ri-megaphone-line' }}" aria-hidden="true"></i> {{ $communique->categoryLabel() }}</span>
                                        @if($communique->is_pinned)
                                            <span class="upac-com-pin"><i class="ri-pushpin-2-fill" aria-hidden="true"></i> {{ __('Important') }}</span>
                                        @endif
                                        @if($communique->reference)
                                            <span class="upac-com-ref">Réf. {{ $communique->reference }}</span>
                                        @endif
                                    </div>
                                    <h3><a href="{{ $url }}">{{ $communique->title }}</a></h3>
                                    @if($communique->excerpt())
                                        <p>{{ $communique->excerpt(170) }}</p>
                                    @endif
                                </div>

                                <div class="upac-com-actions">
                                    @if($communique->hasDocument())
                                        <span class="upac-com-file" title="{{ __('Document joint') }}">
                                            <i class="{{ $communique->isPdf() ? 'ri-file-pdf-2-line' : ($communique->isImage() ? 'ri-image-line' : 'ri-file-text-line') }}" aria-hidden="true"></i>
                                            {{ $communique->isPdf() ? 'PDF' : ($communique->isImage() ? 'Image' : 'Fichier') }}
                                        </span>
                                    @endif
                                    <a href="{{ $url }}" class="upac-com-read">{{ __('Lire') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                                    @if($communique->hasDocument())
                                        <a href="{{ route('communique-download', $communique->slug) }}" class="upac-com-dl" title="{{ __('Télécharger le document') }}" aria-label="{{ __('Télécharger le document') }}"><i class="ri-download-2-line"></i></a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{ $communiques->links() }}
                @else
                    <div class="upac-list-empty">
                        <i class="ri-file-search-line" aria-hidden="true"></i>
                        @if($search !== '' || $category !== '')
                            <h3>{{ __('Aucun communiqué ne correspond') }}</h3>
                            <p>{{ __('Vérifiez l\'orthographe ou essayez une autre catégorie.') }}</p>
                            <button type="button" wire:click="resetFilters" class="upac-list-btn">{{ __('Voir tous les communiqués') }}</button>
                        @else
                            <h3>{{ __('Aucun communiqué publié pour le moment') }}</h3>
                            <p>{{ __('Les communications officielles de l\'université apparaîtront ici dès leur publication.') }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    <style>
        .upac-list-chips button i { font-size: 16px; }
        .upac-com-list { display: flex; flex-direction: column; gap: 16px; }
        .upac-com-item { position: relative; display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 28px; padding: 24px 28px 24px 24px; border-radius: 24px; background: #fff; border: 1px solid rgba(0,31,56,.05); transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s, border-color .4s; }
        .upac-com-item::before { content: ""; position: absolute; left: 0; top: 24px; bottom: 24px; width: 4px; border-radius: 0 4px 4px 0; background: var(--blue); transform: scaleY(0); transition: transform .4s; }
        .upac-com-item:hover { transform: translateY(-4px); box-shadow: 0 28px 50px -34px rgba(0,31,56,.55); border-color: transparent; }
        .upac-com-item:hover::before { transform: scaleY(1); }
        .upac-com-item.is-pinned { background: linear-gradient(100deg, #fffaf0 0%, #fff 45%); border-color: rgba(253,199,47,.5); }
        .upac-com-item.is-pinned::before { background: var(--yellow); transform: scaleY(1); }

        .upac-com-date { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 86px; height: 92px; border-radius: 20px; background: var(--blue); color: #fff; line-height: 1; transition: background-color .3s; }
        .upac-com-date strong { font-family: var(--rs-ff-title); font-size: 32px; color: #fff; }
        .upac-com-date span { margin-top: 4px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--yellow); }
        .upac-com-date small { margin-top: 4px; font-size: 12px; opacity: .7; }
        .upac-com-item:hover .upac-com-date { background: var(--navy); color: #fff; }
        .upac-com-item.is-pinned .upac-com-date { background: var(--yellow); }
        .upac-com-item.is-pinned .upac-com-date strong, .upac-com-item.is-pinned .upac-com-date small { color: var(--navy); }
        .upac-com-item.is-pinned .upac-com-date span { color: var(--blue); }

        .upac-com-tags { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 10px; }
        .upac-com-tags > span { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; font-size: 12.5px; font-weight: 700; }
        .upac-com-cat { background: rgba(0,58,101,.08); color: var(--blue); }
        .upac-com-pin { background: rgba(215,20,26,.09); color: var(--red); }
        .upac-com-ref { background: var(--cream); color: var(--muted); font-weight: 600 !important; }
        .upac-com-body h3 { margin: 0; font-size: 20px; line-height: 1.35; }
        .upac-com-body h3 a { color: var(--ink); }
        .upac-com-body h3 a:hover { color: var(--blue); }
        .upac-com-body p { margin: 8px 0 0; font-size: 15px; line-height: 1.6; color: var(--muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        .upac-com-actions { display: flex; align-items: center; gap: 10px; }
        .upac-com-file { display: inline-flex; align-items: center; gap: 5px; margin-right: 6px; font-size: 13px; font-weight: 700; color: var(--muted); }
        .upac-com-file i { font-size: 20px; color: var(--red); }
        .upac-com-read { display: inline-flex; align-items: center; gap: 6px; height: 48px; padding: 0 22px; border-radius: 50px; background: var(--blue); color: #fff; font-weight: 700; transition: background-color .3s, color .3s; }
        .upac-com-read:hover, .upac-com-item:hover .upac-com-read { background: var(--yellow); color: var(--navy); }
        .upac-com-dl { display: inline-flex; width: 48px; height: 48px; align-items: center; justify-content: center; border-radius: 50%; border: 1.5px solid rgba(0,31,56,.12); color: var(--blue); font-size: 19px; transition: background-color .3s, color .3s, border-color .3s; }
        .upac-com-dl:hover { background: var(--blue); border-color: var(--blue); color: #fff; }

        @media (max-width: 991px) {
            .upac-com-item { grid-template-columns: auto 1fr; gap: 18px 22px; }
            .upac-com-actions { grid-column: 1 / -1; justify-content: flex-end; padding-top: 14px; border-top: 1px solid rgba(0,31,56,.07); }
            .upac-com-file { margin-right: auto; }
        }
        @media (max-width: 575px) {
            .upac-com-item { grid-template-columns: 1fr; padding: 20px; border-radius: 20px; }
            .upac-com-date { flex-direction: row; gap: 6px; width: auto; height: auto; padding: 8px 14px; border-radius: 12px; justify-self: start; align-items: baseline; }
            .upac-com-date strong { font-size: 20px; }
            .upac-com-date span, .upac-com-date small { margin: 0; }
            .upac-com-body h3 { font-size: 18px; }
        }
    </style>
</div>
