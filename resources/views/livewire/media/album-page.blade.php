@section('meta_tags')
    <meta name="description" content="{{ $album->excerpt(160) ?: 'Album photo de l\'Université Panafricaine du Congo.' }}">
    <meta property="og:title" content="{{ $album->title }} - U.PA.C">
    <meta property="og:description" content="{{ $album->excerpt(160) }}">
    @if($album->coverUrl())<meta property="og:image" content="{{ $album->coverUrl() }}">@endif
    <meta property="og:type" content="article">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@php
    $lightbox = $photos->map(fn ($p) => ['src' => $p->url(), 'caption' => $p->caption])->values();
    $date = $album->event_date ?? $album->published_at;
@endphp

<div>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="$album->categoryLabel()"
        :title="e($album->title)"
        :subtitle="$album->description ? \Illuminate\Support\Str::limit(strip_tags($album->description), 220) : null"
        :image="$album->coverUrl()"
        :crumbs="['Médias', 'Galerie photos' => route('media.photos'), \Illuminate\Support\Str::limit($album->title, 40)]">
        <div class="upac-hero-stats">
            <span><i class="ri-camera-3-line"></i><strong>{{ $photos->count() }}</strong> photo{{ $photos->count() > 1 ? 's' : '' }}</span>
            <span><i class="ri-calendar-line"></i>{{ $date->translatedFormat('d F Y') }}</span>
            @if($album->location)<span><i class="ri-map-pin-2-line"></i>{{ $album->location }}</span>@endif
        </div>
    </x-upac-hero>

    <main class="upac-list upac-md upac-alb" x-data="upacLightbox(@js($lightbox))" @keydown.window="key($event)">
        <div class="container">
            <div class="upac-alb-bar">
                <button type="button" class="upac-list-btn" @click="show(0)"><i class="ri-slideshow-3-line"></i> {{ __('Lancer le diaporama') }}</button>
                <x-upac-share :url="url()->current()" :title="$album->title" />
            </div>

            <div class="upac-alb-grid">
                @foreach($photos as $photo)
                    <button type="button" class="upac-alb-item" @click="show({{ $loop->index }})" aria-label="Agrandir la photo {{ $loop->iteration }}{{ $photo->caption ? ' : ' . $photo->caption : '' }}">
                        <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: $album->title . ' — photo ' . $loop->iteration }}" loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}">
                        <span class="upac-alb-zoom" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
                        @if($photo->caption)<span class="upac-alb-cap">{{ $photo->caption }}</span>@endif
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Visionneuse --}}
        <div class="upac-lb" x-show="open" x-cloak x-transition.opacity role="dialog" aria-modal="true" aria-label="{{ __('Visionneuse photos') }}">
            <div class="upac-lb-top">
                <span><strong x-text="(i + 1) + ' / ' + photos.length"></strong> · {{ $album->title }}</span>
                <span class="upac-lb-tools">
                    <a class="upac-lb-btn" :href="current.src" download aria-label="{{ __('Télécharger la photo') }}"><i class="ri-download-2-line"></i></a>
                    <button type="button" class="upac-lb-btn" @click="close()" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
                </span>
            </div>
            <div class="upac-lb-stage" @touchstart.passive="touchStart($event)" @touchend="touchEnd($event)" @click.self="close()">
                <template x-if="open">
                    <img :src="current.src" :alt="current.caption || ''" :key="i">
                </template>
                <button type="button" class="upac-lb-btn upac-lb-nav is-prev" @click="prev()" aria-label="{{ __('Photo précédente') }}"><i class="ri-arrow-left-s-line"></i></button>
                <button type="button" class="upac-lb-btn upac-lb-nav is-next" @click="next()" aria-label="{{ __('Photo suivante') }}"><i class="ri-arrow-right-s-line"></i></button>
            </div>
            <div class="upac-lb-caption" x-text="current.caption || ''"></div>
            <div class="upac-lb-strip" x-ref="strip">
                <template x-for="(p, n) in photos" :key="n">
                    <button type="button" :class="{ 'is-active': n === i }" @click="i = n" :aria-label="'Photo ' + (n + 1)"><img :src="p.src" alt="" loading="lazy"></button>
                </template>
            </div>
        </div>
        <div class="container" style="padding-bottom: 70px;">
            <div style="max-width: 860px;"><livewire:components.comments type="album" :target-id="$album->id" :key="'cmt-album-' . $album->id" /></div>
        </div>
    </main>

    @if($others->isNotEmpty())
        <section class="upac-md-section is-white upac-md">
            <div class="container">
                <div class="upac-md-head">
                    <div>
                        <span class="upac-md-kicker">{{ __('À voir aussi') }}</span>
                        <h2>{{ __('D\'autres albums') }}</h2>
                    </div>
                    <a href="{{ route('media.photos') }}" class="upac-list-btn">{{ __('Toute la galerie') }} <i class="ri-arrow-right-line"></i></a>
                </div>
                <div class="upac-md-grid">
                    @foreach($others as $other)
                        <article class="upac-md-card">
                            <a href="{{ route('media.album', $other->slug) }}" class="upac-md-card-link" aria-label="Voir l'album {{ $other->title }}"></a>
                            <div class="upac-md-card-media">
                                @if($other->coverUrl())<img src="{{ $other->coverUrl() }}" alt="" loading="lazy">@endif
                                <span class="upac-md-badge is-tl">{{ $other->categoryLabel() }}</span>
                                <span class="upac-md-badge is-br"><i class="ri-camera-3-line"></i> {{ $other->photos_count }}</span>
                            </div>
                            <div class="upac-md-card-body">
                                <div class="upac-md-meta"><span><i class="ri-calendar-line"></i> {{ ($other->event_date ?? $other->published_at)->translatedFormat('d F Y') }}</span></div>
                                <h3><a href="{{ route('media.album', $other->slug) }}">{{ $other->title }}</a></h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <style>
        .upac-alb-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 30px; }
        .upac-alb-grid { columns: 3 300px; column-gap: 16px; }
        .upac-alb-item { position: relative; display: block; width: 100%; margin: 0 0 16px; padding: 0; overflow: hidden; border: 0; border-radius: 18px; background: var(--upac-mist); break-inside: avoid; cursor: zoom-in; box-shadow: 0 18px 40px -32px rgba(0, 31, 56, .6); }
        .upac-alb-item img { display: block; width: 100%; height: auto; transition: transform .9s var(--upac-ease), filter .5s; }
        .upac-alb-item:hover img { transform: scale(1.05); filter: brightness(.82); }
        .upac-alb-zoom { position: absolute; left: 50%; top: 50%; display: grid; place-items: center; width: 54px; height: 54px; margin: -27px 0 0 -27px; border-radius: 50%; background: var(--upac-yellow); color: var(--upac-navy); font-size: 24px; opacity: 0; transform: scale(.6); transition: opacity .35s, transform .35s var(--upac-ease); }
        .upac-alb-item:hover .upac-alb-zoom, .upac-alb-item:focus-visible .upac-alb-zoom { opacity: 1; transform: none; }
        .upac-alb-cap { position: absolute; left: 0; right: 0; bottom: 0; padding: 30px 16px 14px; background: linear-gradient(180deg, transparent, rgba(0, 20, 45, .8)); color: #fff; font-size: 14px; text-align: left; opacity: 0; transform: translateY(10px); transition: opacity .35s, transform .35s; }
        .upac-alb-item:hover .upac-alb-cap { opacity: 1; transform: none; }
        .upac-alb-item:focus-visible { outline: 3px solid var(--upac-yellow); outline-offset: 3px; }
        @media (max-width: 575px) { .upac-alb-grid { columns: 2; column-gap: 10px; } .upac-alb-item { margin-bottom: 10px; border-radius: 12px; } }
    </style>
</div>
