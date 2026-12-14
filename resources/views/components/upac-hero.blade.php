{{--
    En-tête de page moderne (même style que les pages de l'université).
    <x-upac-hero kicker="Agenda" title="Nos événements" subtitle="..." :image="asset('...')" :crumbs="['Événements']">
        (contenu facultatif sous le sous-titre : chiffres, boutons...)
    </x-upac-hero>
    Le titre accepte un mot mis en valeur : title="Nos <em>événements</em>" (HTML autorisé, à n'utiliser qu'avec du texte écrit dans le code).
--}}
@props([
    'kicker' => null,
    'title',
    'subtitle' => null,
    'image' => null,
    'crumbs' => [],
    'wave' => '#F6F4EE',
])

<section {{ $attributes->merge(['class' => 'upac-hero']) }} wire:ignore>
    <div class="upac-hero-bg" style="background-image: url('{{ $image ?: asset('storage/pages/seed/facade-upac.jpg') }}')"></div>
    <div class="upac-hero-shade"></div>
    <span class="upac-hero-ring" aria-hidden="true"></span>
    <div class="container position-relative">
        <nav class="upac-hero-crumbs" aria-label="Fil d'Ariane">
            <a href="{{ route('home') }}"><i class="ri-home-5-line" aria-hidden="true"></i> Accueil</a>
            @foreach($crumbs as $label => $url)
                <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
                @if(is_string($label))
                    <a href="{{ $url }}">{{ $label }}</a>
                @else
                    <span aria-current="page">{{ $url }}</span>
                @endif
            @endforeach
        </nav>
        @if($kicker)
            <span class="upac-hero-kicker">{{ $kicker }}</span>
        @endif
        <h1 class="upac-hero-title">{!! $title !!}</h1>
        @if($subtitle)
            <p class="upac-hero-subtitle">{{ $subtitle }}</p>
        @endif
        @if(trim($slot))
            <div class="upac-hero-extra">{{ $slot }}</div>
        @endif
    </div>
    <svg class="upac-hero-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" style="fill: {{ $wave }}"><path d="M0 80V40C240 0 480 0 720 30s480 50 720 10v40z"/></svg>
</section>

@once
<style>
    .upac-hero { --yellow: var(--rs-theme-yellow, #FDC72F); position: relative; overflow: hidden; padding: 170px 0 140px; color: #fff; background: #001f38; }
    .upac-hero-bg { position: absolute; inset: -20px; background-size: cover; background-position: center; animation: upac-hero-kenburns 18s ease-in-out infinite alternate; }
    @keyframes upac-hero-kenburns { from { transform: scale(1); } to { transform: scale(1.08) translate(-1%, -1%); } }
    .upac-hero-shade { position: absolute; inset: 0; background: linear-gradient(100deg, rgba(0, 20, 45, .95) 0%, rgba(0, 40, 85, .84) 48%, rgba(0, 58, 101, .45) 100%); }
    .upac-hero-ring { position: absolute; right: -140px; top: -140px; width: 460px; height: 460px; border-radius: 50%; border: 70px solid rgba(253, 199, 47, .09); pointer-events: none; }
    .upac-hero-wave { position: absolute; left: 0; right: 0; bottom: -1px; width: 100%; height: 70px; }
    .upac-hero-crumbs { display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 26px; padding: 7px 16px; border-radius: 30px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.1); font-size: 14px; color: rgba(255,255,255,.65); animation: upac-hero-in .8s cubic-bezier(.2,.8,.2,1) both; }
    .upac-hero-crumbs a { display: inline-flex; align-items: center; gap: 5px; color: rgba(255,255,255,.92); }
    .upac-hero-crumbs a:hover { color: var(--yellow); }
    .upac-hero-kicker { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--yellow); animation: upac-hero-in .8s cubic-bezier(.2,.8,.2,1) .08s both; }
    .upac-hero-kicker::before { content: ""; width: 34px; height: 2px; background: var(--yellow); }
    .upac-hero-title { max-width: 900px; margin: 16px 0 18px; color: #fff; font-size: clamp(36px, 5vw, 64px); line-height: 1.08; text-wrap: balance; animation: upac-hero-in .8s cubic-bezier(.2,.8,.2,1) .14s both; }
    .upac-hero-title em { font-style: italic; color: var(--yellow); }
    .upac-hero-subtitle { max-width: 680px; margin: 0; font-size: clamp(17px, 1.5vw, 20px); line-height: 1.6; color: rgba(255,255,255,.8); animation: upac-hero-in .8s cubic-bezier(.2,.8,.2,1) .2s both; }
    .upac-hero-extra { margin-top: 30px; animation: upac-hero-in .8s cubic-bezier(.2,.8,.2,1) .26s both; }
    @keyframes upac-hero-in { from { opacity: 0; transform: translateY(22px); } }
    @media (max-width: 767px) { .upac-hero { padding: 100px 0 110px; } }
    @media (prefers-reduced-motion: reduce) { .upac-hero *, .upac-hero-bg { animation: none !important; } }

    /* Éléments partagés par les pages de liste (blog, événements, communiqués) */
    .upac-hero-stats { display: flex; flex-wrap: wrap; gap: 10px; }
    .upac-hero-stats span { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 30px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); font-size: 14.5px; font-weight: 600; color: #fff; backdrop-filter: blur(6px); }
    .upac-hero-stats span strong { color: var(--yellow); font-size: 17px; }
    .upac-hero-stats i { color: var(--yellow); font-size: 17px; }

    .upac-list { --blue: var(--rs-theme-blue, #003A65); --yellow: var(--rs-theme-yellow, #FDC72F); --red: #d7141a; --navy: #001f38; --ink: var(--rs-title-tertiary, #051435); --cream: #F6F4EE; --muted: #5f6b7a; padding: 70px 0 110px; background: var(--cream); }
    .upac-list-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 40px; padding: 14px; border-radius: 24px; background: #fff; box-shadow: 0 20px 50px -36px rgba(0,31,56,.5); }
    .upac-list-search { position: relative; flex: 1 1 320px; max-width: 460px; }
    .upac-list-search i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--blue); font-size: 19px; pointer-events: none; }
    .upac-list-search input { width: 100%; height: 52px; padding: 0 44px 0 50px; border: 1.5px solid transparent; border-radius: 16px; background: var(--cream); font-size: 15.5px; color: var(--ink); transition: border-color .25s, background-color .25s, box-shadow .25s; }
    .upac-list-search input::-webkit-search-cancel-button { -webkit-appearance: none; display: none; }
    .upac-list-search input:focus { outline: none; background: #fff; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0,58,101,.1); }
    .upac-list-search button { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); display: inline-flex; width: 28px; height: 28px; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: rgba(0,58,101,.08); color: var(--blue); }
    .upac-list-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .upac-list-chips button { display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border: 1px solid rgba(0,31,56,.1); border-radius: 40px; background: #fff; font-size: 14.5px; font-weight: 600; color: var(--ink); transition: background-color .25s, color .25s, border-color .25s; }
    .upac-list-chips button span { display: inline-flex; min-width: 24px; height: 24px; padding: 0 6px; align-items: center; justify-content: center; border-radius: 20px; background: rgba(0,58,101,.08); font-size: 12px; font-weight: 700; }
    .upac-list-chips button:hover { border-color: var(--blue); }
    .upac-list-chips button.is-active { background: var(--blue); border-color: var(--blue); color: #fff; }
    .upac-list-chips button.is-active span { background: var(--yellow); color: var(--navy); }
    .upac-list-result { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin: -14px 0 26px; font-size: 15px; color: var(--muted); }
    .upac-list-result strong { color: var(--ink); }
    .upac-list-result button { border: 0; background: none; padding: 0; font-weight: 700; color: var(--blue); border-bottom: 2px solid var(--yellow); }
    .upac-list-loading { transition: opacity .2s; }
    .upac-list-loading.is-loading { opacity: .45; pointer-events: none; }
    .upac-list-enter { animation: upac-list-enter .6s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes upac-list-enter { from { opacity: 0; transform: translateY(18px); } }
    .upac-list-empty { padding: 70px 24px; border-radius: 28px; background: #fff; text-align: center; border: 1.5px dashed rgba(0,31,56,.14); }
    .upac-list-empty > i { display: inline-flex; width: 92px; height: 92px; align-items: center; justify-content: center; border-radius: 50%; background: var(--cream); color: var(--blue); font-size: 40px; margin-bottom: 20px; }
    .upac-list-empty h3 { margin: 0 0 8px; font-size: 24px; color: var(--ink); }
    .upac-list-empty p { max-width: 520px; margin: 0 auto; color: var(--muted); }
    .upac-list-empty .upac-list-btn { margin-top: 22px; }
    .upac-list-btn { display: inline-flex; align-items: center; gap: 9px; padding: 14px 24px; border: 0; border-radius: 50px; background: var(--blue); color: #fff; font-weight: 700; font-size: 15px; transition: background-color .3s, color .3s, transform .3s; }
    .upac-list-btn:hover { background: var(--yellow); color: var(--navy); transform: translateY(-2px); }
    .upac-list-btn.is-yellow { background: var(--yellow); color: var(--navy); }
    .upac-list-btn.is-yellow:hover { background: #fff; }

    /* Pagination (partials/upac-pagination) */
    .upac-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; margin-top: 50px; }
    .upac-pager-info { margin: 0; font-size: 14.5px; color: var(--muted); }
    .upac-pager-info strong { color: var(--ink); }
    .upac-pager ul { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
    .upac-pager button, .upac-pager span { display: inline-flex; min-width: 46px; height: 46px; padding: 0 14px; align-items: center; justify-content: center; gap: 4px; border: 1px solid rgba(0,31,56,.1); border-radius: 14px; background: #fff; color: var(--ink); font-weight: 700; font-size: 15px; transition: background-color .25s, color .25s, border-color .25s; }
    .upac-pager em { font-style: normal; }
    .upac-pager button:hover { border-color: var(--blue); color: var(--blue); }
    .upac-pager .is-active { background: var(--blue); border-color: var(--blue); color: #fff; }
    .upac-pager .is-disabled { opacity: .4; }
    .upac-pager .is-gap span { border: 0; background: none; min-width: 20px; padding: 0; }
    @media (max-width: 767px) {
        .upac-list { padding: 50px 0 80px; }
        .upac-list-toolbar { padding: 12px; border-radius: 20px; }
        .upac-list-search { max-width: none; }
        .upac-list-chips { flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; margin: 0 -12px; padding: 0 12px; }
        .upac-list-chips::-webkit-scrollbar { display: none; }
        .upac-list-chips button { flex: none; }
        .upac-pager { justify-content: center; }
        .upac-pager .is-number:not(:has(.is-active)), .upac-pager .is-gap { display: none; }
        .upac-pager em { display: none; }
    }
</style>
@endonce
