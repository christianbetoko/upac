@php
    $mapsQuery = urlencode('Université Panafricaine du Congo, Mont-Ngafula, Kinshasa');
    $phones = $enterprise?->phones() ?? [];
@endphp
<div>
@section('meta_tags')
    <meta name="description" content="Comment venir à l'Université Panafricaine du Congo : adresse, repères, itinéraire sur la route de Matadi à Mont-Ngafula (Kinshasa) et visite du campus en images.">
@endsection

<x-upac-hero
    :kicker="__('Campus')"
    :title="__('Plan d\'accès et <em>visite du campus</em>')"
    :subtitle="__('Venir à l\'UPAC, à Mont-Ngafula, et découvrir nos espaces avant même de passer la porte.')"
    :image="asset('storage/pages/seed/facade-upac.jpg')"
    :crumbs="['Plan d\'accès']" />

<section class="upac-acc">
    <div class="container">
        <div class="upac-acc-grid">
            <div class="upac-acc-info">
                <h2>{{ __('Nous trouver') }}</h2>
                <ul class="upac-acc-list">
                    <li><i class="ri-map-pin-2-line"></i><div><strong>{{ __('Adresse') }}</strong><span>{{ __('N°01, rue Mpese, quartier Dumez, commune de Mont-Ngafula, Kinshasa (RDC)') }}</span></div></li>
                    <li><i class="ri-signpost-line"></i><div><strong>{{ __('Repères') }}</strong><span>{{ __('Route de Matadi, en face de la 4e rue Cité Verte. Paroisse Saint Ignace à proximité.') }}</span></div></li>
                    @if($phones)
                        <li><i class="ri-phone-line"></i><div><strong>{{ __('Téléphone') }}</strong><span>@foreach($phones as $phone)<a href="{{ $enterprise->telLink($phone) }}">{{ $phone }}</a>@if(! $loop->last) / @endif @endforeach</span></div></li>
                    @endif
                    <li><i class="ri-time-line"></i><div><strong>{{ __('Accueil') }}</strong><span>{{ __('Service des admissions et secrétariat : du lundi au samedi.') }}</span></div></li>
                </ul>
                <div class="upac-acc-actions">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapsQuery }}" target="_blank" rel="noopener" class="upac-acc-btn"><i class="ri-direction-line"></i> {{ __('Calculer mon itinéraire') }}</a>
                    <a href="{{ route('contact') }}" class="upac-acc-btn is-ghost"><i class="ri-mail-line"></i> {{ __('Nous écrire') }}</a>
                </div>
            </div>
            <div class="upac-acc-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d281.57565507420844!2d15.257819979058826!3d-4.435399576779028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a6a3b000d9caacf%3A0xa5b9f38c8cd24f0a!2sUniversit%C3%A9%20Panafricaine%20du%20Congo!5e1!3m2!1sfr!2scd!4v1784116885809!5m2!1sfr!2scd" title="{{ __('Carte : Université Panafricaine du Congo, Mont-Ngafula') }}" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>

        <div class="upac-acc-visit" x-data="{ open: null, photos: @js($photos->values()) }">
            <div class="upac-acc-visit-head">
                <span class="upac-acc-kicker">{{ __('Visite du campus') }}</span>
                <h2>{{ __('Découvrez nos espaces en images') }}</h2>
                <p>{{ __('Amphithéâtres, salles de cours, bibliothèque, salles informatiques et ateliers : un cadre pensé pour apprendre. Cliquez sur une photo pour l\'agrandir.') }}</p>
            </div>
            <div class="upac-acc-photos">
                @foreach($photos as $i => $photo)
                    <button type="button" class="upac-acc-photo {{ $i === 0 ? 'is-wide' : '' }}" @click="open = {{ $i }}">
                        <img src="{{ $photo['src'] }}" alt="{{ $photo['title'] }}" loading="lazy">
                        <span>{{ $photo['title'] }}</span>
                    </button>
                @endforeach
            </div>
            <template x-if="open !== null">
                <div class="upac-acc-lightbox" @click.self="open = null" @keydown.escape.window="open = null" @keydown.arrow-right.window="open = (open + 1) % photos.length" @keydown.arrow-left.window="open = (open - 1 + photos.length) % photos.length">
                    <button type="button" class="upac-acc-close" @click="open = null" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
                    <button type="button" class="upac-acc-nav is-prev" @click="open = (open - 1 + photos.length) % photos.length" aria-label="{{ __('Photo précédente') }}"><i class="ri-arrow-left-s-line"></i></button>
                    <figure>
                        <img :src="photos[open].src" :alt="photos[open].title">
                        <figcaption x-text="photos[open].title"></figcaption>
                    </figure>
                    <button type="button" class="upac-acc-nav is-next" @click="open = (open + 1) % photos.length" aria-label="{{ __('Photo suivante') }}"><i class="ri-arrow-right-s-line"></i></button>
                </div>
            </template>
            <p class="upac-acc-note"><i class="ri-calendar-check-line"></i> {{ __('Vous préférez voir le campus en vrai ? Présentez-vous au service des admissions, du lundi au samedi : nos équipes vous font visiter les lieux.') }}</p>
        </div>
    </div>
</section>

<style>
    .upac-acc { padding: 50px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-acc-grid { display: grid; grid-template-columns: 1fr 1.25fr; gap: 28px; align-items: stretch; }
    .upac-acc-info { padding: 34px; border-radius: 22px; background: #fff; }
    .upac-acc-info h2, .upac-acc-visit h2 { margin: 0 0 18px; font-size: 26px; color: var(--upac-navy, #001F38); }
    .upac-acc-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 16px; }
    .upac-acc-list li { display: flex; gap: 14px; }
    .upac-acc-list i { flex: none; display: inline-grid; place-items: center; width: 42px; height: 42px; border-radius: 12px; background: #fff6dd; color: #b9860a; font-size: 20px; }
    .upac-acc-list strong { display: block; color: var(--upac-navy, #001F38); }
    .upac-acc-list span { color: #4d5767; }
    .upac-acc-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
    .upac-acc-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; text-decoration: none; }
    .upac-acc-btn.is-ghost { background: #fff; border: 2px solid #e1e6ee; }
    .upac-acc-map { min-height: 380px; border-radius: 22px; overflow: hidden; box-shadow: 0 20px 40px -26px rgba(0, 31, 56, .5); }
    .upac-acc-map iframe { width: 100%; height: 100%; min-height: 380px; border: 0; display: block; }
    .upac-acc-visit { margin-top: 60px; }
    .upac-acc-kicker { color: #b9860a; font-weight: 700; font-size: 13px; letter-spacing: 1.4px; text-transform: uppercase; }
    .upac-acc-visit-head { max-width: 720px; margin-bottom: 24px; }
    .upac-acc-visit-head h2 { margin: 6px 0 10px; }
    .upac-acc-visit-head p { color: #5d6778; }
    .upac-acc-photos { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 190px; gap: 14px; }
    .upac-acc-photo { position: relative; padding: 0; border: 0; border-radius: 18px; overflow: hidden; cursor: zoom-in; background: #dde3ea; }
    .upac-acc-photo.is-wide { grid-column: span 2; grid-row: span 2; }
    .upac-acc-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .upac-acc-photo:hover img { transform: scale(1.05); }
    .upac-acc-photo span { position: absolute; left: 0; right: 0; bottom: 0; padding: 30px 14px 12px; background: linear-gradient(transparent, rgba(0, 20, 40, .8)); color: #fff; font-weight: 600; font-size: 14px; text-align: left; }
    .upac-acc-lightbox { position: fixed; inset: 0; z-index: 10000; display: flex; align-items: center; justify-content: center; gap: 14px; padding: 30px; background: rgba(0, 12, 24, .9); }
    .upac-acc-lightbox figure { margin: 0; max-width: 1100px; text-align: center; }
    .upac-acc-lightbox img { max-width: 100%; max-height: 80vh; border-radius: 14px; }
    .upac-acc-lightbox figcaption { margin-top: 12px; color: #fff; font-weight: 600; }
    .upac-acc-close, .upac-acc-nav { display: inline-grid; place-items: center; width: 48px; height: 48px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .14); color: #fff; font-size: 26px; cursor: pointer; }
    .upac-acc-close { position: absolute; top: 20px; right: 20px; }
    .upac-acc-note { display: flex; gap: 10px; align-items: center; margin-top: 24px; padding: 16px 18px; border-radius: 16px; background: #fff; color: #4d5767; }
    .upac-acc-note i { color: #b9860a; font-size: 22px; }
    @media (max-width: 991px) {
        .upac-acc-grid { grid-template-columns: 1fr; }
        .upac-acc-photos { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 150px; }
        .upac-acc-nav { display: none; }
    }
</style>
</div>
