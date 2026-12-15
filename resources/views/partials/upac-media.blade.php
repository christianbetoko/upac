{{--
    Styles et scripts communs aux pages Médias (photos, vidéos, marque, publications, podcasts).
    À inclure une fois par page : @include('partials.upac-media')
--}}
@once
<style>
    .upac-md, .upac-vm, .upac-lb { --blue: var(--upac-blue); --yellow: var(--upac-yellow); --navy: var(--upac-navy); --ink: var(--upac-ink); --cream: var(--upac-cream); --muted: var(--upac-muted); }
    .upac-md h2, .upac-md h3 { color: var(--ink); }

    /* ---------- Grille de cartes ---------- */
    .upac-md-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); gap: 26px; }
    .upac-md-card { position: relative; display: flex; flex-direction: column; overflow: hidden; border-radius: var(--upac-radius); background: #fff; box-shadow: 0 24px 50px -38px rgba(0, 31, 56, .55); transition: transform .45s var(--upac-ease), box-shadow .45s var(--upac-ease); }
    .upac-md-card:hover { transform: translateY(-6px); box-shadow: 0 36px 70px -40px rgba(0, 31, 56, .6); }
    .upac-md-card-media { position: relative; display: block; aspect-ratio: 4 / 3; overflow: hidden; background: linear-gradient(135deg, var(--navy), var(--blue)); }
    .upac-md-card-media.is-wide { aspect-ratio: 16 / 9; }
    .upac-md-card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s var(--upac-ease); }
    .upac-md-card:hover .upac-md-card-media img { transform: scale(1.06); }
    .upac-md-card-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 50%, rgba(0, 20, 45, .65)); pointer-events: none; }
    .upac-md-card-placeholder { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.4); font-size: 54px; }
    .upac-md-badge { position: absolute; z-index: 2; display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 30px; font-size: 12.5px; font-weight: 700; backdrop-filter: blur(8px); }
    .upac-md-badge.is-tl { top: 14px; left: 14px; background: rgba(255,255,255,.92); color: var(--ink); }
    .upac-md-badge.is-br { right: 14px; bottom: 14px; background: rgba(0, 20, 45, .65); color: #fff; }
    .upac-md-badge.is-tr { top: 14px; right: 14px; background: var(--yellow); color: var(--navy); }
    .upac-md-card-body { display: flex; flex: 1; flex-direction: column; padding: 22px 24px 24px; }
    .upac-md-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px; margin-bottom: 10px; font-size: 13px; color: var(--muted); }
    .upac-md-meta i { color: var(--blue); }
    .upac-md-card h3 { margin: 0 0 10px; font-size: 20px; line-height: 1.3; }
    .upac-md-card h3 a { color: inherit; background: linear-gradient(var(--yellow), var(--yellow)) 0 100% / 0 2px no-repeat; transition: background-size .4s; }
    .upac-md-card:hover h3 a { background-size: 100% 2px; }
    .upac-md-card p { margin: 0; font-size: 15px; line-height: 1.6; color: var(--muted); }
    .upac-md-card-link { position: absolute; inset: 0; z-index: 1; }
    .upac-md-play { position: absolute; z-index: 2; left: 50%; top: 50%; display: grid; place-items: center; width: 68px; height: 68px; margin: -34px 0 0 -34px; border-radius: 50%; background: rgba(253, 199, 47, .95); color: var(--navy); font-size: 30px; box-shadow: 0 0 0 10px rgba(253, 199, 47, .25); transition: transform .4s var(--upac-ease), box-shadow .4s; }
    .upac-md-card:hover .upac-md-play, button:hover > .upac-md-play { transform: scale(1.1); box-shadow: 0 0 0 16px rgba(253, 199, 47, .18); }

    /* ---------- En-tête de section ---------- */
    .upac-md-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 30px; }
    .upac-md-kicker { display: inline-flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.4px; text-transform: uppercase; color: var(--blue); }
    .upac-md-kicker::before { content: ""; width: 30px; height: 2px; background: var(--yellow); }
    .upac-md-head h2 { margin: 10px 0 0; font-size: clamp(26px, 3vw, 36px); }

    /* ---------- Visionneuse photos ---------- */
    .upac-lb { position: fixed; inset: 0; z-index: 10040; display: flex; flex-direction: column; background: rgba(0, 12, 26, .96); color: #fff; backdrop-filter: blur(6px); }
    .upac-lb[x-cloak] { display: none !important; }
    .upac-lb-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; font-size: 14px; color: rgba(255,255,255,.7); }
    .upac-lb-top strong { color: #fff; font-variant-numeric: tabular-nums; }
    .upac-lb-tools { display: flex; gap: 8px; }
    .upac-lb-btn { display: inline-grid; place-items: center; width: 44px; height: 44px; border: 1px solid rgba(255,255,255,.15); border-radius: 50%; background: rgba(255,255,255,.06); color: #fff; font-size: 20px; transition: background-color .25s, color .25s; }
    .upac-lb-btn:hover { background: var(--yellow); color: var(--navy); }
    .upac-lb-stage { position: relative; flex: 1 1 0; display: flex; align-items: center; justify-content: center; min-height: 0; overflow: hidden; padding: 0 72px; touch-action: pan-y; }
    .upac-lb-stage img { max-width: 100%; max-height: 100%; border-radius: 8px; object-fit: contain; box-shadow: 0 40px 80px -30px #000; animation: upac-lb-in .35s var(--upac-ease); }
    @keyframes upac-lb-in { from { opacity: 0; transform: scale(.97); } }
    .upac-lb-nav { position: absolute; top: 50%; transform: translateY(-50%); }
    .upac-lb-nav.is-prev { left: 16px; }
    .upac-lb-nav.is-next { right: 16px; }
    .upac-lb-caption { min-height: 56px; padding: 14px 20px 6px; text-align: center; font-size: 15px; color: rgba(255,255,255,.85); }
    .upac-lb-strip { display: flex; gap: 8px; overflow-x: auto; padding: 8px 20px 18px; scrollbar-width: none; }
    .upac-lb-strip::-webkit-scrollbar { display: none; }
    .upac-lb-strip button { flex: none; width: 64px; height: 48px; padding: 0; overflow: hidden; border: 2px solid transparent; border-radius: 8px; opacity: .5; transition: opacity .25s, border-color .25s; }
    .upac-lb-strip button.is-active { border-color: var(--yellow); opacity: 1; }
    .upac-lb-strip img { width: 100%; height: 100%; object-fit: cover; }

    /* ---------- Fenêtre vidéo ---------- */
    .upac-vm { position: fixed; inset: 0; z-index: 10040; display: grid; place-items: center; padding: 20px; background: rgba(0, 12, 26, .92); backdrop-filter: blur(6px); }
    .upac-vm[x-cloak] { display: none !important; }
    .upac-vm-box { position: relative; width: min(1100px, 100%); }
    .upac-vm-frame { position: relative; aspect-ratio: 16 / 9; overflow: hidden; border-radius: 18px; background: #000; box-shadow: 0 50px 100px -30px #000; }
    .upac-vm-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .upac-vm-info { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; margin-top: 18px; color: #fff; }
    .upac-vm-info h3 { margin: 0 0 4px; color: #fff; font-size: 20px; }
    .upac-vm-info p { margin: 0; color: rgba(255,255,255,.65); font-size: 14px; }
    .upac-vm-close { position: absolute; right: 0; top: -58px; }

    /* ---------- Lecteur audio ---------- */
    .upac-au { display: flex; align-items: center; gap: 16px; padding: 14px 18px; border-radius: 20px; background: var(--navy); color: #fff; box-shadow: 0 24px 50px -30px rgba(0, 31, 56, .8); }
    .upac-au-play { flex: none; display: grid; place-items: center; width: 54px; height: 54px; border: 0; border-radius: 50%; background: var(--yellow); color: var(--navy); font-size: 26px; transition: transform .3s var(--upac-ease); }
    .upac-au-play:hover { transform: scale(1.06); }
    .upac-au-main { flex: 1; min-width: 0; }
    .upac-au-bar { position: relative; height: 6px; border-radius: 6px; background: rgba(255,255,255,.15); cursor: pointer; }
    .upac-au-bar span { position: absolute; inset: 0 auto 0 0; border-radius: inherit; background: linear-gradient(90deg, var(--yellow), #fff); }
    .upac-au-bar span::after { content: ""; position: absolute; right: -7px; top: 50%; width: 14px; height: 14px; margin-top: -7px; border-radius: 50%; background: #fff; box-shadow: 0 0 0 4px rgba(253, 199, 47, .4); }
    .upac-au-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 10px; font-size: 12.5px; color: rgba(255,255,255,.7); font-variant-numeric: tabular-nums; }
    .upac-au-tools { display: flex; align-items: center; gap: 4px; }
    .upac-au-tools button { display: inline-flex; align-items: center; gap: 3px; padding: 4px 8px; border: 0; border-radius: 8px; background: rgba(255,255,255,.08); color: #fff; font-size: 12px; font-weight: 700; }
    .upac-au-tools button:hover { background: rgba(255,255,255,.18); }
    .upac-au-eq { display: inline-flex; align-items: flex-end; gap: 2px; height: 14px; margin-right: 6px; }
    .upac-au-eq i { width: 3px; height: 30%; border-radius: 2px; background: var(--yellow); }
    .upac-au.is-playing .upac-au-eq i { animation: upac-au-eq .9s ease-in-out infinite; }
    .upac-au-eq i:nth-child(2) { animation-delay: .2s !important; }
    .upac-au-eq i:nth-child(3) { animation-delay: .4s !important; }
    @keyframes upac-au-eq { 50% { height: 100%; } }

    /* ---------- Lecteur intégré (YouTube, Spotify…) ---------- */
    .upac-embed { position: relative; overflow: hidden; border-radius: 20px; background: #000; box-shadow: 0 30px 60px -36px rgba(0, 31, 56, .7); }
    .upac-embed.is-video { aspect-ratio: 16 / 9; }
    .upac-embed.is-audio { height: 232px; background: var(--navy); }
    .upac-embed iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }

    /* ---------- Divers ---------- */
    .upac-md-chiprow { display: flex; flex-wrap: wrap; gap: 8px; }
    .upac-md-chiprow span, .upac-md-chiprow a { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; background: var(--upac-mist); color: var(--blue); font-size: 13.5px; font-weight: 600; }
    .upac-md-copy { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border: 1px solid var(--upac-line); border-radius: 30px; background: #fff; color: var(--blue); font-size: 14px; font-weight: 700; transition: background-color .25s, color .25s, border-color .25s; }
    .upac-md-copy:hover { border-color: var(--blue); }
    .upac-md-copy.is-done { background: var(--upac-green); border-color: var(--upac-green); color: #fff; }
    .upac-md-panel { padding: 30px; border-radius: var(--upac-radius); background: #fff; box-shadow: var(--upac-shadow); }
    .upac-md-section { padding: 80px 0; }
    .upac-md-section.is-white { background: #fff; }

    @media (max-width: 767px) {
        .upac-md-grid { gap: 18px; }
        .upac-lb-stage { padding: 0 10px; }
        .upac-lb-nav { width: 40px; height: 40px; background: rgba(0, 12, 26, .55); }
        .upac-lb-nav.is-prev { left: 16px; }
        .upac-lb-nav.is-next { right: 16px; }
        .upac-md-section { padding: 56px 0; }
        .upac-md-panel { padding: 22px; }
        .upac-au { gap: 12px; padding: 12px 14px; }
        .upac-au-play { width: 46px; height: 46px; font-size: 22px; }
    }
    @media (prefers-reduced-motion: reduce) { .upac-md *, .upac-lb *, .upac-au * { animation: none !important; transition: none !important; } }
</style>

<script>
    /* Visionneuse : x-data="upacLightbox(photos)" — photos = [{src, caption}] */
    window.upacLightbox = (photos) => ({
        photos, open: false, i: 0, startX: null,
        show(index) { this.i = index; this.open = true; document.documentElement.style.overflow = 'hidden'; this.$nextTick(() => this.scrollStrip()); },
        close() { this.open = false; document.documentElement.style.overflow = ''; },
        next() { this.i = (this.i + 1) % this.photos.length; this.scrollStrip(); },
        prev() { this.i = (this.i - 1 + this.photos.length) % this.photos.length; this.scrollStrip(); },
        scrollStrip() { this.$nextTick(() => this.$refs.strip?.children[this.i]?.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' })); },
        key(e) { if (!this.open) return; if (e.key === 'Escape') this.close(); if (e.key === 'ArrowRight') this.next(); if (e.key === 'ArrowLeft') this.prev(); },
        touchStart(e) { this.startX = e.touches[0].clientX; },
        touchEnd(e) { if (this.startX === null) return; const dx = e.changedTouches[0].clientX - this.startX; if (Math.abs(dx) > 50) (dx < 0 ? this.next() : this.prev()); this.startX = null; },
        get current() { return this.photos[this.i] || {}; },
    });

    /* Lecteur audio : x-data="upacAudio('url', onFirstPlay)" */
    window.upacAudio = (src, onFirstPlay = null) => ({
        src, playing: false, current: 0, duration: 0, rate: 1, started: false,
        init() {
            const a = this.$refs.audio;
            a.addEventListener('loadedmetadata', () => this.duration = a.duration || 0);
            a.addEventListener('timeupdate', () => this.current = a.currentTime);
            a.addEventListener('ended', () => this.playing = false);
            a.addEventListener('pause', () => this.playing = false);
            a.addEventListener('play', () => {
                this.playing = true;
                document.querySelectorAll('audio').forEach((o) => o !== a && o.pause());
                if (!this.started) { this.started = true; if (typeof onFirstPlay === 'function') onFirstPlay(); }
            });
        },
        toggle() { const a = this.$refs.audio; a.paused ? a.play() : a.pause(); },
        seek(e) { const r = e.currentTarget.getBoundingClientRect(); const a = this.$refs.audio; if (!this.duration) return; a.currentTime = Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)) * this.duration; },
        skip(s) { const a = this.$refs.audio; a.currentTime = Math.max(0, Math.min((this.duration || 0), a.currentTime + s)); },
        cycleRate() { const rates = [1, 1.25, 1.5, 2]; this.rate = rates[(rates.indexOf(this.rate) + 1) % rates.length]; this.$refs.audio.playbackRate = this.rate; },
        fmt(t) { t = Math.floor(t || 0); const h = Math.floor(t / 3600), m = Math.floor(t % 3600 / 60), s = t % 60; return (h ? h + ':' + String(m).padStart(2, '0') : m) + ':' + String(s).padStart(2, '0'); },
        get pct() { return this.duration ? (this.current / this.duration * 100) : 0; },
    });

    /* Bouton copier : x-data="upacCopy('texte')" */
    window.upacCopy = (text) => ({
        done: false,
        async copy() {
            try { await navigator.clipboard.writeText(text); }
            catch (e) { const t = document.createElement('textarea'); t.value = text; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); }
            this.done = true; setTimeout(() => this.done = false, 1800);
        },
    });
</script>
@endonce
