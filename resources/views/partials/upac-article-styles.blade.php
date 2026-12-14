{{-- Styles communs aux pages de détail : actualité, événement, communiqué. --}}
<style>
    [x-cloak] { display: none !important; }
    .upac-art { --blue: var(--rs-theme-blue, var(--upac-blue)); --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --navy: var(--upac-navy); --ink: var(--rs-title-tertiary, var(--upac-ink)); --muted: var(--upac-muted); --cream: var(--upac-cream); background: var(--cream); }

    /* Barre de progression de lecture */
    .upac-art-progress { position: fixed; top: 0; left: 0; z-index: 9999; height: 4px; width: 100%; transform-origin: 0 50%; transform: scaleX(0); background: linear-gradient(90deg, var(--yellow), #ffb300); pointer-events: none; }

    /* Infos sous le titre de l'en-tête */
    .upac-art-meta { display: flex; flex-wrap: wrap; gap: 10px 22px; align-items: center; color: rgba(255,255,255,.82); font-size: 15px; }
    .upac-art-meta span { display: inline-flex; align-items: center; gap: 7px; }
    .upac-art-meta i { color: var(--yellow); font-size: 18px; }
    .upac-art-meta .upac-art-avatar { display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: var(--yellow); color: var(--navy); font-weight: 800; font-size: 14px; }

    /* Mise en page */
    .upac-art-body { padding: 0 0 100px; }
    .upac-art-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 44px; align-items: start; }
    .upac-art-cover { position: relative; z-index: 2; margin: -110px 0 0; border-radius: 30px; overflow: hidden; box-shadow: 0 40px 80px -45px rgba(0,31,56,.7); background: #dfe6ee; }
    .upac-art-cover img { display: block; width: 100%; max-height: 560px; object-fit: cover; }
    .upac-art-cover figcaption { position: absolute; left: 18px; bottom: 18px; padding: 7px 14px; border-radius: 30px; background: rgba(0,31,56,.75); backdrop-filter: blur(6px); color: #fff; font-size: 13px; font-weight: 600; }
    .upac-art-card { margin-top: 30px; padding: clamp(26px, 4vw, 54px); border-radius: 30px; background: #fff; box-shadow: 0 30px 60px -50px rgba(0,31,56,.5); }
    .upac-art-lead { margin: 0 0 30px; padding-bottom: 28px; border-bottom: 1px solid var(--upac-mist); font-size: clamp(18px, 1.6vw, 21px); line-height: 1.7; font-weight: 500; color: var(--ink); }

    /* Contenu riche (éditeur de l'admin) */
    .upac-prose { color: #374456; font-size: 17.5px; line-height: 1.85; overflow-wrap: anywhere; }
    .upac-prose > *:first-child { margin-top: 0; }
    .upac-prose p { margin: 0 0 1.3em; }
    .upac-prose h2, .upac-prose h3, .upac-prose h4 { margin: 1.8em 0 .6em; color: var(--ink); line-height: 1.3; scroll-margin-top: 120px; }
    .upac-prose h2 { font-size: clamp(24px, 2.4vw, 30px); }
    .upac-prose h3 { font-size: clamp(20px, 2vw, 24px); }
    .upac-prose a { color: var(--blue); font-weight: 600; text-decoration: underline; text-decoration-color: var(--yellow); text-decoration-thickness: 2px; text-underline-offset: 3px; }
    .upac-prose ul, .upac-prose ol { margin: 0 0 1.3em; padding-left: 1.4em; }
    .upac-prose ul li { list-style: disc; } .upac-prose ol li { list-style: decimal; }
    .upac-prose li { margin-bottom: .4em; } .upac-prose li::marker { color: var(--blue); }
    .upac-prose img, .upac-prose figure img { max-width: 100%; height: auto; border-radius: 18px; }
    .upac-prose figure { margin: 1.8em 0; } .upac-prose figcaption { margin-top: 8px; color: var(--muted); font-size: 14px; text-align: center; }
    .upac-prose blockquote { position: relative; margin: 1.8em 0; padding: 26px 30px 26px 34px; border-left: 4px solid var(--yellow); border-radius: 0 20px 20px 0; background: var(--cream); font-size: 1.1em; font-style: italic; color: var(--ink); }
    .upac-prose blockquote p:last-child { margin: 0; }
    .upac-prose table { width: 100%; margin: 1.6em 0; border-collapse: collapse; font-size: 15.5px; display: block; overflow-x: auto; }
    .upac-prose th, .upac-prose td { padding: 10px 14px; border: 1px solid #e3e9f0; }
    .upac-prose th { background: var(--cream); color: var(--ink); }
    .upac-prose hr { margin: 2em 0; border: 0; border-top: 1px solid #e3e9f0; }

    .upac-art-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px; margin-top: 36px; padding-top: 26px; border-top: 1px solid var(--upac-mist); }
    .upac-art-tag { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 30px; background: var(--cream); color: var(--blue); font-weight: 700; font-size: 14px; }
    .upac-art-tag:hover { background: var(--blue); color: #fff; }

    /* Pièce jointe */
    .upac-art-file { display: flex; align-items: center; gap: 16px; margin-top: 30px; padding: 18px 20px; border-radius: 20px; border: 1.5px dashed #cfdbe7; background: #fbfcfe; color: var(--ink); transition: border-color .3s, background-color .3s; }
    .upac-art-file:hover { border-color: var(--blue); background: #fff; color: var(--ink); }
    .upac-art-file > i { flex: none; display: grid; place-items: center; width: 52px; height: 52px; border-radius: 16px; background: #fdecec; color: #d64545; font-size: 26px; }
    .upac-art-file strong { display: block; font-size: 15.5px; } .upac-art-file small { color: var(--muted); font-size: 13px; }
    .upac-art-file .ri-download-2-line { margin-left: auto; display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: var(--blue); color: #fff; font-size: 19px; }

    /* Article précédent / suivant */
    .upac-art-nav { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 30px; }
    .upac-art-nav a { display: flex; flex-direction: column; gap: 6px; padding: 22px 24px; border-radius: 22px; background: #fff; color: var(--ink); box-shadow: 0 20px 40px -38px rgba(0,31,56,.6); transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s; }
    .upac-art-nav a:hover { transform: translateY(-4px); box-shadow: 0 28px 50px -36px rgba(0,31,56,.6); color: var(--blue); }
    .upac-art-nav a.is-next { text-align: right; grid-column: 2; }
    .upac-art-nav small { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-size: 12.5px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
    .upac-art-nav a.is-next small { justify-content: flex-end; }
    .upac-art-nav strong { font-size: 16px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    /* Colonne latérale */
    .upac-art-side { position: sticky; top: 110px; display: grid; gap: 18px; margin-top: 30px; }
    .upac-art-box { padding: 24px; border-radius: 24px; background: #fff; box-shadow: 0 24px 50px -42px rgba(0,31,56,.55); }
    .upac-art-box h3 { display: flex; align-items: center; gap: 8px; margin: 0 0 14px; font-size: 16px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); }
    .upac-art-box h3 i { color: var(--blue); font-size: 18px; }
    .upac-art-toc { margin: 0; padding: 0; list-style: none; border-left: 2px solid var(--upac-mist); }
    .upac-art-toc a { display: block; margin-left: -2px; padding: 7px 0 7px 16px; border-left: 2px solid transparent; color: #4d5b6d; font-size: 14.5px; font-weight: 600; line-height: 1.45; transition: color .2s, border-color .2s; }
    .upac-art-toc a.is-sub { padding-left: 30px; font-weight: 500; font-size: 14px; }
    .upac-art-toc a:hover { color: var(--blue); }
    .upac-art-toc a.is-active { color: var(--blue); border-left-color: var(--yellow); }
    .upac-art-facts { margin: 0; padding: 0; list-style: none; display: grid; gap: 14px; }
    .upac-art-facts li { display: flex; gap: 12px; align-items: flex-start; }
    .upac-art-facts li > i { flex: none; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: rgba(0,58,101,.07); color: var(--blue); font-size: 19px; }
    .upac-art-facts small { display: block; color: var(--muted); font-size: 12.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
    .upac-art-facts strong { display: block; color: var(--ink); font-size: 15px; line-height: 1.4; word-break: break-word; }

    /* Partage */
    .upac-share { position: relative; display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
    .upac-share-label { font-size: 13px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted, var(--upac-muted)); }
    .upac-share-btns { display: flex; flex-wrap: wrap; gap: 8px; }
    .upac-share-btns a, .upac-share-btns button { display: grid; place-items: center; width: 42px; height: 42px; border: 0; border-radius: 50%; background: var(--upac-cream); color: var(--upac-blue); font-size: 18px; transition: transform .25s, background-color .25s, color .25s; }
    .upac-share-btns a:hover, .upac-share-btns button:hover { transform: translateY(-3px); color: #fff; }
    .upac-share-btns .is-fb:hover { background: #1877f2; } .upac-share-btns .is-wa:hover { background: #25d366; }
    .upac-share-btns .is-in:hover { background: #0a66c2; } .upac-share-btns .is-x:hover { background: #111; }
    .upac-share-btns button:hover, .upac-share-btns button.is-done { background: var(--upac-blue); color: var(--upac-yellow); }
    .upac-share-toast { position: absolute; top: -38px; right: 0; padding: 6px 12px; border-radius: 10px; background: var(--upac-navy); color: #fff; font-size: 12.5px; font-weight: 600; }

    /* À lire aussi */
    .upac-art-more { padding: 90px 0 100px; background: #fff; }
    .upac-art-more-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 34px; }
    .upac-art-more-head span { font-size: 12.5px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--blue); }
    .upac-art-more-head h2 { margin: 6px 0 0; font-size: clamp(26px, 3vw, 38px); color: var(--ink); }
    .upac-art-more-head a { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: var(--blue); border-bottom: 2px solid var(--yellow); }
    .upac-art-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .upac-art-mini { display: flex; flex-direction: column; overflow: hidden; border-radius: 24px; background: var(--cream); color: var(--ink); transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s; }
    .upac-art-mini:hover { transform: translateY(-6px); box-shadow: 0 30px 60px -40px rgba(0,31,56,.6); color: var(--ink); }
    .upac-art-mini-media { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: #dfe6ee; }
    .upac-art-mini-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.2,.8,.2,1); }
    .upac-art-mini:hover .upac-art-mini-media img { transform: scale(1.06); }
    .upac-art-mini-media .upac-art-mini-badge { position: absolute; left: 14px; top: 14px; padding: 5px 12px; border-radius: 20px; background: var(--yellow); color: var(--navy); font-size: 12px; font-weight: 700; }
    .upac-art-mini-date { position: absolute; right: 14px; top: 14px; display: grid; place-items: center; min-width: 54px; padding: 6px 8px; border-radius: 14px; background: #fff; color: var(--ink); line-height: 1.1; text-align: center; }
    .upac-art-mini-date b { font-size: 20px; } .upac-art-mini-date small { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--blue); }
    .upac-art-mini-body { display: flex; flex-direction: column; gap: 8px; flex: 1; padding: 22px 22px 24px; }
    .upac-art-mini-body small { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-size: 13px; font-weight: 600; }
    .upac-art-mini-body strong { font-size: 17.5px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .upac-art-mini-body em { margin-top: auto; padding-top: 6px; display: inline-flex; align-items: center; gap: 6px; font-style: normal; font-weight: 700; font-size: 14px; color: var(--blue); }

    @media (max-width: 1199px) { .upac-art-layout { grid-template-columns: minmax(0, 1fr) 290px; gap: 30px; } }
    @media (max-width: 991px) {
        .upac-art-layout { grid-template-columns: 1fr; }
        .upac-art-side { position: static; margin-top: 0; }
        .upac-art-side .upac-art-toc-box { display: none; }
        .upac-art-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 575px) {
        .upac-art-cover { margin-top: -70px; border-radius: 22px; }
        .upac-art-card { border-radius: 22px; }
        .upac-prose { font-size: 16.5px; }
        .upac-art-nav { grid-template-columns: 1fr; }
        .upac-art-nav a.is-next { grid-column: auto; }
        .upac-art-grid { grid-template-columns: 1fr; }
        .upac-art-more { padding: 60px 0 70px; }
    }
</style>

{{-- Barre de progression de lecture + surlignage du sommaire --}}
<script>
    (() => {
        const init = () => {
            const bar = document.querySelector('.upac-art-progress');
            const article = document.querySelector('[data-upac-article]');
            if (!bar || !article || bar.dataset.ready) return;
            bar.dataset.ready = '1';
            const links = [...document.querySelectorAll('.upac-art-toc a')];
            const heads = links.map((a) => document.getElementById(a.getAttribute('href').slice(1))).filter(Boolean);
            let ticking = false;
            const update = () => {
                ticking = false;
                const r = article.getBoundingClientRect();
                const total = r.height - window.innerHeight * 0.6;
                const p = Math.min(1, Math.max(0, -r.top / (total > 0 ? total : 1)));
                bar.style.transform = 'scaleX(' + p + ')';
                let current = null;
                heads.forEach((h) => { if (h.getBoundingClientRect().top < 160) current = h.id; });
                links.forEach((a) => a.classList.toggle('is-active', a.getAttribute('href') === '#' + current));
            };
            window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
            update();
        };
        document.addEventListener('DOMContentLoaded', init);
        document.addEventListener('livewire:navigated', init);
        if (document.readyState !== 'loading') init();
    })();
</script>
<style>
    .upac-hero.upac-hero--article { padding-bottom: 190px; }
    .upac-hero.upac-hero--article .upac-hero-title { font-size: clamp(30px, 4.2vw, 54px); max-width: 980px; }
    @media (max-width: 767px) { .upac-hero.upac-hero--article { padding-bottom: 140px; } }
</style>
