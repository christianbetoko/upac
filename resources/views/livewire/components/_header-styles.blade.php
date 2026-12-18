<style>
    /* =========================================================
       Navbar UPAC — barre supérieure, navigation, méga-menus
       ========================================================= */
    .upac-header {
        --nav-blue: var(--rs-theme-blue, var(--upac-blue));
        --nav-navy: var(--upac-navy);
        --nav-yellow: var(--rs-theme-yellow, var(--upac-yellow));
        --nav-red: var(--upac-red);
        --nav-ink: #0b1b33;
        --nav-cream: var(--rs-bg-primary, var(--upac-cream));
        --nav-gutter: max(20px, calc((100% - 1320px) / 2));
        position: relative;
        z-index: 100;
    }

    /* ---------- Barre supérieure ---------- */
    .upac-topbar {
        position: relative;
        background: linear-gradient(90deg, var(--nav-navy), var(--nav-blue) 55%, var(--upac-blue-2));
        color: rgba(255, 255, 255, .82);
        font-size: 13.5px;
    }
    .upac-topbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--nav-blue) 0 33.3%, var(--nav-yellow) 33.3% 66.6%, var(--nav-red) 66.6%);
    }
    .upac-topbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 44px;
        padding: 6px var(--nav-gutter) 9px;
    }
    .upac-topbar-left,
    .upac-topbar-right {
        display: flex;
        align-items: center;
        gap: 6px 22px;
        flex-wrap: wrap;
    }
    .upac-topbar a,
    .upac-topbar-welcome {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: rgba(255, 255, 255, .82);
        white-space: nowrap;
        transition: color .25s;
    }
    .upac-topbar i { color: var(--nav-yellow); font-size: 15px; }
    .upac-topbar-welcome { color: #fff; font-weight: 600; }
    .upac-topbar a:hover { color: #fff; }
    .upac-topbar-right a:not(.upac-topbar-ent) { position: relative; }
    .upac-topbar .upac-topbar-ent {
        padding: 5px 14px;
        border-radius: 30px;
        background: var(--nav-yellow);
        color: var(--nav-ink);
        font-weight: 700;
        box-shadow: 0 6px 16px -8px rgba(253, 199, 47, .9);
    }
    .upac-topbar .upac-topbar-ent i { color: var(--nav-ink); }
    .upac-topbar .upac-topbar-ent:hover { background: #fff; color: var(--nav-ink); }

    /* ---------- Barre de navigation ---------- */
    .upac-nav {
        background: #fff;
        border-bottom: 1px solid rgba(0, 31, 56, .07);
    }
    .upac-nav.is-static { position: relative; z-index: 99; }
    .upac-nav-inner {
        position: relative;
        display: flex;
        align-items: center;
        gap: 28px;
        min-height: 88px;
        padding: 0 var(--nav-gutter);
        transition: min-height .35s ease;
    }

    /* Version collante : verre dépoli, plus compacte */
    .upac-nav.rs-sticky-header {
        /* Fond presque opaque + flou léger : le flou d'arrière-plan est recalculé à chaque image
           pendant le défilement, très coûteux sur grand écran s'il est fort. */
        background: rgba(255, 255, 255, .93);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
        box-shadow: 0 12px 34px -18px rgba(0, 31, 56, .35);
        transition: transform .45s cubic-bezier(.2, .8, .2, 1), opacity .3s, visibility 0s linear .45s;
        will-change: transform;
    }
    .upac-nav.rs-sticky-header.active { transition: transform .45s cubic-bezier(.2, .8, .2, 1), opacity .3s, visibility 0s; }
    .upac-nav.rs-sticky-header .upac-nav-inner { min-height: 72px; }
    .upac-nav.rs-sticky-header .upac-brand-logo img { height: 46px; }

    /* Marque */
    .upac-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: none;
        color: var(--nav-ink);
    }
    .upac-brand-logo img {
        display: block;
        width: auto;
        height: 58px;
        transition: height .35s ease, transform .4s ease;
    }
    .upac-brand:hover .upac-brand-logo img { transform: rotate(-4deg) scale(1.04); }
    .upac-brand-text {
        display: flex;
        flex-direction: column;
        padding-left: 12px;
        border-left: 2px solid var(--nav-yellow);
        line-height: 1.05;
    }
    .upac-brand-text strong {
        font-family: var(--rs-ff-title, 'Bitter', serif);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 1px;
        color: var(--nav-blue);
    }
    .upac-brand-text small {
        margin-top: 4px;
        font-size: 10.5px;
        font-weight: 600;
        line-height: 1.25;
        letter-spacing: .9px;
        text-transform: uppercase;
        color: #5b6b7e;
    }

    /* Menu */
    .upac-header .upac-menu a { text-transform: none; }
    .upac-header .upac-menu { margin: 0 auto; }
    .upac-header .upac-menu > ul { display: flex; align-items: center; gap: 2px; margin: 0; padding: 0; }
    .upac-header .upac-menu > ul > li > a,
    .upac-header .rs-sticky-header.active .upac-menu > ul > li > a {
        position: relative;
        gap: 2px;
        padding: 10px 15px;
        border-radius: 40px;
        font-size: 15.5px;
        font-weight: 600;
        color: var(--nav-ink);
        text-transform: none;
        transition: color .25s, background-color .25s;
    }
    .upac-header .upac-menu > ul > li > a::before {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 3px;
        width: 18px;
        height: 3px;
        margin-left: -9px;
        border-radius: 3px;
        background: var(--nav-yellow);
        opacity: 0;
        transform: scaleX(0);
        transition: transform .3s ease, opacity .3s;
    }
    .upac-header .upac-menu > ul > li:hover > a,
    .upac-header .upac-menu > ul > li:focus-within > a {
        color: var(--nav-blue);
        background: rgba(0, 58, 101, .06);
    }
    .upac-header .upac-menu > ul > li.active > a { color: var(--nav-blue); }
    .upac-header .upac-menu > ul > li.active > a::before { opacity: 1; transform: scaleX(1); }
    .upac-header .upac-menu > ul > li.menu-item-has-children > a::after {
        margin-left: 0;
        font-size: 18px;
        color: #8a97a8;
        transition: transform .3s ease, color .3s;
    }
    .upac-header .upac-menu > ul > li:hover > a::after { color: var(--nav-blue); }
    /* Zone tampon : la souris peut descendre vers le menu sans le fermer */
    .upac-header .upac-menu > ul > li.menu-item-has-children > a { padding-bottom: 10px; }

    /* Pont invisible collé au-dessus de chaque sous-menu : il comble l'écart avec le lien,
       la souris reste « dans » le menu pendant qu'elle descend et il ne se ferme plus. */
    .upac-header .upac-menu .submenu::before,
    .upac-header .upac-menu .mega-menu.mega-grid::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 100%;
        height: 40px;
    }
    /* Les liens principaux passent au-dessus de ces ponts (méga-menu : z-index 99) :
       en glissant d'un menu à l'autre, la souris atteint toujours le lien voisin. */
    .upac-header .upac-menu > ul > li > a { z-index: 100; }

    /* Sous-menus simples (Actualités, Médias) */
    .upac-header .upac-menu .submenu {
        top: calc(100% + 18px);
        width: 270px;
        padding: 10px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid rgba(0, 31, 56, .06);
        box-shadow: 0 30px 60px -24px rgba(0, 31, 56, .4);
        transform: translateY(10px);
        transition: opacity .3s, transform .35s cubic-bezier(.2, .8, .2, 1), visibility .3s;
    }
    .upac-header .upac-menu > ul > li:hover > ul.submenu { transform: translateY(0); }
    .upac-header .upac-menu .submenu li:not(:last-child) { border-bottom: 0; }
    .upac-header .upac-menu .submenu li a,
    .upac-header .upac-menu .submenu li:hover > a {
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 14.5px;
        font-weight: 500;
        color: var(--nav-ink);
    }
    .upac-header .upac-menu .submenu li a::before { display: none; }
    .upac-header .upac-menu .submenu li:hover > a,
    .upac-header .upac-menu .submenu li.active > a {
        padding-inline-start: 20px;
        color: var(--nav-blue);
        background: var(--nav-cream);
    }

    /* Méga-menus */
    .upac-header .upac-menu .mega-menu.mega-grid {
        top: calc(100% - 6px);
        display: grid;
        grid-template-columns: none;
        grid-auto-flow: column;
        grid-auto-columns: minmax(200px, 245px);
        gap: 6px;
        width: max-content;
        max-width: calc(100vw - 40px);
        padding: 26px;
        border-radius: 24px;
        background: #fff;
        border: 1px solid rgba(0, 31, 56, .06);
        box-shadow: 0 40px 80px -30px rgba(0, 31, 56, .45);
        transform: translateY(12px);
        transition: opacity .3s, transform .4s cubic-bezier(.2, .8, .2, 1), visibility .3s;
    }
    .upac-header .upac-menu > ul > li:hover .mega-menu { transform: translateY(0); }
    .upac-header .upac-menu .mega-grid > li { padding: 0 8px; }
    .upac-header .upac-menu .mega-grid > li::before { display: none; }
    .upac-header .upac-menu .mega-grid .title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
        padding: 0 10px 12px;
        border-bottom: 1px solid rgba(0, 31, 56, .08);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: var(--nav-blue) !important;
    }
    .upac-header .upac-menu .mega-grid .title i {
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: rgba(0, 58, 101, .08);
        color: var(--nav-blue);
        font-size: 16px;
    }
    .upac-header .upac-menu .mega-menu ul li:not(:last-child) { margin-bottom: 2px; }
    .upac-header .upac-menu .mega-menu ul li a,
    .upac-header .upac-menu .mega-menu ul li a:hover {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 10px;
        border-radius: 10px;
        font-size: 14.5px;
        font-weight: 500;
        color: #3b4a5c;
        transition: background-color .2s, color .2s, padding .25s;
    }
    .upac-header .upac-menu .mega-menu ul li a::before { display: none; }
    .upac-header .upac-menu .mega-menu ul li a::after {
        content: "\ea6c";
        font-family: remixicon;
        font-size: 15px;
        color: var(--nav-blue);
        opacity: 0;
        transform: translateX(-6px);
        transition: opacity .2s, transform .25s;
    }
    .upac-header .upac-menu .mega-menu ul li a:hover,
    .upac-header .upac-menu .mega-menu ul li.active > a {
        color: var(--nav-blue);
        background: var(--nav-cream);
    }
    .upac-header .upac-menu .mega-menu ul li a:hover::after { opacity: 1; transform: none; }
    .upac-header .upac-menu .mega-menu ul li a[href="#"] { color: #9aa5b3; }

    /* Carte mise en avant dans les méga-menus */
    .upac-header .upac-menu .mega-grid > li.upac-mega-promo { padding: 0 0 0 10px; }
    .upac-header .upac-menu .upac-mega-promo-card,
    .upac-header .upac-menu .upac-mega-promo-card:hover {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        gap: 8px;
        height: 100%;
        min-height: 230px;
        padding: 22px;
        border-radius: 18px;
        overflow: hidden;
        color: #fff;
        background:
            linear-gradient(180deg, rgba(0, 31, 56, .15), rgba(0, 31, 56, .92) 75%),
            var(--promo-img, none) center / cover,
            linear-gradient(140deg, var(--nav-navy), var(--nav-blue));
        transition: transform .4s cubic-bezier(.2, .8, .2, 1), box-shadow .4s;
    }
    .upac-header .upac-menu .upac-mega-promo-card.is-tech {
        background:
            radial-gradient(circle at 85% 15%, rgba(253, 199, 47, .35), transparent 45%),
            radial-gradient(circle at 10% 90%, rgba(11, 90, 148, .9), transparent 55%),
            linear-gradient(140deg, var(--nav-navy), var(--nav-blue));
    }
    .upac-header .upac-menu .upac-mega-promo-card:hover { transform: translateY(-3px); box-shadow: 0 20px 40px -20px rgba(0, 31, 56, .8); }
    .upac-header .upac-menu .upac-mega-promo-card::after { display: none; }
    .upac-mega-promo-tag {
        align-self: flex-start;
        padding: 4px 10px;
        border-radius: 20px;
        background: var(--nav-yellow);
        color: var(--nav-ink);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .upac-mega-promo-card strong {
        font-family: var(--rs-ff-title, 'Bitter', serif);
        font-size: 19px;
        line-height: 1.25;
        color: #fff;
    }
    .upac-mega-promo-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        font-weight: 700;
        color: var(--nav-yellow);
    }
    .upac-mega-promo-card:hover .upac-mega-promo-link i { transform: translateX(4px); }
    .upac-mega-promo-link i { transition: transform .25s; }

    /* Actions à droite */
    .upac-nav-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: none;
    }
    .upac-nav-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 6px 6px 6px 20px;
        border-radius: 40px;
        background: var(--nav-blue);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        box-shadow: 0 14px 26px -14px rgba(0, 58, 101, .9);
        transition: background-color .3s, transform .3s, box-shadow .3s;
    }
    .upac-nav-cta i {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--nav-yellow);
        color: var(--nav-ink);
        font-size: 17px;
        transition: transform .35s ease;
    }
    .upac-nav-cta:hover { color: #fff; background: var(--nav-navy); transform: translateY(-2px); }
    .upac-nav-cta:hover i { transform: rotate(45deg); }
    .upac-header .header-hamburger .upac-hamburger span { background: var(--nav-blue); }

    /* ---------- Écrans intermédiaires ---------- */
    @media (max-width: 1399px) {
        .upac-nav-inner { gap: 18px; }
        .upac-header .upac-menu > ul > li > a,
        .upac-header .rs-sticky-header.active .upac-menu > ul > li > a { padding: 10px 11px; font-size: 15px; }
        .upac-brand-text small { display: none; }
    }

    /* ---------- Tablette & mobile : le menu passe dans le panneau latéral ---------- */
    @media (max-width: 1199px) {
        .upac-header .upac-menu { display: none; }
        .upac-nav-inner { min-height: 76px; justify-content: space-between; }
        .upac-nav.rs-sticky-header .upac-nav-inner { min-height: 66px; }
        .upac-brand-text small { display: block; }
        .upac-topbar-info { display: none !important; }
    }
    @media (min-width: 1200px) {
        .upac-header .header-hamburger { display: none; }
    }
    @media (max-width: 767px) {
        .upac-topbar-welcome { display: none !important; }
        .upac-topbar-inner { justify-content: center; min-height: 40px; }
        .upac-topbar-right { gap: 6px 16px; justify-content: center; }
        .upac-topbar { font-size: 13px; }
        .upac-brand-logo img { height: 48px; }
        .upac-brand-text strong { font-size: 19px; }
        .upac-brand-text small { font-size: 9.5px; letter-spacing: .6px; }
    }
    @media (max-width: 575px) {
        .upac-nav-cta { display: none; }
        .upac-topbar-right a:nth-child(2) { display: none; }
    }

    /* ---------- Panneau latéral (mobile) ---------- */
    .offcanvas-area { z-index: 1100; }
    .offcanvas-overlay { z-index: 1090; }
    .mean-container .mean-nav .upac-mega-promo { display: none !important; }
    .mean-container .mean-nav ul li.rs-menu-item > a.title i { margin-right: 8px; }
    .offcanvas-area .offcanvas-logo img { width: auto; max-height: 72px; }
    .upac-offcanvas-quick {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 30px;
    }
    .upac-offcanvas-quick a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 10px;
        border-radius: 14px;
        background: var(--rs-bg-primary, var(--upac-cream));
        color: var(--rs-theme-blue, var(--upac-blue));
        font-size: 14px;
        font-weight: 700;
    }
    .upac-offcanvas-quick a.is-primary {
        grid-column: 1 / -1;
        background: var(--rs-theme-blue, var(--upac-blue));
        color: #fff;
    }
    .upac-offcanvas-quick a.is-primary i { color: var(--rs-theme-yellow, var(--upac-yellow)); }

    @media (prefers-reduced-motion: reduce) {
        .upac-header *, .upac-header *::before, .upac-header *::after { transition-duration: .01ms !important; }
    }
</style>
<style>
    .upac-offcanvas-lang { margin: 0 0 22px; }
    .upac-topbar-right .upac-lang { margin: 0 4px; }
</style>
