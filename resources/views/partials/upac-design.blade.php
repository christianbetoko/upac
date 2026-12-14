{{--
    Socle graphique commun à tout le site UPAC (chargé dans layouts/app).
    1. La palette : toutes les pages utilisent ces variables plutôt que des couleurs écrites en dur.
    2. La base des entêtes de page (.upac-hero-*) : composant <x-upac-hero>, mais aussi les entêtes
       sur mesure (événement, filière) qui réutilisent le fil d'Ariane, le surtitre, le voile et la vague.
--}}
<style>
    :root {
        /* Couleurs de marque */
        --upac-blue: #003A65;
        --upac-blue-2: #0B5A94;
        --upac-yellow: #FDC72F;
        --upac-navy: #001F38;
        --upac-ink: #051435;
        --upac-red: #D7141A;
        --upac-green: #15A656;
        /* Neutres : un gris de texte, deux fonds clairs, une ligne */
        --upac-muted: #5F6B7A;
        --upac-cream: #F6F4EE;
        --upac-mist: #EEF3F8;
        --upac-line: rgba(0, 31, 56, .1);
        /* Formes */
        --upac-radius: 24px;
        --upac-ease: cubic-bezier(.2, .8, .2, 1);
        --upac-shadow: 0 30px 60px -36px rgba(0, 31, 56, .45);
    }

    /* ================= Entête de page ================= */
    .upac-hero { --yellow: var(--upac-yellow); position: relative; overflow: hidden; padding: 170px 0 140px; color: #fff; background: var(--upac-navy); }
    .upac-hero-bg { position: absolute; inset: -20px; background-size: cover; background-position: center; animation: upac-hero-kenburns 18s ease-in-out infinite alternate; }
    @keyframes upac-hero-kenburns { from { transform: scale(1); } to { transform: scale(1.08) translate(-1%, -1%); } }
    .upac-hero-shade { position: absolute; inset: 0; background: linear-gradient(100deg, rgba(0, 20, 45, .95) 0%, rgba(0, 40, 85, .84) 48%, rgba(0, 58, 101, .45) 100%); }
    .upac-hero-ring { position: absolute; right: -140px; top: -140px; width: 460px; height: 460px; border-radius: 50%; border: 70px solid rgba(253, 199, 47, .09); pointer-events: none; }
    .upac-hero-wave { position: absolute; left: 0; right: 0; bottom: -1px; width: 100%; height: 70px; fill: var(--upac-cream); }
    .upac-hero-crumbs { display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 26px; padding: 7px 16px; border-radius: 30px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.1); font-size: 14px; color: rgba(255,255,255,.65); animation: upac-hero-in .8s var(--upac-ease) both; }
    .upac-hero-crumbs a { display: inline-flex; align-items: center; gap: 5px; color: rgba(255,255,255,.92); }
    .upac-hero-crumbs a:hover { color: var(--upac-yellow); }
    .upac-hero-kicker { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--upac-yellow); animation: upac-hero-in .8s var(--upac-ease) .08s both; }
    .upac-hero-kicker::before { content: ""; width: 34px; height: 2px; background: var(--upac-yellow); }
    .upac-hero-kicker i { font-size: 16px; }
    .upac-hero-title { max-width: 900px; margin: 16px 0 18px; color: #fff; font-size: clamp(36px, 5vw, 64px); line-height: 1.08; text-wrap: balance; animation: upac-hero-in .8s var(--upac-ease) .14s both; }
    .upac-hero-title em { font-style: italic; color: var(--upac-yellow); }
    .upac-hero-subtitle { max-width: 680px; margin: 0; font-size: clamp(17px, 1.5vw, 20px); line-height: 1.6; color: rgba(255,255,255,.8); animation: upac-hero-in .8s var(--upac-ease) .2s both; }
    .upac-hero-extra { margin-top: 30px; animation: upac-hero-in .8s var(--upac-ease) .26s both; }
    @keyframes upac-hero-in { from { opacity: 0; transform: translateY(22px); } }

    /* Variante centrée (contact) */
    .upac-hero--center { text-align: center; }
    .upac-hero--center .upac-hero-kicker { justify-content: center; }
    .upac-hero--center .upac-hero-kicker::after { content: ""; width: 34px; height: 2px; background: var(--upac-yellow); }
    .upac-hero--center .upac-hero-title { margin-left: auto; margin-right: auto; }
    .upac-hero--center .upac-hero-subtitle { margin-left: auto; margin-right: auto; }
    .upac-hero--center .upac-hero-shade { background: radial-gradient(ellipse at 50% 0%, rgba(0, 58, 101, .45), transparent 65%), linear-gradient(180deg, rgba(0, 20, 45, .82) 0%, rgba(0, 31, 56, .94) 100%); }
    .upac-hero--center .upac-hero-ring { right: auto; left: -160px; top: auto; bottom: -200px; }
    /* Variante dont le contenu suivant remonte sur l'entête (cartes du contact) */
    .upac-hero--overlap { padding-bottom: 200px; }

    @media (max-width: 767px) {
        .upac-hero { padding: 130px 0 110px; }
        .upac-hero--overlap { padding-bottom: 160px; }
    }
    @media (prefers-reduced-motion: reduce) { .upac-hero *, .upac-hero-bg { animation: none !important; } }
</style>
