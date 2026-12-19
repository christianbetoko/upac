{{--
    Carte du campus : Leaflet + OpenStreetMap (aucun cookie, aucun service Google).
    Position : latitude / longitude de la fiche Entreprise du backoffice (sinon position par défaut).
    Chargée seulement quand la carte arrive à l'écran. Le zoom à la molette s'active après un clic.
    @include('partials.campus-map', ['enterprise' => $enterprise, 'class' => 'ma-classe'])
--}}
@php
    $enterprise ??= \App\Models\Enterprise::current();
    [$mapLat, $mapLng] = $enterprise?->coordinates() ?? \App\Models\Enterprise::DEFAULT_COORDINATES;
    $mapLogo = $enterprise?->logo_without_bg ? asset('storage/' . $enterprise->logo_without_bg) : asset('assets/images/logo.png');
    $mapDirections = $enterprise?->directionsUrl() ?? 'https://www.google.com/maps/dir/?api=1&destination=' . $mapLat . ',' . $mapLng;
@endphp
<div class="upac-map {{ $class ?? '' }}" wire:ignore
     x-data="upacCampusMap({
        lat: {{ $mapLat }}, lng: {{ $mapLng }},
        logo: @js($mapLogo),
        title: @js(__('Université Panafricaine du Congo')),
        address: @js(__('N°01, rue Mpese, quartier Dumez, Mont-Ngafula, Kinshasa')),
        directions: @js($mapDirections),
        directionsLabel: @js(__('Itinéraire')),
        hint: @js(__('Cliquez sur la carte pour zoomer avec la molette')),
     })"
     role="region" aria-label="{{ __('Carte du campus de l\'UPAC') }}">
    <div class="upac-map-canvas" x-ref="canvas"></div>
    <div class="upac-map-loading" x-show="!ready"><i class="ri-map-pin-2-line"></i> {{ __('Chargement de la carte…') }}</div>
    <noscript><a class="upac-map-noscript" href="{{ $mapDirections }}" target="_blank" rel="noopener">{{ __('Voir l\'emplacement du campus') }}</a></noscript>
</div>

@once
<link rel="preconnect" href="https://tile.openstreetmap.org" crossorigin>
<style>
    .upac-map { position: relative; width: 100%; height: 100%; min-height: inherit; background: #e8eef6; isolation: isolate; }
    .upac-map-canvas { position: absolute; inset: 0; }
    .upac-map-loading { position: absolute; inset: 0; display: grid; place-items: center; gap: 6px; color: #50607a; font-size: 14px; font-weight: 600; }
    .upac-map-loading i { font-size: 28px; color: #0d264c; display: block; text-align: center; }
    .upac-map-noscript { position: absolute; inset: 0; display: grid; place-items: center; font-weight: 700; }
    .upac-map .leaflet-container { font-family: inherit; background: #e8eef6; }
    .upac-map-pin { position: relative; width: 58px; height: 70px; }
    .upac-map-pin span { position: absolute; left: 0; top: 0; width: 58px; height: 58px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); background: #0d264c; box-shadow: 0 10px 22px -8px rgba(0, 20, 50, .7); border: 3px solid #FDC72F; }
    .upac-map-pin img { position: absolute; left: 9px; top: 9px; width: 40px; height: 40px; object-fit: contain; border-radius: 50%; background: #fff; padding: 3px; }
    .upac-map-pin::after { content: ""; position: absolute; left: 22px; bottom: -6px; width: 14px; height: 6px; border-radius: 50%; background: rgba(0, 0, 0, .25); filter: blur(2px); }
    .upac-map .leaflet-popup-content-wrapper { border-radius: 14px; box-shadow: 0 16px 34px -14px rgba(0, 31, 56, .55); }
    .upac-map .leaflet-popup-content { margin: 14px 16px; line-height: 1.45; }
    .upac-map-popup strong { display: block; color: #0d264c; font-size: 14.5px; margin-bottom: 3px; }
    .upac-map-popup span { display: block; color: #5a6478; font-size: 13px; margin-bottom: 10px; }
    .upac-map-popup a { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 9px; background: #0d264c; color: #fff !important; font-weight: 700; font-size: 13px; text-decoration: none; }
    .upac-map-popup a:hover { background: #163a70; }
    .upac-map-hint { position: absolute; z-index: 500; bottom: 14px; left: 50%; transform: translateX(-50%); padding: 6px 12px; border-radius: 999px; background: rgba(13, 38, 76, .82); color: #fff; font-size: 12.5px; font-weight: 600; pointer-events: none; transition: opacity .3s ease; white-space: nowrap; }
    .upac-map-hint.is-hidden { opacity: 0; }
</style>
<script>
    window.upacCampusMap = (opts) => ({
        ready: false,
        init() {
            const start = () => this.load().then(() => this.draw()).catch(() => {});
            if (!('IntersectionObserver' in window)) return start();
            const io = new IntersectionObserver((entries) => {
                if (entries.some((e) => e.isIntersecting)) { io.disconnect(); start(); }
            }, { rootMargin: '300px' });
            io.observe(this.$el);
        },
        load() {
            if (window.L) return Promise.resolve();
            if (window.__upacLeaflet) return window.__upacLeaflet;
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            window.__upacLeaflet = new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
                s.onload = resolve;
                s.onerror = reject;
                document.head.appendChild(s);
            });
            return window.__upacLeaflet;
        },
        draw() {
            const L = window.L;
            const map = L.map(this.$refs.canvas, { scrollWheelZoom: false, zoomControl: true, attributionControl: true })
                .setView([opts.lat, opts.lng], 16);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
            }).addTo(map);

            const esc = (t) => String(t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const icon = L.divIcon({
                className: '',
                html: '<div class="upac-map-pin"><span></span><img src="' + esc(opts.logo) + '" alt=""></div>',
                iconSize: [58, 70], iconAnchor: [29, 70], popupAnchor: [0, -66],
            });
            L.marker([opts.lat, opts.lng], { icon, title: opts.title, alt: opts.title }).addTo(map)
                .bindPopup('<div class="upac-map-popup"><strong>' + esc(opts.title) + '</strong><span>' + esc(opts.address) + '</span>'
                    + '<a href="' + esc(opts.directions) + '" target="_blank" rel="noopener">&#x27A4; ' + esc(opts.directionsLabel) + '</a></div>')
                .openPopup();

            // Molette : activée après un clic sur la carte, désactivée quand la souris en sort
            const hint = document.createElement('div');
            hint.className = 'upac-map-hint';
            hint.textContent = opts.hint;
            this.$el.appendChild(hint);
            setTimeout(() => hint.classList.add('is-hidden'), 3500);
            map.on('click focus', () => { map.scrollWheelZoom.enable(); hint.classList.add('is-hidden'); });
            map.on('mouseout', () => map.scrollWheelZoom.disable());

            this.ready = true;
            setTimeout(() => map.invalidateSize(), 200);
        },
    });
</script>
@endonce
