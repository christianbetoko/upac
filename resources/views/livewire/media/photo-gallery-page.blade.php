<div>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="__('Médiathèque')"
        :title="__('Galerie <em>photos</em>')"
        :subtitle="__('Cérémonies, conférences, vie du campus : revivez en images les grands moments de l\'Université Panafricaine du Congo.')"
        :image="asset('storage/pages/seed/amphitheatre.jpg')"
        :crumbs="['Médias', 'Galerie photos']">
        @if($totalAlbums)
            <div class="upac-hero-stats">
                <span><i class="ri-gallery-line"></i><strong>{{ $totalAlbums }}</strong> album{{ $totalAlbums > 1 ? 's' : '' }}</span>
                <span><i class="ri-camera-3-line"></i><strong>{{ $totalPhotos }}</strong> photo{{ $totalPhotos > 1 ? 's' : '' }}</span>
            </div>
        @endif
    </x-upac-hero>

    <main class="upac-list upac-md">
        <div class="container">
            @if($totalAlbums)
                <div class="upac-list-toolbar">
                    <label class="upac-list-search">
                        <i class="ri-search-line" aria-hidden="true"></i>
                        <input type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('Rechercher un album, un lieu…') }}" aria-label="{{ __('Rechercher un album') }}">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                        @endif
                    </label>
                    @if($categories->count() > 1)
                        <div class="upac-list-chips" role="tablist" aria-label="{{ __('Catégories') }}">
                            <button type="button" wire:click="setCategory('')" class="{{ $category === '' ? 'is-active' : '' }}">{{ __('Tous') }}</button>
                            @foreach($categories as $key => $label)
                                <button type="button" wire:click="setCategory('{{ $key }}')" class="{{ $category === $key ? 'is-active' : '' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($search !== '' || $category !== '')
                <div class="upac-list-result">
                    <span><strong>{{ $albums->total() }}</strong> album{{ $albums->total() > 1 ? 's' : '' }} trouvé{{ $albums->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setCategory,resetFilters,gotoPage,nextPage,previousPage">
                @if($albums->isNotEmpty())
                    <div class="upac-md-grid">
                        @foreach($albums as $album)
                            @php($cover = $album->coverUrl())
                            <article class="upac-md-card upac-list-enter" style="animation-delay: {{ min($loop->index, 6) * 60 }}ms" wire:key="album-{{ $album->id }}">
                                <a href="{{ route('media.album', $album->slug) }}" class="upac-md-card-link" aria-label="Voir l'album {{ $album->title }}"></a>
                                <div class="upac-md-card-media">
                                    @if($cover)
                                        <img src="{{ $cover }}" alt="" loading="lazy">
                                    @else
                                        <span class="upac-md-card-placeholder"><i class="ri-image-line"></i></span>
                                    @endif
                                    <span class="upac-md-badge is-tl">{{ $album->categoryLabel() }}</span>
                                    @if($album->is_featured)<span class="upac-md-badge is-tr"><i class="ri-star-fill"></i> {{ __('À la une') }}</span>@endif
                                    <span class="upac-md-badge is-br"><i class="ri-camera-3-line"></i> {{ $album->photos_count }}</span>
                                </div>
                                <div class="upac-md-card-body">
                                    <div class="upac-md-meta">
                                        <span><i class="ri-calendar-line"></i> {{ ($album->event_date ?? $album->published_at)->translatedFormat('d F Y') }}</span>
                                        @if($album->location)<span><i class="ri-map-pin-2-line"></i> {{ $album->location }}</span>@endif
                                    </div>
                                    <h3><a href="{{ route('media.album', $album->slug) }}">{{ $album->title }}</a></h3>
                                    @if($album->description)<p>{{ $album->excerpt() }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{ $albums->links() }}
                @else
                    <div class="upac-list-empty">
                        <i class="ri-gallery-line" aria-hidden="true"></i>
                        @if($search !== '' || $category !== '')
                            <h3>{{ __('Aucun album ne correspond') }}</h3>
                            <p>{{ __('Essayez un autre mot-clé ou affichez toutes les catégories.') }}</p>
                            <button type="button" class="upac-list-btn" wire:click="resetFilters">{{ __('Voir tous les albums') }}</button>
                        @else
                            <h3>{{ __('La galerie arrive bientôt') }}</h3>
                            <p>{{ __('Les premiers albums photos de l\'université seront publiés ici très prochainement.') }}</p>
                            <a href="{{ route('media.videos') }}" class="upac-list-btn"><i class="ri-play-circle-line"></i> {{ __('Voir les vidéos') }}</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
