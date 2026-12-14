{{--
    Habillage UPAC des alertes LivewireAlert / SweetAlert2 (tout le site).
    Les classes sont posées par config/livewire-alert.php ; SweetAlert2 ajoute aussi
    swal2-icon-success / -error / -warning / -info / -question sur la fenêtre.
--}}
<style>
    .upac-swal-wrap { --swal-c: var(--upac-blue); --swal-c2: var(--upac-yellow); }
    .upac-swal-wrap.swal2-backdrop-show { background: rgba(0, 18, 36, .5) !important; backdrop-filter: blur(7px); -webkit-backdrop-filter: blur(7px); }
    /* Pas de voile ni de flou derrière un toast : la page reste utilisable */
    .upac-swal-wrap.swal2-container:has(> .swal2-toast), body.swal2-toast-shown .upac-swal-wrap { background: transparent !important; backdrop-filter: none !important; -webkit-backdrop-filter: none !important; }

    /* ---------- Fenêtre ---------- */
    .upac-swal { --swal-c: var(--upac-blue); --swal-soft: rgba(0, 58, 101, .1); position: relative; width: min(440px, calc(100vw - 32px)) !important; padding: 46px 34px 30px !important; border-radius: 30px !important; background: #fff !important; overflow: hidden; box-shadow: 0 50px 100px -30px rgba(0, 18, 36, .55), 0 0 0 1px rgba(0, 31, 56, .05) !important; font-family: inherit; }
    .upac-swal.swal2-icon-success { --swal-c: var(--upac-green); --swal-soft: rgba(21, 166, 86, .12); }
    .upac-swal.swal2-icon-error { --swal-c: #D64545; --swal-soft: rgba(214, 69, 69, .12); }
    .upac-swal.swal2-icon-warning { --swal-c: #E0A100; --swal-soft: rgba(253, 199, 47, .2); }
    .upac-swal.swal2-icon-info, .upac-swal.swal2-icon-question { --swal-c: var(--upac-blue); --swal-soft: rgba(0, 58, 101, .1); }
    /* Bandeau de couleur en haut + halo décoratif */
    .upac-swal::before { content: ""; position: absolute; inset: 0 0 auto; height: 120px; background: radial-gradient(260px 120px at 50% 0%, var(--swal-soft), transparent 75%); pointer-events: none; }
    .upac-swal::after { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 5px; background: linear-gradient(90deg, var(--swal-c), var(--upac-yellow)); }

    /* Icône avec anneaux lumineux */
    .upac-swal .upac-swal-icon { position: relative; z-index: 1; margin: 0 auto 6px !important; transform: scale(.86); box-shadow: 0 0 0 12px var(--swal-soft), 0 0 0 26px color-mix(in srgb, var(--swal-soft) 45%, transparent); border-color: var(--swal-c) !important; color: var(--swal-c) !important; }
    .upac-swal .swal2-success-ring { border-color: color-mix(in srgb, var(--swal-c) 30%, transparent) !important; }
    .upac-swal [class^="swal2-success-line"], .upac-swal [class^="swal2-x-mark-line"] { background-color: var(--swal-c) !important; }
    .upac-swal .swal2-success-circular-line-left, .upac-swal .swal2-success-circular-line-right, .upac-swal .swal2-success-fix { background: transparent !important; }

    .upac-swal .upac-swal-title { position: relative; z-index: 1; padding: 22px 6px 0 !important; color: var(--upac-ink) !important; font-family: var(--rs-ff-title, inherit); font-size: 25px !important; font-weight: 700; line-height: 1.25; }
    .upac-swal .upac-swal-text { position: relative; z-index: 1; margin: 10px 0 0 !important; padding: 0 4px !important; color: var(--upac-muted) !important; font-size: 15.5px !important; line-height: 1.65; }
    .upac-swal .upac-swal-text b, .upac-swal .upac-swal-text strong { color: var(--upac-ink); }
    .upac-swal .upac-swal-code { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 10px 16px; border: 1.5px dashed color-mix(in srgb, var(--swal-c) 45%, transparent); border-radius: 14px; background: var(--swal-soft); color: var(--upac-ink); font-family: var(--rs-ff-title, inherit); font-size: 19px; font-weight: 700; letter-spacing: 2px; }

    /* Boutons */
    .upac-swal .upac-swal-actions { gap: 10px; margin-top: 26px !important; }
    .upac-swal .upac-swal-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 140px; padding: 13px 26px; border: 0; border-radius: 50px; background: var(--upac-blue); color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 14px 26px -14px rgba(0, 58, 101, .8); transition: background-color .25s, color .25s, transform .25s; }
    .upac-swal .upac-swal-btn:hover { background: var(--upac-yellow); color: var(--upac-navy); transform: translateY(-2px); }
    .upac-swal .upac-swal-btn:focus-visible { outline: 3px solid rgba(253, 199, 47, .7); outline-offset: 3px; }
    .upac-swal .upac-swal-btn.is-ghost { background: var(--upac-cream); color: var(--upac-blue); box-shadow: none; }
    .upac-swal .upac-swal-btn.is-ghost:hover { background: #e9e5da; }

    .upac-swal .upac-swal-close { position: absolute; top: 16px; right: 16px; z-index: 2; display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--upac-cream) !important; color: var(--upac-muted) !important; font-size: 24px; line-height: 1; transition: background-color .25s, color .25s, transform .3s; }
    .upac-swal .upac-swal-close:hover { background: var(--upac-blue) !important; color: #fff !important; transform: rotate(90deg); }
    .upac-swal .upac-swal-close:focus { box-shadow: none !important; }
    .upac-swal .swal2-timer-progress-bar-container { height: 4px; }
    .upac-swal .upac-swal-progress { height: 4px !important; background: linear-gradient(90deg, var(--swal-c), var(--upac-yellow)) !important; }

    /* Animations d'entrée / sortie */
    .upac-swal-in { animation: upac-swal-in .55s cubic-bezier(.2, 1.3, .3, 1) both; }
    .upac-swal-out { animation: upac-swal-out .22s ease-in both; }
    @keyframes upac-swal-in { from { opacity: 0; transform: translateY(26px) scale(.92); } to { opacity: 1; transform: none; } }
    @keyframes upac-swal-out { to { opacity: 0; transform: translateY(10px) scale(.96); } }
    .upac-swal.swal2-icon-success .swal2-success-line-tip, .upac-swal.swal2-icon-success .swal2-success-line-long { animation-delay: .15s; }

    /* ---------- Version « toast » (erreurs de formulaire, petites infos) ---------- */
    .upac-swal.swal2-toast { display: grid !important; grid-template-columns: auto 1fr auto; align-items: center; column-gap: 12px; width: min(400px, calc(100vw - 24px)) !important; padding: 16px 18px 16px 16px !important; border-radius: 20px !important; box-shadow: 0 30px 60px -24px rgba(0, 18, 36, .5), 0 0 0 1px rgba(0, 31, 56, .06) !important; }
    .upac-swal.swal2-toast::before { display: none; }
    .upac-swal.swal2-toast::after { inset: 0 auto 0 0; width: 5px; height: auto; background: var(--swal-c); }
    .upac-swal.swal2-toast .upac-swal-icon { grid-row: 1 / span 2; margin: 0 !important; transform: scale(.62); box-shadow: 0 0 0 10px var(--swal-soft); }
    .upac-swal.swal2-toast .upac-swal-title { grid-column: 2; margin: 0 !important; padding: 0 !important; font-size: 16px !important; text-align: left; }
    .upac-swal.swal2-toast .upac-swal-text { grid-column: 2; margin: 2px 0 0 !important; padding: 0 !important; font-size: 13.5px !important; text-align: left; }
    .upac-swal.swal2-toast .upac-swal-close { position: static; grid-column: 3; grid-row: 1; width: 30px; height: 30px; font-size: 20px; }
    .upac-swal.swal2-toast .upac-swal-actions { display: none !important; }
    .upac-swal-wrap.swal2-top-end, .upac-swal-wrap.swal2-top-right { top: 90px !important; }
    .swal2-toast.upac-swal-in { animation: upac-toast-in .5s cubic-bezier(.2, 1.3, .3, 1) both; }
    @keyframes upac-toast-in { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: none; } }

    /* ---------- Confettis (succès) ---------- */
    .upac-confetti { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .upac-swal-wrap > .upac-swal { z-index: 1; }
    .upac-confetti i { position: absolute; top: -20px; width: 9px; height: 15px; border-radius: 2px; opacity: .95; animation: upac-confetti-fall var(--t) cubic-bezier(.25, .6, .4, 1) var(--d) forwards; }
    @keyframes upac-confetti-fall { to { transform: translate3d(var(--x), 105vh, 0) rotate(var(--r)); opacity: .9; } }

    @media (max-width: 575px) {
        .upac-swal { padding: 40px 22px 24px !important; border-radius: 26px !important; }
        .upac-swal .upac-swal-title { font-size: 22px !important; }
        .upac-swal .upac-swal-btn { width: 100%; }
        .upac-swal-wrap.swal2-top-end, .upac-swal-wrap.swal2-top-right { top: 76px !important; left: 0 !important; right: 0 !important; width: 100% !important; padding: 0 12px !important; }
        .upac-swal.swal2-toast { width: 100% !important; }
    }
    @media (prefers-reduced-motion: reduce) {
        .upac-swal-in, .upac-swal-out, .swal2-toast.upac-swal-in { animation-duration: .01s; }
        .upac-confetti { display: none; }
    }
</style>

<script>
    (() => {
        if (window.upacAlertsReady) return;
        window.upacAlertsReady = true;

        // Le minuteur s'arrête quand on survole l'alerte, pour prendre le temps de la lire
        document.addEventListener('mouseover', (e) => {
            if (window.Swal && e.target.closest?.('.upac-swal') && Swal.isTimerRunning()) Swal.stopTimer();
        });
        document.addEventListener('mouseout', (e) => {
            if (window.Swal && e.target.closest?.('.upac-swal') && !e.relatedTarget?.closest?.('.upac-swal') && Swal.getTimerLeft?.() !== undefined) Swal.resumeTimer();
        });

        // Pluie de confettis aux couleurs de l'UPAC quand une alerte de succès (non « toast ») s'ouvre
        const colors = ['#FDC72F', '#003A65', '#15A656', '#D7141A', '#ffffff', '#1f7fc4'];
        const burst = (container) => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const layer = document.createElement('div');
            layer.className = 'upac-confetti';
            layer.setAttribute('aria-hidden', 'true');
            for (let k = 0; k < 70; k++) {
                const p = document.createElement('i');
                p.style.left = Math.random() * 100 + 'vw';
                p.style.background = colors[k % colors.length];
                p.style.setProperty('--x', (Math.random() * 260 - 130) + 'px');
                p.style.setProperty('--r', (Math.random() * 1080 - 540) + 'deg');
                p.style.setProperty('--t', (2.2 + Math.random() * 1.8) + 's');
                p.style.setProperty('--d', (Math.random() * .5) + 's');
                if (k % 3 === 0) { p.style.width = '7px'; p.style.height = '7px'; p.style.borderRadius = '50%'; }
                layer.appendChild(p);
            }
            // Derrière la fenêtre, devant le fond flouté
            container.prepend(layer);
            setTimeout(() => layer.remove(), 4800);
        };
        new MutationObserver((records) => {
            for (const r of records) {
                for (const n of r.addedNodes) {
                    if (n.nodeType !== 1) continue;
                    const pop = n.matches?.('.swal2-popup') ? n : n.querySelector?.('.swal2-popup');
                    if (pop && pop.classList.contains('upac-swal') && !pop.classList.contains('swal2-toast')) {
                        // SweetAlert2 pose la classe du type juste après l'insertion
                        requestAnimationFrame(() => { if (pop.classList.contains('swal2-icon-success')) burst(pop.parentElement); });
                    }
                }
            }
        }).observe(document.body, { childList: true }); // SweetAlert2 ajoute sa fenêtre directement dans <body>
    })();
</script>
