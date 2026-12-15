{{--
    Pages d'erreur UPAC (404, 403, 419, 429, 500, 503).
    Volontairement autonomes : ni base de données, ni menus dynamiques, ni Livewire,
    pour s'afficher même quand le site est en panne ou en maintenance.
--}}
@php
    $code = trim($__env->yieldContent('code'));
    $safeRoute = function (string $name, string $fallback = '/') {
        try { return route($name); } catch (\Throwable $e) { return url($fallback); }
    };
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="author" content="Christian Betoko">
    <meta name="designer" content="Christian Betoko">
    <meta name="web_author" content="Christian Betoko - contact@christianbetoko.dev - +243842090072 - https://www.christianbetoko.dev">
    <meta name="reply-to" content="contact@christianbetoko.dev">
    <link rel="author" href="/humans.txt">
    <meta name="theme-color" content="#001F38">
    <title>@yield('title') - U.PA.C</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bitter:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/remixicon.css') }}">
    @include('partials.upac-design')
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body { font-family: "Inter", system-ui, sans-serif; color: #fff; background: var(--upac-navy); -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }

        .upac-err { position: relative; display: flex; flex-direction: column; min-height: 100%; overflow: hidden; isolation: isolate; }
        .upac-err-bg { position: absolute; inset: -20px; z-index: -3; background: url('{{ asset('storage/pages/seed/facade-upac.jpg') }}') center / cover; animation: upac-hero-kenburns 22s ease-in-out infinite alternate; }
        .upac-err-shade { position: absolute; inset: 0; z-index: -2; background: radial-gradient(ellipse at 50% 0%, rgba(0, 58, 101, .5), transparent 65%), linear-gradient(180deg, rgba(0, 20, 45, .86), rgba(0, 31, 56, .96)); }
        .upac-err .upac-hero-ring { z-index: -1; }
        .upac-err .upac-hero-ring.is-2 { right: auto; top: auto; left: -180px; bottom: -220px; width: 520px; height: 520px; border-color: rgba(255, 255, 255, .04); }

        .upac-err-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; width: min(1180px, 100% - 40px); margin: 0 auto; padding: 26px 0; }
        .upac-err-brand { display: inline-flex; align-items: center; gap: 12px; }
        .upac-err-brand img { width: 48px; height: 48px; object-fit: contain; }
        .upac-err-brand strong { display: block; font-family: "Bitter", serif; font-size: 20px; letter-spacing: 2px; }
        .upac-err-brand small { display: block; margin-top: 2px; font-size: 10.5px; font-weight: 600; letter-spacing: 1.4px; text-transform: uppercase; color: rgba(255, 255, 255, .6); }
        .upac-err-top-link { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 40px; border: 1px solid rgba(255, 255, 255, .18); font-size: 14px; font-weight: 600; transition: background-color .3s, color .3s; }
        .upac-err-top-link:hover { background: #fff; color: var(--upac-blue); }

        .upac-err-main > div { width: 100%; }
        .upac-err-main { flex: 1; display: grid; place-items: center; width: min(820px, 100% - 40px); margin: 0 auto; padding: 30px 0 60px; text-align: center; }
        .upac-err-code { position: relative; display: inline-block; margin: 0 0 6px; font-family: "Bitter", serif; font-size: clamp(110px, 22vw, 230px); font-weight: 700; line-height: .9; letter-spacing: -4px; color: transparent; -webkit-text-stroke: 2px rgba(255, 255, 255, .55); background: linear-gradient(180deg, rgba(255, 255, 255, .16), rgba(255, 255, 255, 0) 80%); -webkit-background-clip: text; background-clip: text; animation: upac-hero-in .9s var(--upac-ease) both, upac-err-float 6s ease-in-out 1s infinite; }
        .upac-err-code span { color: var(--upac-yellow); -webkit-text-stroke: 0; -webkit-text-fill-color: var(--upac-yellow); text-shadow: 0 20px 60px rgba(253, 199, 47, .35); }
        @keyframes upac-err-float { 50% { transform: translateY(-10px); } }
        .upac-err .upac-hero-kicker { justify-content: center; }
        .upac-err .upac-hero-kicker::after { content: ""; width: 34px; height: 2px; background: var(--upac-yellow); }
        .upac-err .upac-hero-title { margin: 14px auto 16px; font-family: "Bitter", serif; font-size: clamp(30px, 4.4vw, 50px); }
        .upac-err .upac-hero-subtitle { margin: 0 auto; }

        .upac-err-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 34px; animation: upac-hero-in .8s var(--upac-ease) .26s both; }
        .upac-err-btn { display: inline-flex; align-items: center; gap: 9px; padding: 15px 26px; border: 0; border-radius: 50px; background: var(--upac-yellow); color: var(--upac-navy); font: 700 15px "Inter", sans-serif; cursor: pointer; box-shadow: 0 18px 34px -18px rgba(253, 199, 47, .8); transition: background-color .3s, color .3s, transform .3s; }
        .upac-err-btn:hover { background: #fff; transform: translateY(-2px); }
        .upac-err-btn.is-ghost { background: rgba(255, 255, 255, .08); color: #fff; border: 1px solid rgba(255, 255, 255, .22); box-shadow: none; backdrop-filter: blur(6px); }
        .upac-err-btn.is-ghost:hover { background: #fff; color: var(--upac-blue); }

        .upac-err-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; width: 100%; margin-top: 50px; animation: upac-hero-in .8s var(--upac-ease) .34s both; }
        .upac-err-links a { display: flex; align-items: center; gap: 12px; padding: 16px 18px; border-radius: 18px; background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .1); text-align: left; transition: background-color .3s, border-color .3s, transform .3s; }
        .upac-err-links a:hover { background: rgba(255, 255, 255, .12); border-color: rgba(253, 199, 47, .5); transform: translateY(-3px); }
        .upac-err-links i { display: inline-grid; place-items: center; flex: none; width: 40px; height: 40px; border-radius: 12px; background: rgba(253, 199, 47, .14); color: var(--upac-yellow); font-size: 19px; }
        .upac-err-links strong { display: block; font-size: 14.5px; }
        .upac-err-links small { display: block; margin-top: 2px; font-size: 12.5px; color: rgba(255, 255, 255, .6); }

        .upac-err-foot { width: min(1180px, 100% - 40px); margin: 0 auto; padding: 22px 0 28px; border-top: 1px solid rgba(255, 255, 255, .08); font-size: 13px; color: rgba(255, 255, 255, .5); text-align: center; }

        @media (max-width: 575px) {
            .upac-err-top-link span { display: none; }
            .upac-err-brand small { display: none; }
            .upac-err-btn { width: 100%; justify-content: center; }
            .upac-err-links { grid-template-columns: 1fr 1fr; }
        }
        @media (prefers-reduced-motion: reduce) { .upac-err *, .upac-err-bg { animation: none !important; } }
    </style>
</head>
<body>
    <div class="upac-err">
        <div class="upac-err-bg" aria-hidden="true"></div>
        <div class="upac-err-shade" aria-hidden="true"></div>
        <span class="upac-hero-ring" aria-hidden="true"></span>
        <span class="upac-hero-ring is-2" aria-hidden="true"></span>

        <header class="upac-err-top">
            <a class="upac-err-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="">
                <span><strong>U.PA.C</strong><small>Université Panafricaine du Congo</small></span>
            </a>
            <a class="upac-err-top-link" href="{{ $safeRoute('contact', '/contact') }}"><i class="ri-customer-service-2-line" aria-hidden="true"></i> <span>Besoin d'aide ?</span></a>
        </header>

        <main class="upac-err-main">
            <div>
                <p class="upac-err-code" aria-hidden="true">@yield('digits')</p>
                <span class="upac-hero-kicker">@yield('kicker')</span>
                <h1 class="upac-hero-title">@yield('heading')</h1>
                <p class="upac-hero-subtitle">@yield('message')</p>

                <div class="upac-err-actions">
                    @hasSection('actions')
                        @yield('actions')
                    @else
                        <a class="upac-err-btn" href="{{ url('/') }}"><i class="ri-home-5-line" aria-hidden="true"></i> Retour à l'accueil</a>
                        <button type="button" class="upac-err-btn is-ghost" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')"><i class="ri-arrow-left-line" aria-hidden="true"></i> Page précédente</button>
                    @endif
                </div>

                @unless(View::hasSection('no_links'))
                <nav class="upac-err-links" aria-label="Pages utiles">
                    <a href="{{ $safeRoute('admission', '/admission') }}"><i class="ri-graduation-cap-line" aria-hidden="true"></i><span><strong>Admission</strong><small>Déposer ma candidature</small></span></a>
                    <a href="{{ $safeRoute('blog', '/blog') }}"><i class="ri-newspaper-line" aria-hidden="true"></i><span><strong>Actualités</strong><small>La vie de l'université</small></span></a>
                    <a href="{{ $safeRoute('events', '/evenements') }}"><i class="ri-calendar-event-line" aria-hidden="true"></i><span><strong>Événements</strong><small>L'agenda du campus</small></span></a>
                    <a href="{{ $safeRoute('faq', '/faq') }}"><i class="ri-question-answer-line" aria-hidden="true"></i><span><strong>FAQ</strong><small>Vos questions fréquentes</small></span></a>
                </nav>
                @endunless
            </div>
        </main>

        <footer class="upac-err-foot">
            © {{ date('Y') }} Université Panafricaine du Congo · Élitisme · Innovation · Épanouissement
            @if($code !== '')<br><small>Code d'erreur {{ $code }}</small>@endif
        </footer>
    </div>
</body>
</html>
