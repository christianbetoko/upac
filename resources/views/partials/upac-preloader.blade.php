{{--
    Écran de chargement UPAC.
    - Progression réelle : structure de la page, images, puis chargement complet.
    - Première visite de la session : intro complète. Pages suivantes : version express.
    - Sortie en rideau (bleu nuit puis jaune) qui dévoile la page.
    - Sans JavaScript ou avec « réduire les animations » : simple et discret.
--}}
<style>
    html.upac-pl-lock, html.upac-pl-lock body { overflow: hidden !important; }
    /* Les entêtes attendent la levée du rideau pour jouer leur apparition */
    html.upac-pl-lock .upac-hero *, html.upac-pl-lock .upac-hs * { animation-play-state: paused !important; }

    .upac-pl { position: fixed; inset: 0; z-index: 10050; pointer-events: auto; }
    .upac-pl.is-gone { display: none; }
    .upac-pl-layer, .upac-pl-panel { position: absolute; inset: 0; will-change: transform; }
    .upac-pl-layer { background: var(--upac-yellow, #FDC72F); }
    .upac-pl-panel { display: grid; place-items: center; overflow: hidden; color: #fff; background: radial-gradient(900px 520px at 50% 38%, rgba(11, 90, 148, .55), transparent 70%), radial-gradient(600px 400px at 85% 100%, rgba(253, 199, 47, .1), transparent 70%), linear-gradient(180deg, #00172b 0%, var(--upac-navy, #001F38) 55%, #001426 100%); }

    /* Décor : trame légère et anneaux qui tournent */
    .upac-pl-grid { position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse at 50% 42%, #000 0%, transparent 62%); -webkit-mask-image: radial-gradient(ellipse at 50% 42%, #000 0%, transparent 62%); }
    .upac-pl-halo { position: absolute; left: 50%; top: 42%; width: 620px; height: 620px; margin: -310px 0 0 -310px; border-radius: 50%; border: 1px solid rgba(255,255,255,.06); animation: upac-pl-spin 40s linear infinite; }
    .upac-pl-halo::before, .upac-pl-halo::after { content: ""; position: absolute; border-radius: 50%; }
    .upac-pl-halo::before { inset: 70px; border: 1px dashed rgba(253, 199, 47, .14); animation: upac-pl-spin 30s linear infinite reverse; }
    .upac-pl-halo::after { top: -4px; left: 50%; width: 8px; height: 8px; margin-left: -4px; background: var(--upac-yellow, #FDC72F); box-shadow: 0 0 18px 4px rgba(253, 199, 47, .55); }
    @keyframes upac-pl-spin { to { transform: rotate(360deg); } }

    .upac-pl-center { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 0 24px; transition: opacity .35s ease, transform .5s cubic-bezier(.7, 0, .3, 1); }

    /* Emblème : logo dans un anneau qui se remplit au rythme du chargement */
    .upac-pl-emblem { position: relative; width: 168px; height: 168px; margin-bottom: 30px; animation: upac-pl-pop .9s cubic-bezier(.2, 1.3, .3, 1) both; }
    .upac-pl-ring { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); overflow: visible; }
    .upac-pl-ring circle { fill: none; }
    .upac-pl-ring .is-track { stroke: rgba(255,255,255,.1); stroke-width: 2; }
    .upac-pl-ring .is-arc { stroke: var(--upac-yellow, #FDC72F); stroke-width: 3; stroke-linecap: round; stroke-dasharray: 427.26; stroke-dashoffset: 427.26; filter: drop-shadow(0 0 6px rgba(253, 199, 47, .6)); }
    .upac-pl-ring .is-orbit { stroke: rgba(255,255,255,.22); stroke-width: 1; stroke-dasharray: 2 9; transform-box: fill-box; transform-origin: center; animation: upac-pl-spin 14s linear infinite; }
    .upac-pl-logo { position: absolute; inset: 22px; display: grid; place-items: center; border-radius: 50%; background: radial-gradient(circle at 35% 30%, #fff, #e9eef4); box-shadow: 0 0 0 8px rgba(255,255,255,.05), 0 24px 50px -16px rgba(0, 0, 0, .7), inset 0 -6px 14px rgba(0, 31, 56, .08); }
    .upac-pl-logo img { width: 70%; height: 70%; object-fit: contain; animation: upac-pl-breathe 2.8s ease-in-out infinite; }
    @keyframes upac-pl-breathe { 50% { transform: scale(1.05); } }
    @keyframes upac-pl-pop { from { opacity: 0; transform: scale(.6); } }

    /* Nom lettre par lettre */
    .upac-pl-name { display: flex; margin: 0; color: #fff; perspective: 400px; font-family: var(--rs-ff-title, "Bitter", serif); font-size: clamp(34px, 6vw, 48px); font-weight: 700; line-height: 1; letter-spacing: .14em; }
    .upac-pl-name span { display: inline-block; opacity: 0; transform: translateY(26px) rotateX(70deg); animation: upac-pl-letter .7s cubic-bezier(.2, .8, .2, 1) forwards; animation-delay: calc(.25s + var(--i) * .07s); }
    .upac-pl-name span.is-dot { color: var(--upac-yellow, #FDC72F); }
    @keyframes upac-pl-letter { to { opacity: 1; transform: none; } }
    .upac-pl-tag { margin: 14px 0 0; font-size: 11.5px; font-weight: 600; letter-spacing: .32em; text-transform: uppercase; color: rgba(255,255,255,.62); opacity: 0; animation: upac-pl-fade .8s ease .8s forwards; }
    .upac-pl-motto { display: flex; align-items: center; gap: 12px; margin-top: 22px; font-family: var(--rs-ff-title, "Bitter", serif); font-size: 15px; font-style: italic; color: rgba(255,255,255,.85); }
    .upac-pl-motto span { opacity: 0; animation: upac-pl-fade .7s ease forwards; }
    .upac-pl-motto span:nth-child(1) { animation-delay: 1s; }
    .upac-pl-motto span:nth-child(3) { animation-delay: 1.18s; }
    .upac-pl-motto span:nth-child(5) { animation-delay: 1.36s; }
    .upac-pl-duc { margin: 16px 0 0; width: 100%; text-align: center; font-family: var(--rs-ff-title, "Bitter", serif); font-size: 13px; font-weight: 700; letter-spacing: .42em; text-indent: .42em; text-transform: uppercase; color: var(--upac-yellow, #FDC72F); opacity: 0; animation: upac-pl-fade .8s ease 1.55s forwards; }
    .upac-pl-motto i { width: 5px; height: 5px; border-radius: 50%; background: var(--upac-yellow, #FDC72F); opacity: 0; animation: upac-pl-fade .5s ease 1.1s forwards; }
    @keyframes upac-pl-fade { to { opacity: 1; } }

    /* Pied : pourcentage et ligne de progression */
    .upac-pl-foot { position: absolute; left: 0; right: 0; bottom: 0; display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; padding: 0 clamp(20px, 5vw, 60px) 34px; font-size: 12px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: rgba(255,255,255,.45); transition: opacity .3s ease; }
    .upac-pl-count { font-family: var(--rs-ff-title, "Bitter", serif); font-size: clamp(40px, 7vw, 64px); font-weight: 700; line-height: .8; letter-spacing: -.02em; color: #fff; font-variant-numeric: tabular-nums; }
    .upac-pl-count sup { margin-left: 4px; font-size: .38em; vertical-align: top; color: var(--upac-yellow, #FDC72F); }
    .upac-pl-bar { position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; transform-origin: left; transform: scaleX(0); background: linear-gradient(90deg, var(--upac-yellow, #FDC72F), #fff); box-shadow: 0 0 14px rgba(253, 199, 47, .7); }

    /* Sortie en rideau */
    .upac-pl.is-done .upac-pl-center { opacity: 0; transform: translateY(-24px) scale(.96); }
    .upac-pl.is-done .upac-pl-foot { opacity: 0; }
    .upac-pl.is-leaving { pointer-events: none; }
    .upac-pl.is-leaving .upac-pl-panel { transform: translateY(-100%); transition: transform .85s cubic-bezier(.76, 0, .24, 1); }
    .upac-pl.is-leaving .upac-pl-layer { transform: translateY(-100%); transition: transform .85s cubic-bezier(.76, 0, .24, 1) .12s; }

    /* Pages suivantes de la session : version express (sans l'intro lettre par lettre) */
    html.upac-pl-seen .upac-pl-name span, html.upac-pl-seen .upac-pl-tag, html.upac-pl-seen .upac-pl-motto span, html.upac-pl-seen .upac-pl-motto i, html.upac-pl-seen .upac-pl-duc { animation-duration: .35s; animation-delay: 0s; }
    html.upac-pl-seen .upac-pl-emblem { animation-duration: .45s; }

    @media (max-width: 575px) {
        .upac-pl-emblem { width: 136px; height: 136px; }
        .upac-pl-motto { font-size: 13.5px; gap: 9px; }
        .upac-pl-duc { font-size: 11.5px; letter-spacing: .32em; text-indent: .32em; }
        .upac-pl-foot > span:first-child { display: none; }
        .upac-pl-count { margin-left: auto; }
        .upac-pl-tag { font-size: 10px; letter-spacing: .2em; white-space: nowrap; }
        .upac-pl-halo { width: 440px; height: 440px; margin: -220px 0 0 -220px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .upac-pl *, .upac-pl *::before, .upac-pl *::after { animation: none !important; opacity: 1 !important; transform: none !important; }
        .upac-pl.is-leaving .upac-pl-panel, .upac-pl.is-leaving .upac-pl-layer { transform: none; transition: none; }
        .upac-pl.is-leaving { opacity: 0; transition: opacity .3s ease; }
    }
</style>
<noscript><style>.upac-pl { display: none !important; } html.upac-pl-lock, html.upac-pl-lock body { overflow: auto !important; }</style></noscript>

<div id="upac-preload" class="upac-pl" role="status" aria-live="polite" aria-label="Chargement de la page">
    <div class="upac-pl-layer" aria-hidden="true"></div>
    <div class="upac-pl-panel">
        <div class="upac-pl-grid" aria-hidden="true"></div>
        <div class="upac-pl-halo" aria-hidden="true"></div>

        <div class="upac-pl-center">
            <div class="upac-pl-emblem" aria-hidden="true">
                <svg class="upac-pl-ring" viewBox="0 0 148 148">
                    <circle class="is-orbit" cx="74" cy="74" r="72"/>
                    <circle class="is-track" cx="74" cy="74" r="68"/>
                    <circle class="is-arc" cx="74" cy="74" r="68" data-pl-arc/>
                </svg>
                <div class="upac-pl-logo"><img src="{{ asset('assets/images/logo.png') }}" alt="" fetchpriority="high"></div>
            </div>
            <p class="upac-pl-name" aria-hidden="true">
                @foreach(['U', '.', 'P', 'A', '.', 'C'] as $i => $char)
                    <span class="{{ $char === '.' ? 'is-dot' : '' }}" style="--i: {{ $i }}">{{ $char }}</span>
                @endforeach
            </p>
            <p class="upac-pl-tag">Université Panafricaine du Congo</p>
            <div class="upac-pl-motto" aria-hidden="true">
                <span>Élitisme</span><i></i><span>Innovation</span><i></i><span>Épanouissement</span>
            </div>
            <p class="upac-pl-duc" aria-hidden="true">Duc in altum</p>
        </div>

        <div class="upac-pl-foot" aria-hidden="true">
            <span></span>
            <span class="upac-pl-count"><span data-pl-count>0</span><sup>%</sup></span>
        </div>
        <div class="upac-pl-bar" data-pl-bar aria-hidden="true"></div>
    </div>
</div>

<script>
    (() => {
        const root = document.documentElement;
        const el = document.getElementById('upac-preload');
        if (!el) return;

        let seen = false;
        try { seen = sessionStorage.getItem('upac-pl-seen') === '1'; sessionStorage.setItem('upac-pl-seen', '1'); } catch (e) {}
        if (seen) root.classList.add('upac-pl-seen');
        root.classList.add('upac-pl-lock');

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const minTime = reduce ? 0 : (seen ? 450 : 1900); // durée minimale pour que l'intro se lise
        const start = performance.now();
        const arc = el.querySelector('[data-pl-arc]');
        const bar = el.querySelector('[data-pl-bar]');
        const count = el.querySelector('[data-pl-count]');
        const LEN = 427.26;

        let target = 8, shown = 0, finished = false, gone = false;

        // Progression réelle : structure de la page (35 %), images (jusqu'à 90 %), chargement complet (100 %)
        const imagesProgress = () => {
            const imgs = Array.from(document.images).filter((img) => img.loading !== 'lazy');
            if (!imgs.length) return 1;
            return imgs.filter((img) => img.complete).length / imgs.length;
        };
        const update = () => {
            if (finished) return;
            const ready = document.readyState !== 'loading';
            target = Math.max(target, ready ? 35 + imagesProgress() * 55 : Math.min(target + 1.5, 32));
        };
        const tick = () => {
            if (gone) return;
            update();
            // Le compteur rattrape la cible en douceur, sans jamais reculer
            const time = performance.now() - start;
            const cap = finished ? 100 : Math.min(97, 100 * time / Math.max(minTime, 1) + 40);
            const goal = Math.min(target, cap);
            shown += (goal - shown) * (finished ? .14 : .07);
            if (finished && 100 - shown < .4) shown = 100;
            const p = shown / 100;
            arc.style.strokeDashoffset = (LEN * (1 - p)).toFixed(2);
            bar.style.transform = 'scaleX(' + p.toFixed(4) + ')';
            count.textContent = Math.round(shown);
            if (finished && shown === 100) return leave();
            requestAnimationFrame(tick);
        };

        const finish = () => {
            if (finished) return;
            const wait = Math.max(0, minTime - (performance.now() - start));
            setTimeout(() => { finished = true; target = 100; }, wait);
            setTimeout(() => { if (!gone) leave(); }, wait + 2500); // si l'onglet est en arrière-plan (animations suspendues)
        };

        const leave = () => {
            if (gone) return;
            gone = true;
            el.classList.add('is-done');
            el.setAttribute('aria-label', 'Page chargée');
            setTimeout(() => {
                el.classList.add('is-leaving');
                root.classList.remove('upac-pl-lock');
                document.dispatchEvent(new CustomEvent('upac:loaded'));
            }, reduce ? 0 : 320);
            setTimeout(() => el.classList.add('is-gone'), reduce ? 350 : 1450);
        };

        if (document.readyState === 'complete') finish();
        else window.addEventListener('load', finish, { once: true });
        setTimeout(finish, 9000);                         // filet de sécurité si une ressource traîne
        requestAnimationFrame(tick);

        // Retour arrière depuis le cache du navigateur : pas de loader
        window.addEventListener('pageshow', (e) => {
            if (e.persisted) { gone = true; el.classList.add('is-gone'); root.classList.remove('upac-pl-lock'); }
        });
    })();
</script>
