<div>
@section('meta_tags')
    <meta name="description" content="{{ $page->meta_description ?: $page->subtitle }}">
    <meta property="og:title" content="{{ $page->title }} - U.PA.C">
    <meta property="og:description" content="{{ $page->meta_description ?: $page->subtitle }}">
    <meta property="og:image" content="{{ $page->heroUrl() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@php
    $outline = $page->outline();
    $img = fn (?string $path) => $path ? asset('storage/' . $path) : null;
@endphp

<main class="upac-pg">
    <!-- ============ EN-TÊTE ============ -->
    <section class="upac-pg-hero">
        <div class="upac-pg-hero-bg" style="background-image: url('{{ $page->heroUrl() }}')"></div>
        <div class="upac-pg-hero-shade"></div>
        <div class="container position-relative">
            <nav class="upac-pg-crumbs" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                @if($page->groupLabel())
                    <i class="ri-arrow-right-s-line"></i><span>{{ $page->groupLabel() }}</span>
                @endif
                <i class="ri-arrow-right-s-line"></i><span aria-current="page">{{ $page->title }}</span>
            </nav>
            @if($page->eyebrow)
                <span class="upac-pg-kicker upac-reveal">{{ $page->eyebrow }}</span>
            @endif
            <h1 class="upac-pg-title upac-reveal">{{ $page->title }}</h1>
            @if($page->subtitle)
                <p class="upac-pg-subtitle upac-reveal">{{ $page->subtitle }}</p>
            @endif
        </div>
        <svg class="upac-pg-hero-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80V40C240 0 480 0 720 30s480 50 720 10v40z"/></svg>
    </section>

    @if(count($outline) >= 3)
    <!-- ============ SOMMAIRE ============ -->
    <nav class="upac-pg-outline" aria-label="Sommaire de la page">
        <div class="container">
            <div class="upac-pg-outline-inner">
                <span class="upac-pg-outline-label"><i class="ri-list-unordered"></i> Sommaire</span>
                @foreach($outline as $item)
                    <a href="#{{ $item['id'] }}" data-spy="{{ $item['id'] }}">{{ \Illuminate\Support\Str::limit($item['title'], 40) }}</a>
                @endforeach
            </div>
        </div>
    </nav>
    @endif

    <!-- ============ BLOCS ============ -->
    @forelse($page->blocks() as $index => $block)
        @php($data = $block['data'])
        @php($bg = $data['background'] ?? 'white')
        <section id="section-{{ $index + 1 }}" class="upac-pg-block upac-pg-b-{{ $block['type'] }} is-{{ $bg }}">
            @includeIf('livewire.pages.blocks.' . $block['type'], ['data' => $data, 'img' => $img, 'index' => $index])
        </section>
    @empty
        <section class="upac-pg-block">
            <div class="container text-center py-5">
                <i class="ri-draft-line" style="font-size: 48px; color: var(--rs-theme-blue)"></i>
                <p class="mt-3">Le contenu de cette page sera bientôt disponible.</p>
            </div>
        </section>
    @endforelse

    @if($siblings->isNotEmpty())
    <!-- ============ DANS LA MÊME RUBRIQUE ============ -->
    <section class="upac-pg-block upac-pg-siblings is-light">
        <div class="container">
            <span class="upac-pg-eyebrow">{{ $page->groupLabel() }}</span>
            <h2 class="upac-pg-h2">À découvrir aussi</h2>
            <div class="upac-pg-siblings-grid">
                @foreach($siblings as $sibling)
                <a href="{{ route('page', $sibling->slug) }}" class="upac-pg-sibling upac-reveal" style="--d: {{ $loop->index * 70 }}ms">
                    <span class="upac-pg-sibling-img" style="background-image: url('{{ $sibling->heroUrl() }}')"></span>
                    <span class="upac-pg-sibling-title">{{ $sibling->title }}</span>
                    <i class="ri-arrow-right-up-line"></i>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</main>

<style>
    .upac-pg, .upac-pg-member-modal, .upac-pg-lightbox { --blue: var(--rs-theme-blue, #003A65); --yellow: var(--rs-theme-yellow, #FDC72F); --red: #d7141a; --ink: var(--rs-title-tertiary, #051435); --cream: var(--rs-bg-primary, #F6F4EE); --muted: var(--rs-text-secondary, #656565); }
    .upac-pg { overflow-x: clip; }
    .upac-pg section[id] { scroll-margin-top: 150px; }
    .upac-reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms), transform .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms); }
    .upac-reveal.is-visible { opacity: 1; transform: none; }

    /* En-tête */
    .upac-pg-hero { position: relative; overflow: hidden; padding: 190px 0 150px; color: #fff; background: #001f38; }
    .upac-pg-hero-bg { position: absolute; inset: -20px; background-size: cover; background-position: center; animation: upac-pg-kenburns 18s ease-in-out infinite alternate; }
    @keyframes upac-pg-kenburns { from { transform: scale(1); } to { transform: scale(1.08) translate(-1%, -1%); } }
    .upac-pg-hero-shade { position: absolute; inset: 0; background: linear-gradient(100deg, rgba(0, 20, 45, .94) 0%, rgba(0, 40, 85, .82) 45%, rgba(0, 58, 101, .45) 100%); }
    .upac-pg-hero-wave { position: absolute; left: 0; right: 0; bottom: -1px; width: 100%; height: 70px; fill: #fff; }
    .upac-pg-crumbs { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 26px; font-size: 14px; color: rgba(255,255,255,.65); }
    .upac-pg-crumbs a { color: rgba(255,255,255,.9); }
    .upac-pg-crumbs a:hover { color: var(--yellow); }
    .upac-pg-kicker { display: inline-flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--yellow); }
    .upac-pg-kicker::before { content: ""; width: 34px; height: 2px; background: var(--yellow); }
    .upac-pg-title { max-width: 900px; margin: 16px 0 18px; color: #fff; font-size: clamp(36px, 5vw, 64px); line-height: 1.08; text-wrap: balance; }
    .upac-pg-subtitle { max-width: 720px; font-size: clamp(17px, 1.5vw, 20px); line-height: 1.6; color: rgba(255,255,255,.82); }

    /* Sommaire */
    .upac-pg-outline { position: sticky; top: var(--upac-header-offset, 0px); z-index: 50; background: rgba(255,255,255,.94); backdrop-filter: blur(12px); border-bottom: 1px solid var(--rs-border-primary, #eee); transition: top .3s; }
    .upac-pg-outline-inner { display: flex; align-items: center; gap: 4px; overflow-x: auto; scrollbar-width: none; }
    .upac-pg-outline-inner::-webkit-scrollbar { display: none; }
    .upac-pg-outline-label { flex: none; display: inline-flex; align-items: center; gap: 6px; padding-right: 14px; margin-right: 6px; border-right: 1px solid #e5e5e5; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); }
    .upac-pg-outline a { position: relative; flex: none; padding: 18px 14px; font-weight: 600; font-size: 14.5px; color: var(--ink); white-space: nowrap; }
    .upac-pg-outline a::after { content: ""; position: absolute; left: 14px; right: 14px; bottom: 0; height: 3px; border-radius: 3px 3px 0 0; background: var(--blue); transform: scaleX(0); transition: transform .35s; }
    .upac-pg-outline a.is-active { color: var(--blue); }
    .upac-pg-outline a.is-active::after { transform: scaleX(1); }

    /* Blocs : structure commune */
    .upac-pg-block { position: relative; padding: 100px 0; }
    .upac-pg-block.is-light { background: var(--cream); }
    .upac-pg-block.is-dark { background: linear-gradient(160deg, #001f38, #003A65); color: rgba(255,255,255,.85); }
    .upac-pg-block.is-dark h2, .upac-pg-block.is-dark h3, .upac-pg-block.is-dark h4 { color: #fff; }
    .upac-pg-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--blue); }
    .upac-pg-eyebrow::before { content: ""; width: 26px; height: 2px; background: var(--yellow); }
    .is-dark .upac-pg-eyebrow { color: var(--yellow); }
    .upac-pg-h2 { font-size: clamp(28px, 3.2vw, 42px); line-height: 1.18; margin: 12px 0 18px; text-wrap: balance; }
    .upac-pg-intro { max-width: 760px; font-size: 17px; line-height: 1.7; margin-bottom: 40px; }
    .upac-pg-head-center { text-align: center; }
    .upac-pg-head-center .upac-pg-intro { margin-left: auto; margin-right: auto; }
    .upac-pg-rich p, .upac-pg-rich li { font-size: 16.5px; line-height: 1.8; }
    .upac-pg-rich h2, .upac-pg-rich h3 { font-size: 22px; margin: 28px 0 10px; }
    .upac-pg-rich ul { padding-left: 0; list-style: none; }
    .upac-pg-rich ul li { position: relative; padding-left: 28px; margin-bottom: 10px; }
    .upac-pg-rich ul li::before { content: "\eb7b"; font-family: remixicon; position: absolute; left: 0; top: 1px; color: var(--blue); font-size: 18px; }
    .is-dark .upac-pg-rich ul li::before { color: var(--yellow); }
    .upac-pg-rich strong { color: var(--ink); }
    .is-dark .upac-pg-rich strong { color: #fff; }
    .upac-pg-rich blockquote { margin: 24px 0; padding: 18px 24px; border-left: 4px solid var(--yellow); background: rgba(0,58,101,.05); font-family: var(--rs-ff-title); font-style: italic; font-size: 19px; }

    /* Texte & image */
    .upac-pg-figure { position: relative; margin: 0; isolation: isolate; }
    .upac-pg-figure img { width: 100%; border-radius: 22px; box-shadow: 0 40px 70px -40px rgba(0, 30, 60, .6); }
    .upac-pg-figure::before { content: ""; position: absolute; inset: 22px -22px -22px 22px; border-radius: 22px; border: 2px solid var(--yellow); z-index: -1; }
    .upac-pg-b-text .is-left .upac-pg-figure::before { inset: 22px 22px -22px -22px; }
    .upac-pg-figure figcaption { margin-top: 14px; font-size: 14px; color: var(--muted); font-style: italic; }
    .is-dark .upac-pg-figure figcaption { color: rgba(255,255,255,.65); }

    /* Mot d'un responsable */
    .upac-pg-portrait { position: relative; isolation: isolate; }
    @media (min-width: 992px) { .upac-pg-sticky { position: sticky; top: 150px; } }
    .upac-pg-portrait img { width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: top; border-radius: 26px; }
    .upac-pg-portrait::after { content: ""; position: absolute; inset: auto -18px -18px auto; width: 45%; height: 45%; border-radius: 26px; background: var(--red); z-index: -1; }
    .upac-pg-portrait-card { position: absolute; left: 20px; right: 20px; bottom: 20px; padding: 18px 22px; border-radius: 18px; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); box-shadow: 0 20px 40px -20px rgba(0,0,0,.5); }
    .upac-pg-portrait-card strong { display: block; font-family: var(--rs-ff-title); font-size: 19px; color: var(--ink); line-height: 1.3; }
    .upac-pg-portrait-card span { display: block; margin-top: 4px; font-size: 14px; font-weight: 600; color: var(--red); }
    .upac-pg-pullquote { position: relative; margin: 6px 0 28px; padding-left: 64px; font-family: var(--rs-ff-title); font-size: clamp(21px, 2vw, 27px); line-height: 1.4; font-style: italic; color: var(--blue); }
    .upac-pg-pullquote::before { content: "\201C"; position: absolute; left: 0; top: -22px; font-size: 110px; line-height: 1; color: var(--yellow); font-style: normal; }
    .is-dark .upac-pg-pullquote { color: #fff; }

    /* Citation */
    .upac-pg-quote-box { position: relative; max-width: 980px; margin: 0 auto; text-align: center; }
    .upac-pg-quote-box i.ri-double-quotes-l { font-size: 64px; color: var(--yellow); }
    .upac-pg-quote-box blockquote { margin: 10px 0 30px; font-family: var(--rs-ff-title); font-size: clamp(23px, 2.6vw, 34px); line-height: 1.45; font-style: italic; color: var(--ink); }
    .is-dark .upac-pg-quote-box blockquote { color: #fff; }
    .upac-pg-quote-author { display: inline-flex; align-items: center; gap: 14px; text-align: left; }
    .upac-pg-quote-author img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; object-position: top; border: 3px solid var(--yellow); }
    .upac-pg-quote-author strong { display: block; font-size: 17px; color: var(--ink); }
    .is-dark .upac-pg-quote-author strong { color: #fff; }
    .upac-pg-quote-author span { font-size: 14px; color: var(--muted); }
    .is-dark .upac-pg-quote-author span { color: var(--yellow); }

    /* Cartes */
    .upac-pg-cards { display: grid; grid-template-columns: repeat(var(--cols, 3), 1fr); gap: 22px; }
    @media (max-width: 991px) { .upac-pg-cards { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575px) { .upac-pg-cards { grid-template-columns: 1fr; } }
    .upac-pg-card { position: relative; height: 100%; padding: 32px 28px; border-radius: 20px; background: #fff; border: 1px solid rgba(0,0,0,.06); overflow: hidden; transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s, border-color .4s; }
    .is-white .upac-pg-card { background: var(--cream); border-color: transparent; }
    .is-dark .upac-pg-card { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.12); }
    .upac-pg-card:hover { transform: translateY(-6px); box-shadow: 0 26px 50px -30px rgba(0,58,101,.55); border-color: rgba(0,58,101,.25); }
    .is-dark .upac-pg-card:hover { border-color: var(--yellow); }
    .upac-pg-card h3 { font-size: 19px; margin-bottom: 10px; }
    .upac-pg-card p { margin: 0; font-size: 15.5px; line-height: 1.65; }
    .upac-pg-card-icon { display: inline-flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 16px; background: var(--blue); color: var(--yellow); font-size: 26px; margin-bottom: 20px; transition: transform .4s; }
    .upac-pg-card:hover .upac-pg-card-icon { transform: rotate(-8deg) scale(1.05); }
    .upac-pg-card-num { display: block; font-family: var(--rs-ff-title); font-size: 52px; font-weight: 700; line-height: 1; color: transparent; -webkit-text-stroke: 1.5px var(--blue); margin-bottom: 16px; }
    .is-dark .upac-pg-card-num { -webkit-text-stroke-color: var(--yellow); }
    .upac-pg-card-swatch { display: block; width: 100%; height: 90px; border-radius: 14px; margin-bottom: 20px; box-shadow: inset 0 0 0 1px rgba(0,0,0,.08); }

    /* Équipe */
    .upac-pg-people { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 26px; }
    .upac-pg-person { text-align: center; }
    .upac-pg-person-photo { position: relative; overflow: hidden; border-radius: 22px; aspect-ratio: 1 / 1.08; background: linear-gradient(135deg, var(--blue), #0b5a94); margin-bottom: 16px; }
    .upac-pg-person-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
    .upac-pg-person:hover .upac-pg-person-photo img { transform: scale(1.06); }
    .upac-pg-person-photo::after { content: ""; position: absolute; inset: auto 0 0 0; height: 5px; background: linear-gradient(90deg, var(--blue) 0 33%, var(--yellow) 33% 66%, var(--red) 66%); transform: scaleX(0); transform-origin: left; transition: transform .5s; }
    .upac-pg-person:hover .upac-pg-person-photo::after { transform: scaleX(1); }
    .upac-pg-person-initials { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: var(--rs-ff-title); font-size: 54px; color: rgba(255,255,255,.85); }
    .upac-pg-person h3 { font-size: 18px; margin-bottom: 4px; }
    .upac-pg-person p { margin: 0; font-size: 14.5px; color: var(--muted); }
    .is-dark .upac-pg-person p { color: rgba(255,255,255,.7); }
    .upac-pg-person-group { display: inline-block; margin-top: 8px; padding: 3px 12px; border-radius: 20px; background: rgba(215, 20, 26, .08); color: var(--red); font-size: 12.5px; font-weight: 700; }
    .is-dark .upac-pg-person-group { background: rgba(253,199,47,.15); color: var(--yellow); }

    /* Témoignages */
    .upac-pg-testimonials { display: grid; gap: 30px; }
    .upac-pg-testimonial { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start; padding: 40px; border-radius: 28px; background: #fff; box-shadow: 0 30px 60px -45px rgba(0,30,60,.6); }
    .is-white .upac-pg-testimonial { background: var(--cream); box-shadow: none; }
    .upac-pg-testimonial:nth-child(even) { grid-template-columns: 1fr 300px; }
    .upac-pg-testimonial:nth-child(even) .upac-pg-testimonial-photo { order: 2; }
    @media (max-width: 991px) { .upac-pg-testimonial, .upac-pg-testimonial:nth-child(even) { grid-template-columns: 1fr; padding: 26px; } .upac-pg-testimonial:nth-child(even) .upac-pg-testimonial-photo { order: 0; } }
    .upac-pg-testimonial-photo img { width: 100%; aspect-ratio: 1 / 1.1; object-fit: cover; object-position: top; border-radius: 20px; }
    .upac-pg-testimonial-who strong { display: block; margin-top: 14px; font-family: var(--rs-ff-title); font-size: 19px; color: var(--ink); }
    .upac-pg-testimonial-who span { display: block; font-size: 14px; color: var(--muted); }
    .upac-pg-flag { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; padding: 4px 12px; border-radius: 20px; background: var(--blue); color: #fff; font-size: 12.5px; font-weight: 700; }
    .upac-pg-testimonial h3 { position: relative; font-size: clamp(22px, 2.2vw, 28px); margin-bottom: 16px; }
    .upac-pg-testimonial-text { font-size: 16px; line-height: 1.8; }
    .upac-pg-testimonial-text.is-clamped { display: -webkit-box; -webkit-line-clamp: 9; -webkit-box-orient: vertical; overflow: hidden; }
    .upac-pg-readmore { margin-top: 10px; padding: 0; border: 0; background: none; font-weight: 700; color: var(--blue); }
    .upac-pg-portraits { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 22px; margin-top: 30px; }
    .upac-pg-portrait-mini { display: flex; gap: 14px; align-items: center; padding: 14px; border-radius: 18px; background: #fff; border: 1px solid rgba(0,0,0,.06); transition: transform .3s, box-shadow .3s; }
    .is-white .upac-pg-portrait-mini { background: var(--cream); border: 0; }
    .upac-pg-portrait-mini:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -26px rgba(0,58,101,.6); }
    .upac-pg-portrait-mini img { flex: none; width: 74px; height: 74px; border-radius: 50%; object-fit: cover; object-position: top; border: 3px solid var(--yellow); }
    .upac-pg-portrait-initials { flex: none; width: 74px; height: 74px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--blue); color: var(--yellow); font-family: var(--rs-ff-title); font-size: 24px; border: 3px solid var(--yellow); }
    .upac-pg-portrait-mini strong { display: block; font-size: 15.5px; color: var(--ink); line-height: 1.3; }
    .upac-pg-portrait-mini span { display: block; margin-top: 3px; font-size: 13px; color: var(--muted); line-height: 1.4; }

    /* Fiche d'un membre (sous le portrait, bloc portrait, fenêtre de l'équipe) */
    .upac-pg-facts { margin-top: 22px; padding: 22px 24px; border-radius: 22px; background: #fff; border: 1px solid rgba(0, 31, 56, .07); box-shadow: 0 24px 50px -36px rgba(0, 31, 56, .55); }
    .is-white .upac-pg-facts.is-under-portrait { background: var(--cream); border: 0; box-shadow: none; }
    .upac-pg-profile .upac-pg-facts { margin-top: 18px; padding: 0; border: 0; background: none; box-shadow: none; }
    .upac-pg-facts-list { display: grid; gap: 12px; margin: 0; padding: 0; list-style: none; }
    .upac-pg-facts-list li { display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 600; color: var(--ink); line-height: 1.35; }
    .upac-pg-facts-list i { flex: none; display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border-radius: 12px; background: rgba(0, 58, 101, .08); color: var(--blue); font-size: 18px; }
    .upac-pg-facts-list small { display: block; font-size: 11.5px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); }
    .upac-pg-facts-headline { position: relative; margin: 18px 0 0; padding-left: 16px; border-left: 3px solid var(--yellow); font-family: var(--rs-ff-title); font-size: 17px; font-style: italic; line-height: 1.5; color: var(--blue); }
    .upac-pg-facts-bio { margin-top: 14px; }
    .upac-pg-facts-bio-text { font-size: 15px; line-height: 1.75; color: var(--muted); white-space: pre-line; overflow-wrap: anywhere; }
    .upac-pg-facts-bio[x-data] .upac-pg-facts-bio-text { max-height: 8.8em; overflow: hidden; -webkit-mask-image: linear-gradient(#000 60%, transparent); mask-image: linear-gradient(#000 60%, transparent); }
    .upac-pg-facts-bio.is-open .upac-pg-facts-bio-text { max-height: none; -webkit-mask-image: none; mask-image: none; }
    .upac-pg-facts-more { margin-top: 6px; padding: 0; border: 0; background: none; font-size: 14px; font-weight: 700; color: var(--red); }
    .is-dark .upac-pg-facts-list li, .is-dark .upac-pg-profile-name { color: #fff; }
    .is-dark .upac-pg-facts-bio-text { color: rgba(255,255,255,.75); }

    /* Signature d'un message */
    .upac-pg-signature { display: flex; align-items: center; gap: 16px; margin-top: 34px; padding-top: 26px; border-top: 1px dashed rgba(0, 31, 56, .18); }
    .upac-pg-signature img { flex: none; width: 66px; height: 66px; border-radius: 50%; object-fit: cover; object-position: top; border: 3px solid var(--yellow); }
    .upac-pg-signature .upac-pg-portrait-initials { width: 66px; height: 66px; font-size: 22px; }
    .upac-pg-signature strong { display: block; font-family: var(--rs-ff-title); font-size: 19px; color: var(--ink); line-height: 1.3; }
    .upac-pg-signature span { display: block; margin-top: 3px; font-size: 14px; font-weight: 600; color: var(--red); }
    .is-dark .upac-pg-signature strong { color: #fff; }

    /* Bloc « Portrait d'un membre » */
    .upac-pg-profile { display: grid; grid-template-columns: minmax(260px, 400px) 1fr; gap: clamp(28px, 4vw, 60px); align-items: center; padding: clamp(22px, 3vw, 36px); border-radius: 30px; background: #fff; box-shadow: 0 40px 80px -50px rgba(0, 31, 56, .55); }
    .is-white .upac-pg-profile { background: var(--cream); box-shadow: none; }
    .is-dark .upac-pg-profile { background: rgba(255,255,255,.05); box-shadow: none; }
    .upac-pg-profile.is-right .upac-pg-profile-photo { order: 2; }
    .upac-pg-profile-photo { position: relative; overflow: hidden; border-radius: 24px; aspect-ratio: 4 / 5; background: linear-gradient(135deg, var(--blue), #0b5a94); }
    .upac-pg-profile-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .upac-pg-profile-tag { position: absolute; left: 16px; top: 16px; padding: 5px 12px; border-radius: 20px; background: var(--yellow); color: var(--ink); font-size: 12px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
    .upac-pg-profile-name { margin: 0; font-size: clamp(24px, 2.4vw, 32px); color: var(--ink); }
    .upac-pg-profile-role { margin: 6px 0 0; font-size: 15.5px; font-weight: 700; color: var(--red); }
    .upac-pg-profile .upac-pg-rich { margin-top: 18px; }
    @media (max-width: 767px) { .upac-pg-profile { grid-template-columns: 1fr; } .upac-pg-profile.is-right .upac-pg-profile-photo { order: 0; } .upac-pg-profile-photo { max-height: 420px; } }

    /* Équipe : cartes cliquables + fenêtre « fiche » */
    .upac-pg-person.is-clickable { cursor: pointer; }
    .upac-pg-person.is-clickable:focus-visible { outline: 3px solid var(--yellow); outline-offset: 6px; border-radius: 22px; }
    .upac-pg-person-more { position: absolute; left: 50%; bottom: 16px; display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; background: rgba(255,255,255,.95); color: var(--blue); font-size: 13px; font-weight: 700; white-space: nowrap; opacity: 0; transform: translate(-50%, 8px); transition: opacity .3s, transform .3s; }
    .upac-pg-person.is-clickable:hover .upac-pg-person-more, .upac-pg-person.is-clickable:focus-visible .upac-pg-person-more { opacity: 1; transform: translate(-50%, 0); }
    @media (hover: none) { .upac-pg-person-more { opacity: 1; transform: translate(-50%, 0); } }
    .upac-pg-person-headline { margin-top: 10px !important; font-size: 14px !important; font-style: italic; line-height: 1.5; }
    .upac-pg-member-modal { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 20px; background: rgba(0, 10, 25, .75); backdrop-filter: blur(4px); }
    .upac-pg-member-modal-card { position: relative; display: grid; grid-template-columns: 300px 1fr; width: min(860px, 100%); max-height: calc(100vh - 40px); overflow: auto; border-radius: 28px; background: #fff; box-shadow: 0 40px 90px -30px rgba(0,0,0,.6); }
    .upac-pg-member-modal-photo { position: relative; min-height: 340px; background: linear-gradient(135deg, var(--blue), #0b5a94); }
    .upac-pg-member-modal-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .upac-pg-member-modal-body { padding: 34px 34px 30px; }
    .upac-pg-member-modal-body h3 { margin: 0 40px 0 0; font-size: 26px; color: var(--ink); }
    .upac-pg-member-modal-body .upac-pg-facts-list { margin-top: 20px; }
    .upac-pg-member-modal-body .upac-pg-facts-bio-text { margin-top: 14px; }
    .upac-pg-member-modal-close { position: absolute; top: 14px; right: 14px; z-index: 2; width: 42px; height: 42px; border: 0; border-radius: 50%; background: var(--cream); color: var(--ink); font-size: 22px; }
    .upac-pg-member-modal-close:hover { background: var(--yellow); }
    @media (max-width: 767px) { .upac-pg-member-modal-card { grid-template-columns: 1fr; } .upac-pg-member-modal-photo { min-height: 0; aspect-ratio: 4 / 3; } .upac-pg-member-modal-body { padding: 24px; } }

    /* Galerie */
    .upac-pg-gallery { display: grid; grid-template-columns: repeat(6, 1fr); grid-auto-rows: 230px; gap: 16px; }
    .upac-pg-shot { position: relative; grid-column: span 2; overflow: hidden; border-radius: 20px; cursor: zoom-in; background: #001f38; border: 0; padding: 0; text-align: left; }
    .upac-pg-shot:nth-child(5n+1) { grid-column: span 4; grid-row: span 2; }
    .upac-pg-shot:nth-child(5n+4) { grid-column: span 3; }
    .upac-pg-shot:nth-child(5n+5) { grid-column: span 3; }
    @media (max-width: 767px) { .upac-pg-gallery { grid-template-columns: 1fr 1fr; grid-auto-rows: 170px; } .upac-pg-shot, .upac-pg-shot:nth-child(n) { grid-column: span 1; grid-row: span 1; } .upac-pg-shot:nth-child(3n+1) { grid-column: span 2; } }
    .upac-pg-shot img { width: 100%; height: 100%; object-fit: cover; transition: transform .7s cubic-bezier(.2,.8,.2,1); }
    .upac-pg-shot:hover img { transform: scale(1.06); }
    .upac-pg-shot figcaption { position: absolute; inset: auto 0 0 0; padding: 40px 20px 16px; background: linear-gradient(transparent, rgba(0, 15, 35, .88)); color: #fff; }
    .upac-pg-shot figcaption strong { display: block; font-size: 15.5px; line-height: 1.35; }
    .upac-pg-shot figcaption span { display: block; font-size: 13px; color: var(--yellow); }
    .upac-pg-lightbox { position: fixed; inset: 0; z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px; background: rgba(0, 10, 25, .92); }
    .upac-pg-lightbox img { max-width: 100%; max-height: 78vh; border-radius: 14px; }
    .upac-pg-lightbox p { margin-top: 16px; color: #fff; text-align: center; }
    .upac-pg-lightbox p span { display: block; color: var(--yellow); font-size: 14px; }
    .upac-pg-lightbox button { position: absolute; border: 0; background: rgba(255,255,255,.12); color: #fff; width: 50px; height: 50px; border-radius: 50%; font-size: 24px; }
    .upac-pg-lightbox button:hover { background: var(--yellow); color: var(--ink); }
    .upac-pg-lightbox .is-close { top: 20px; right: 20px; }
    .upac-pg-lightbox .is-prev { left: 20px; top: 50%; }
    .upac-pg-lightbox .is-next { right: 20px; top: 50%; }

    /* Chronologie */
    .upac-pg-timeline { position: relative; max-width: 980px; margin: 0 auto; padding: 10px 0; }
    .upac-pg-timeline::before { content: ""; position: absolute; top: 0; bottom: 0; left: 50%; width: 3px; margin-left: -1.5px; background: linear-gradient(var(--blue), var(--yellow)); border-radius: 3px; }
    .upac-pg-step { position: relative; width: 50%; padding: 0 50px 46px 0; text-align: right; }
    .upac-pg-step:nth-child(even) { margin-left: 50%; padding: 0 0 46px 50px; text-align: left; }
    .upac-pg-step::before { content: ""; position: absolute; top: 6px; right: -11px; width: 22px; height: 22px; border-radius: 50%; background: var(--yellow); border: 5px solid var(--blue); }
    .upac-pg-step:nth-child(even)::before { right: auto; left: -11px; }
    .upac-pg-step-date { display: inline-block; padding: 5px 14px; border-radius: 20px; background: var(--blue); color: #fff; font-weight: 700; font-size: 14px; margin-bottom: 10px; }
    .is-dark .upac-pg-step-date { background: var(--yellow); color: var(--ink); }
    .upac-pg-step h3 { font-size: 20px; margin-bottom: 8px; }
    .upac-pg-step p { margin: 0; line-height: 1.7; }
    @media (max-width: 767px) { .upac-pg-timeline::before { left: 10px; } .upac-pg-step, .upac-pg-step:nth-child(even) { width: 100%; margin: 0; padding: 0 0 36px 44px; text-align: left; } .upac-pg-step::before, .upac-pg-step:nth-child(even)::before { left: 0; right: auto; } }

    /* Chiffres */
    .upac-pg-b-stats { padding: 70px 0; background: linear-gradient(120deg, #001f38, #003A65 60%, #0b5a94); }
    .upac-pg-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
    .upac-pg-stat { padding: 10px 24px; border-left: 1px solid rgba(255,255,255,.15); }
    .upac-pg-stat:first-child { border-left: 0; }
    .upac-pg-stat strong { display: block; font-family: var(--rs-ff-title); font-size: clamp(40px, 4.4vw, 60px); line-height: 1; color: #fff; font-variant-numeric: tabular-nums; }
    .upac-pg-stat strong small { color: var(--yellow); font-size: .6em; }
    .upac-pg-stat span { display: block; margin-top: 10px; color: rgba(255,255,255,.75); }
    @media (max-width: 575px) { .upac-pg-stat { border-left: 0; border-top: 1px solid rgba(255,255,255,.15); padding: 20px 0; } .upac-pg-stat:first-child { border-top: 0; } }

    /* Appel à l'action */
    .upac-pg-cta-box { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 30px; flex-wrap: wrap; padding: 60px; border-radius: 30px; color: #fff; background: linear-gradient(120deg, #001f38, #003A65 60%, #0b5a94); }
    .upac-pg-cta-box.has-image { background-size: cover; background-position: center; }
    .upac-pg-cta-box.has-image::before { content: ""; position: absolute; inset: 0; background: linear-gradient(100deg, rgba(0, 20, 45, .95), rgba(0, 58, 101, .7)); }
    .upac-pg-cta-box > * { position: relative; }
    .upac-pg-cta-box h2 { color: #fff; font-size: clamp(26px, 2.8vw, 38px); margin-bottom: 10px; }
    .upac-pg-cta-box p { margin: 0; color: rgba(255,255,255,.82); max-width: 620px; }
    @media (max-width: 575px) { .upac-pg-cta-box { padding: 36px 24px; } }

    /* Dans la même rubrique */
    .upac-pg-siblings-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; margin-top: 20px; }
    .upac-pg-sibling { position: relative; display: flex; align-items: flex-end; min-height: 160px; padding: 22px; border-radius: 20px; overflow: hidden; color: #fff; }
    .upac-pg-sibling-img { position: absolute; inset: 0; background-size: cover; background-position: center; transition: transform .6s; }
    .upac-pg-sibling::before { content: ""; position: absolute; inset: 0; z-index: 1; background: linear-gradient(transparent 20%, rgba(0, 20, 45, .9)); }
    .upac-pg-sibling:hover .upac-pg-sibling-img { transform: scale(1.08); }
    .upac-pg-sibling-title { position: relative; z-index: 2; font-family: var(--rs-ff-title); font-size: 20px; font-weight: 600; }
    .upac-pg-sibling i { position: absolute; z-index: 2; top: 16px; right: 16px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--yellow); color: var(--ink); transition: transform .3s; }
    .upac-pg-sibling:hover { color: #fff; }
    .upac-pg-sibling:hover i { transform: rotate(45deg); }

    @media (max-width: 767px) { .upac-pg-block { padding: 70px 0; } .upac-pg-hero { padding: 150px 0 110px; } }
    [x-cloak] { display: none !important; }
    @media (prefers-reduced-motion: reduce) { .upac-reveal { opacity: 1; transform: none; transition: none; } .upac-pg-hero-bg { animation: none; } }
</style>

<script>
    (() => {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const root = document.querySelector('.upac-pg');

        // Apparition au défilement + compteurs
        const animateCount = (el) => {
            const target = parseFloat(el.dataset.count);
            if (reduced || !target) { el.textContent = el.dataset.count; return; }
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / 1400);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step); else el.textContent = el.dataset.count;
            };
            requestAnimationFrame(step);
        };
        const reveal = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                entry.target.querySelectorAll('[data-count]').forEach(animateCount);
                reveal.unobserve(entry.target);
            });
        }, { threshold: 0.12 });
        root.querySelectorAll('.upac-reveal').forEach((el) => reveal.observe(el));

        // Sommaire collé sous l'en-tête fixe du site + section active
        const header = document.getElementById('rs-sticky-header');
        const syncOffset = () => {
            const fixed = header && getComputedStyle(header).position === 'fixed';
            root.style.setProperty('--upac-header-offset', (fixed ? Math.max(0, Math.round(header.getBoundingClientRect().bottom)) : 0) + 'px');
        };
        let ticking = false;
        window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(() => { syncOffset(); ticking = false; }); } }, { passive: true });
        window.addEventListener('resize', syncOffset);
        syncOffset();

        const links = root.querySelectorAll('.upac-pg-outline [data-spy]');
        const spy = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((a) => a.classList.toggle('is-active', a.dataset.spy === entry.target.id));
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        links.forEach((a) => { const s = document.getElementById(a.dataset.spy); s && spy.observe(s); });
    })();
</script>
</div>
