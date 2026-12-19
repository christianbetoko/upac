{{-- Page d'accueil : vie au campus --}}
<section class="upac-hm-section upac-hm-campus" x-data="{ open: null, photos: @js($campus->values()) }">
    <div class="container">
        <div class="upac-hm-head is-split upac-reveal">
            <div>
                <span class="upac-hm-eyebrow">{{ $home->text('campus.eyebrow') }}</span>
                <h2 class="upac-hm-title">{{ $home->title('campus.title') }}</h2>
            </div>
            @if(filled($home->text('campus.link_label')))<a href="{{ $home->link($home->get('campus.link_url')) }}" class="upac-hm-link">{{ $home->text('campus.link_label') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>@endif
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
