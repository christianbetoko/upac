<div x-data="upacReader()" @keydown.escape.window="open && close()"
     @if($deepLink) x-init="$nextTick(() => show(@js($deepLink->readerPayload())))" @endif>
    @include('partials.upac-media')
    @include('partials.upac-doc-viewer-assets')

    <x-upac-hero
        :kicker="__('Recherche & savoirs')"
        :title="__('Publications <em>& revues</em>')"
        :subtitle="__('Articles scientifiques, ouvrages, actes de colloques et travaux des enseignants-chercheurs et étudiants de l\'UPAC, en libre consultation.')"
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
                        <input type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('Titre, auteur, revue, mot-clé…') }}" aria-label="{{ __('Rechercher une publication') }}">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                        @endif
                    </label>
                    <div class="upac-pub-selects">
                        @if($departments->count())
                            <label class="upac-pub-select">
                                <i class="ri-graduation-cap-line" aria-hidden="true"></i>
                                <select wire:model.live="department" aria-label="{{ __('Filière') }}">
                                    <option value="">{{ __('Toutes les filières') }}</option>
                                    @foreach($departments as $d)<option value="{{ $d->slug }}">{{ $d->name }}</option>@endforeach
                                </select>
                            </label>
                        @endif
                        @if($years->count() > 1)
                            <label class="upac-pub-select">
                                <i class="ri-calendar-line" aria-hidden="true"></i>
                                <select wire:model.live="year" aria-label="{{ __('Année') }}">
                                    <option value="">{{ __('Toutes les années') }}</option>
                                    @foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                                </select>
                            </label>
                        @endif
                    </div>
                </div>
                @if($types->count() > 1)
                    <div class="upac-list-chips upac-pub-chips" role="tablist" aria-label="{{ __('Types de publication') }}">
                        <button type="button" wire:click="setType('')" class="{{ $type === '' ? 'is-active' : '' }}">{{ __('Tout') }}</button>
                        @foreach($types as $key => $label)
                            <button type="button" wire:click="setType('{{ $key }}')" class="{{ $type === $key ? 'is-active' : '' }}"><i class="{{ \App\Models\Publication::TYPE_ICONS[$key] ?? 'ri-article-line' }}"></i> {{ $label }}</button>
                        @endforeach
                    </div>
                @endif
            @endif

            @if($filtering)
                <div class="upac-list-result">
                    <span><strong>{{ $publications->total() }}</strong> résultat{{ $publications->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Réinitialiser') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setType,department,year,resetFilters,gotoPage,nextPage,previousPage">
                @if($publications->isNotEmpty())
                    <div class="upac-pub-list">
                        @foreach($publications as $pub)
                            <article class="upac-pub upac-list-enter" style="animation-delay: {{ min($loop->index, 6) * 50 }}ms" wire:key="pub-{{ $pub->id }}">
                                @php($canRead = $pub->hasFile() && $pub->isPdf())
                                <a href="{{ $canRead ? '?lire=' . $pub->slug : route('media.publication', $pub->slug) }}" class="upac-pub-cover" tabindex="-1" aria-hidden="true"
                                   @if($canRead) @click.prevent="show(@js($pub->readerPayload()))" @endif>
                                    @if($pub->coverUrl())
                                        <img src="{{ $pub->coverUrl() }}" alt="" loading="lazy">
                                    @else
                                        <span class="upac-pub-cover-ph"><i class="{{ $pub->typeIcon() }}"></i><small>{{ $pub->published_at->format('Y') }}</small></span>
                                    @endif
                                    @if($canRead)<span class="upac-pub-cover-read"><i class="ri-book-read-line"></i> {{ __('Lire') }}</span>@endif
                                </a>
                                <div class="upac-pub-body">
                                    <div class="upac-md-meta">
                                        <span class="upac-pub-type"><i class="{{ $pub->typeIcon() }}"></i> {{ $pub->typeLabel() }}</span>
                                        <span><i class="ri-calendar-line"></i> {{ $pub->published_at->translatedFormat('F Y') }}</span>
                                        @if($pub->department)<span><i class="ri-graduation-cap-line"></i> {{ $pub->department->name }}</span>@endif
                                        @if($pub->is_featured)<span class="upac-pub-feat"><i class="ri-star-fill"></i> {{ __('À la une') }}</span>@endif
                                    </div>
                                    <h3><a href="{{ route('media.publication', $pub->slug) }}">{{ $pub->title }}</a></h3>
                                    @if($pub->author)<p class="upac-pub-authors"><i class="ri-user-3-line"></i> {{ $pub->author }}</p>@endif
                                    @if($pub->journal)<p class="upac-pub-journal"><em>{{ $pub->journal }}</em>@if($pub->volume), vol. {{ $pub->volume }}@endif @if($pub->issue)n° {{ $pub->issue }}@endif @if($pub->pages), p. {{ $pub->pages }}@endif</p>@endif
                                    @if($pub->description)<p class="upac-pub-excerpt">{{ $pub->excerpt(200) }}</p>@endif
                                    <div class="upac-pub-actions">
                                        @if($canRead)
                                            <a href="?lire={{ $pub->slug }}" class="upac-pub-link is-read" @click.prevent="show(@js($pub->readerPayload()))"><i class="ri-book-read-line"></i> {{ __('Lire en ligne') }}</a>
                                        @endif
                                        @if($pub->hasFile())
                                            <a href="{{ route('media.publication.download', $pub->slug) }}" class="upac-pub-link is-ghost" rel="nofollow" download>
                                                <i class="ri-download-2-line"></i> {{ __('Télécharger') }}
                                                <small>{{ strtoupper(pathinfo($pub->file, PATHINFO_EXTENSION)) }}@if($size = $pub->fileSize()) · {{ $size }}@endif</small>
                                            </a>
                                        @elseif($pub->external_url)
                                            <a href="{{ $pub->external_url }}" class="upac-pub-link is-ghost" target="_blank" rel="noopener"><i class="ri-external-link-line"></i> {{ __('Chez l\'éditeur') }}</a>
                                        @endif
                                        <a href="{{ route('media.publication', $pub->slug) }}" class="upac-pub-link is-text">{{ __('Fiche détaillée') }} <i class="ri-arrow-right-line"></i></a>
                                        @if($pub->doiUrl())<a href="{{ $pub->doiUrl() }}" class="upac-pub-link is-text" target="_blank" rel="noopener">{{ __('DOI') }} <i class="ri-external-link-line"></i></a>@endif
                                        @if($pub->views_count || $pub->downloads_count)
                                            <span class="upac-pub-stats" title="{{ __('Consultations et téléchargements') }}">
                                                <span><i class="ri-eye-line"></i> {{ $pub->views_count }}</span>
                                                <span><i class="ri-download-line"></i> {{ $pub->downloads_count }}</span>
                                            </span>
                                        @endif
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
                            <h3>{{ __('Aucune publication ne correspond') }}</h3>
                            <p>{{ __('Modifiez vos critères de recherche ou affichez toutes les publications.') }}</p>
                            <button type="button" class="upac-list-btn" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                        @else
                            <h3>{{ __('Les publications arrivent bientôt') }}</h3>
                            <p>{{ __('Les travaux de recherche et revues de l\'université seront mis en ligne ici très prochainement.') }}</p>
                            <a href="{{ route('contact') }}" class="upac-list-btn"><i class="ri-mail-line"></i> {{ __('Proposer une publication') }}</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    {{-- Liseuse plein écran --}}
    <div class="upac-rd" x-show="open" x-cloak x-transition.opacity role="dialog" aria-modal="true" :aria-label="p.title" wire:ignore>
        <div class="upac-rd-bar">
            <div class="upac-rd-info">
                <strong x-text="p.title"></strong>
                <small x-text="p.meta"></small>
            </div>
            <div class="upac-rd-tools">
                <a :href="p.page" class="upac-rd-btn is-text"><i class="ri-file-info-line"></i> <span>{{ __('Fiche') }}</span></a>
                <a :href="p.download" class="upac-rd-btn is-yellow" rel="nofollow" download><i class="ri-download-2-line"></i> <span>{{ __('Télécharger') }}</span></a>
                <button type="button" class="upac-rd-btn is-close" @click="close()" aria-label="{{ __('Fermer la liseuse') }}"><i class="ri-close-line"></i></button>
            </div>
        </div>
        <div class="upac-rd-host" x-ref="host"></div>
        <template x-ref="tpl">
            <x-document-viewer url="#upac-src#" download-url="#upac-dl#" type="pdf" title="#upac-title#" file-name="#upac-file#" />
        </template>
    </div>

    <script>
        window.upacReader = () => ({
            open: false, p: {},
            esc(t) { const d = document.createElement('div'); d.textContent = t ?? ''; return d.innerHTML; },
            show(p) {
                this.p = p; this.open = true;
                document.documentElement.style.overflow = 'hidden';
                const html = this.$refs.tpl.innerHTML
                    .replaceAll('#upac-src#', encodeURI(p.src)).replaceAll('#upac-dl#', encodeURI(p.download))
                    .replaceAll('#upac-title#', this.esc('Lecture')).replaceAll('#upac-file#', this.esc(p.file));
                this.$refs.host.innerHTML = html;
                const viewer = this.$refs.host.querySelector('[data-upac-viewer]');
                const init = () => window.upacInitViewer && window.upacInitViewer(viewer);
                window.upacInitViewer ? this.$nextTick(init) : window.addEventListener('upac-viewer-ready', init, { once: true });
                this.$wire.read(p.id);
                history.replaceState(null, '', '?lire=' + encodeURIComponent(p.page.split('/').pop()));
            },
            close() {
                this.open = false;
                if (document.fullscreenElement) document.exitFullscreen();
                this.$refs.host.innerHTML = '';
                document.documentElement.style.overflow = '';
                const url = new URL(location.href); url.searchParams.delete('lire');
                history.replaceState(null, '', url.pathname + url.search);
            },
        });
    </script>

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
        .upac-pub-link.is-ghost small { font-size: 11.5px; font-weight: 600; opacity: .7; }
        .upac-pub-link.is-read { background: var(--upac-yellow); color: var(--upac-navy); }
        .upac-pub-link.is-read:hover { background: var(--upac-blue); color: #fff; }
        .upac-pub-link.is-text { padding-left: 6px; padding-right: 6px; background: none; color: var(--upac-blue); }
        .upac-pub-link.is-text:hover { background: none; color: var(--upac-navy); text-decoration: underline; }
        .upac-pub-stats { display: inline-flex; align-items: center; gap: 12px; margin-left: auto; color: var(--upac-muted); font-size: 13px; }
        .upac-pub-stats i { color: var(--upac-blue); }
        .upac-pub-cover { position: relative; }
        .upac-pub-cover-read { position: absolute; inset: auto 8px 8px; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px; border-radius: 10px; background: rgba(253, 199, 47, .95); color: var(--upac-navy); font-size: 13.5px; font-weight: 800; opacity: 0; transform: translateY(8px); transition: opacity .3s, transform .3s var(--upac-ease); }
        .upac-pub:hover .upac-pub-cover-read { opacity: 1; transform: none; }

        .upac-rd { position: fixed; inset: 0; z-index: 10040; display: flex; flex-direction: column; background: var(--upac-navy); }
        .upac-rd[x-cloak] { display: none !important; }
        .upac-rd-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 18px; color: #fff; }
        .upac-rd-info { min-width: 0; }
        .upac-rd-info strong { display: block; overflow: hidden; color: #fff; font-size: 16px; white-space: nowrap; text-overflow: ellipsis; }
        .upac-rd-info small { display: block; overflow: hidden; color: rgba(255,255,255,.6); font-size: 13px; white-space: nowrap; text-overflow: ellipsis; }
        .upac-rd-tools { display: flex; flex: none; align-items: center; gap: 8px; }
        .upac-rd-btn { display: inline-flex; align-items: center; gap: 7px; height: 42px; padding: 0 16px; border: 0; border-radius: 30px; background: rgba(255,255,255,.1); color: #fff; font-size: 14px; font-weight: 700; transition: background-color .25s, color .25s; }
        .upac-rd-btn:hover { background: rgba(255,255,255,.2); color: #fff; }
        .upac-rd-btn.is-yellow { background: var(--upac-yellow); color: var(--upac-navy); }
        .upac-rd-btn.is-yellow:hover { background: #fff; color: var(--upac-navy); }
        .upac-rd-btn.is-close { width: 42px; padding: 0; justify-content: center; font-size: 20px; }
        .upac-rd-host { flex: 1; min-height: 0; }
        .upac-rd-host .upac-doc-viewer { display: flex; flex-direction: column; height: 100%; border: 0; border-radius: 0; box-shadow: none; }
        .upac-rd-host .upac-doc-viewer { background: var(--upac-navy); }
        .upac-rd-host .upac-doc-toolbar { background: rgba(255,255,255,.08); border-top: 1px solid rgba(255,255,255,.08); }
        .upac-rd-host .upac-doc-title { visibility: hidden; width: 0; overflow: hidden; }
        .upac-rd-host .upac-doc-toolbar { justify-content: center; }
        .upac-rd-host .upac-doc-pages { flex: 1; max-height: none; }
        @media (max-width: 767px) {
            .upac-pub { grid-template-columns: 84px 1fr; gap: 16px; padding: 16px; }
            .upac-pub-body h3 { font-size: 18px; }
            .upac-pub-excerpt { display: none; }
            .upac-pub-select, .upac-pub-select select { width: 100%; }
            .upac-pub-selects { width: 100%; }
            .upac-pub-stats { display: none; }
            .upac-pub-link { padding: 8px 14px; font-size: 13.5px; }
            .upac-pub-link.is-ghost small { display: none; }
            .upac-rd-bar { padding: 10px 12px; }
            .upac-rd-btn span { display: none; }
            .upac-rd-btn { width: 42px; padding: 0; justify-content: center; }
        }
    </style>
</div>
