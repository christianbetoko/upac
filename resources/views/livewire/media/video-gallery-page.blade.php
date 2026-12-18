<div x-data="{
        open: false, v: {},
        play(video) { this.v = video; this.open = true; document.documentElement.style.overflow = 'hidden'; $wire.played(video.id); Livewire.dispatch('comments-target', { type: 'video', id: video.id }); history.replaceState(null, '', '?video=' + encodeURIComponent(video.slug)); },
        close() { this.open = false; this.v = {}; document.documentElement.style.overflow = ''; history.replaceState(null, '', location.pathname); }
     }"
     @keydown.escape.window="open && close()"
     @if($deepLink) x-init="$nextTick(() => play(@js(\App\Livewire\Media\VideoGalleryPage::payload($deepLink))))" @endif>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="__('Médiathèque')"
        :title="__('Galerie <em>vidéos</em>')"
        :subtitle="__('Conférences, cérémonies, témoignages et films institutionnels : l\'UPAC en mouvement.')"
        :image="asset('storage/pages/seed/salle-informatique.jpg')"
        :crumbs="['Médias', 'Galerie vidéos']">
        @if($total)
            <div class="upac-hero-stats">
                <span><i class="ri-play-circle-line"></i><strong>{{ $total }}</strong> vidéo{{ $total > 1 ? 's' : '' }}</span>
                <span><i class="ri-folder-video-line"></i><strong>{{ $categories->count() }}</strong> thème{{ $categories->count() > 1 ? 's' : '' }}</span>
            </div>
        @endif
    </x-upac-hero>

    <main class="upac-list upac-md">
        <div class="container">
            @if($featured)
                @php($f = \App\Livewire\Media\VideoGalleryPage::payload($featured))
                <section class="upac-vg-feat">
                    <button type="button" class="upac-vg-feat-media" @click="play(@js($f))" aria-label="Lire la vidéo {{ $featured->title }}">
                        @if($featured->thumbnailUrl())<img src="{{ $featured->thumbnailUrl() }}" alt="" fetchpriority="high">@endif
                        <span class="upac-md-play"><i class="ri-play-fill"></i></span>
                        @if($featured->duration)<span class="upac-md-badge is-br"><i class="ri-time-line"></i> {{ $featured->duration }}</span>@endif
                    </button>
                    <div class="upac-vg-feat-body">
                        <span class="upac-md-kicker">{{ $featured->is_featured ? 'À la une' : 'Dernière vidéo' }}</span>
                        <h2>{{ $featured->title }}</h2>
                        <div class="upac-md-meta">
                            <span><i class="ri-folder-video-line"></i> {{ $featured->categoryLabel() }}</span>
                            <span><i class="ri-calendar-line"></i> {{ $featured->published_at->translatedFormat('d F Y') }}</span>
                        </div>
                        @if($featured->description)<p>{{ $featured->excerpt(260) }}</p>@endif
                        <button type="button" class="upac-list-btn is-yellow" @click="play(@js($f))"><i class="ri-play-fill"></i> {{ __('Regarder') }}</button>
                    </div>
                </section>
            @endif

            @if($total > 1 || $filtering)
                <div class="upac-list-toolbar">
                    <label class="upac-list-search">
                        <i class="ri-search-line" aria-hidden="true"></i>
                        <input type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('Rechercher une vidéo…') }}" aria-label="{{ __('Rechercher une vidéo') }}">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                        @endif
                    </label>
                    @if($categories->count() > 1)
                        <div class="upac-list-chips" role="tablist" aria-label="{{ __('Thèmes') }}">
                            <button type="button" wire:click="setCategory('')" class="{{ $category === '' ? 'is-active' : '' }}">{{ __('Toutes') }}</button>
                            @foreach($categories as $key => $label)
                                <button type="button" wire:click="setCategory('{{ $key }}')" class="{{ $category === $key ? 'is-active' : '' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($filtering)
                <div class="upac-list-result">
                    <span><strong>{{ $videos->total() }}</strong> vidéo{{ $videos->total() > 1 ? 's' : '' }} trouvée{{ $videos->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setCategory,resetFilters,gotoPage,nextPage,previousPage">
                @if($videos->isNotEmpty())
                    <div class="upac-md-grid">
                        @foreach($videos as $video)
                            @php($p = \App\Livewire\Media\VideoGalleryPage::payload($video))
                            <article class="upac-md-card upac-list-enter" style="animation-delay: {{ min($loop->index, 6) * 60 }}ms" wire:key="video-{{ $video->id }}">
                                <button type="button" class="upac-md-card-media is-wide upac-vg-btn" @click="play(@js($p))" aria-label="Lire la vidéo {{ $video->title }}">
                                    @if($video->thumbnailUrl())<img src="{{ $video->thumbnailUrl() }}" alt="" loading="lazy">@else<span class="upac-md-card-placeholder"><i class="ri-film-line"></i></span>@endif
                                    <span class="upac-md-play"><i class="ri-play-fill"></i></span>
                                    <span class="upac-md-badge is-tl">{{ $video->categoryLabel() }}</span>
                                    @if($video->duration)<span class="upac-md-badge is-br">{{ $video->duration }}</span>@endif
                                </button>
                                <div class="upac-md-card-body">
                                    <div class="upac-md-meta"><span><i class="ri-calendar-line"></i> {{ $video->published_at->translatedFormat('d F Y') }}</span></div>
                                    <h3><a href="?video={{ $video->slug }}" @click.prevent="play(@js($p))">{{ $video->title }}</a></h3>
                                    @if($video->description)<p>{{ $video->excerpt(120) }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                    {{ $videos->links() }}
                @elseif(! $featured)
                    <div class="upac-list-empty">
                        <i class="ri-film-line" aria-hidden="true"></i>
                        @if($filtering)
                            <h3>{{ __('Aucune vidéo ne correspond') }}</h3>
                            <p>{{ __('Essayez un autre mot-clé ou affichez tous les thèmes.') }}</p>
                            <button type="button" class="upac-list-btn" wire:click="resetFilters">{{ __('Voir toutes les vidéos') }}</button>
                        @else
                            <h3>{{ __('Les vidéos arrivent bientôt') }}</h3>
                            <p>{{ __('Les premières vidéos de l\'université seront publiées ici très prochainement.') }}</p>
                            <a href="{{ route('media.photos') }}" class="upac-list-btn"><i class="ri-gallery-line"></i> {{ __('Voir les photos') }}</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    {{-- Fenêtre de lecture --}}
    <div class="upac-vm" x-show="open" x-cloak x-transition.opacity role="dialog" aria-modal="true" :aria-label="v.title" @click.self="close()">
        <div class="upac-vm-box">
            <button type="button" class="upac-lb-btn upac-vm-close" @click="close()" aria-label="{{ __('Fermer la vidéo') }}"><i class="ri-close-line"></i></button>
            <div class="upac-vm-frame">
                <template x-if="open && v.embed">
                    <iframe :src="v.embed" :title="v.title" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                </template>
            </div>
            <div class="upac-vm-info">
                <div>
                    <h3 x-text="v.title"></h3>
                    <p x-text="v.meta"></p>
                </div>
                <a :href="v.link" target="_blank" rel="noopener" class="upac-list-btn is-yellow"><i class="ri-external-link-line"></i> <span x-text="'Voir sur ' + (v.provider || '')"></span></a>
            </div>
            <style>
                .upac-vm-box { max-height: calc(100vh - 40px); overflow-y: auto; overscroll-behavior: contain; }
                .upac-vm-comments .upac-cmt { margin-top: 16px; }
            </style>
            <div class="upac-vm-comments">
                <livewire:components.comments type="video" key="cmt-video" />
            </div>
        </div>
    </div>

    <style>
        .upac-vg-feat { display: grid; grid-template-columns: 1.35fr 1fr; align-items: center; gap: 40px; margin-bottom: 50px; padding: 18px; border-radius: 30px; background: #fff; box-shadow: var(--upac-shadow); }
        .upac-vg-feat-media { position: relative; aspect-ratio: 16 / 9; padding: 0; overflow: hidden; border: 0; border-radius: 22px; background: linear-gradient(135deg, var(--upac-navy), var(--upac-blue)); cursor: pointer; }
        .upac-vg-feat-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s var(--upac-ease); }
        .upac-vg-feat-media:hover img { transform: scale(1.04); }
        .upac-vg-feat-media .upac-md-play { width: 88px; height: 88px; margin: -44px 0 0 -44px; font-size: 40px; }
        .upac-vg-feat-body { padding: 10px 20px 10px 0; }
        .upac-vg-feat-body h2 { margin: 12px 0 14px; font-size: clamp(24px, 2.6vw, 34px); line-height: 1.2; }
        .upac-vg-feat-body p { margin: 0 0 24px; color: var(--upac-muted); line-height: 1.7; }
        .upac-vg-btn { padding: 0; border: 0; width: 100%; cursor: pointer; }
        @media (max-width: 991px) { .upac-vg-feat { grid-template-columns: 1fr; gap: 20px; } .upac-vg-feat-body { padding: 0 8px 10px; } }
    </style>
</div>
