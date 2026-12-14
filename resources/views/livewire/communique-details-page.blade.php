<div>
@section('meta_tags')
    <meta property="og:title" content="{{ $communique->title }}">
    <meta property="og:description" content="{{ $communique->excerpt(160) }}">
    <meta property="og:type" content="article">
    <meta name="twitter:title" content="{{ $communique->title }}">
    <meta name="twitter:description" content="{{ $communique->excerpt(160) }}">
    <meta name="twitter:card" content="summary">
@endsection

    <!-- Body main wrapper start -->
    <main>

        <!-- breadcrumb area start -->
        <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative section-space" wire:ignore>
            <div class="rs-breadcrumb-bg-thumb include-bg" data-background="{{asset('assets/upacvue.jpg')}}">
            </div>
            <div class="rs-breadcrumb-shape">
                <img src="{{asset('assets/images/shape/arrow-shape-two.webp')}}" alt="image">
            </div>
            <div class="container-fluid g-0">
                <div class="row">
                    <div class="col-xl-6 col-lg-10">
                        <div class="rs-breadcrumb-wrapper">
                            <div class="rs-breadcrumb-menu">
                                <nav>
                                    <ul>
                                        <li class="rs-breadcumb-item">
                                            <a href="{{route('home')}}">
                                                Accueil
                                            </a>
                                            <span class="rs-breadcrumb-icon">
                                    <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z">
                                       </path>
                                    </svg>
                                 </span>
                                        </li>
                                        <li class="rs-breadcumb-item">
                                            <a href="{{ route('communiques') }}">
                                                Communiqués officiels
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="rs-breadcrumb-title-wrapper">
                                <h1 class="rs-breadcrumb-title">{{ $communique->title }}</h1>
                                <span class="rs-breadcrumb-line"></span>
                            </div>
                            <p class="rs-breadcrumb-desc">
                                Publié le {{ $communique->published_at->translatedFormat('d F Y') }}@if($communique->reference) — {{ $communique->reference }}@endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- communique details area start -->
        <section class="rs-event-details section-space bg-primary">
            <div class="container">
                <div class="row g-5">
                    <div class="col-xl-8 col-lg-8">
                        <div class="upac-com-card">
                            <span class="upac-com-tag">{{ $communique->categoryLabel() }}</span>
                            <h3 class="section-title has-theme-blue mt-15 mb-15">{{ $communique->title }}</h3>
                            @if($communique->summary)
                                <p class="upac-com-summary">{{ $communique->summary }}</p>
                            @endif

                            @if($communique->content)
                                <div class="upac-com-content rs-desc-text">
                                    {!! $communique->content !!}
                                </div>
                            @endif

                            @if($communique->signatory)
                                <p class="upac-com-signatory">{{ $communique->signatory }}</p>
                            @endif
                        </div>

                        @if($communique->hasDocument())
                        <!-- lecteur de document -->
                        <div class="upac-doc-viewer mt-40" id="upac-doc-viewer" wire:ignore>
                            <div class="upac-doc-toolbar">
                                <span class="upac-doc-title">
                                    <i class="{{ $communique->isPdf() ? 'ri-file-pdf-2-line' : 'ri-image-line' }}"></i>
                                    Document officiel
                                    @if($communique->isPdf())
                                        <span class="upac-doc-pages-count" data-doc-count></span>
                                    @endif
                                </span>
                                <span class="upac-doc-tools">
                                    @if($communique->isPdf())
                                    <button type="button" data-doc-zoom="-1" title="Dézoomer"><i class="ri-zoom-out-line"></i></button>
                                    <span class="upac-doc-zoom" data-doc-zoom-label>100 %</span>
                                    <button type="button" data-doc-zoom="1" title="Zoomer"><i class="ri-zoom-in-line"></i></button>
                                    @endif
                                    <button type="button" data-doc-fullscreen title="Plein écran"><i class="ri-fullscreen-line"></i></button>
                                    <a href="{{ route('communique-download', $communique->slug) }}" title="Télécharger"><i class="ri-download-2-line"></i></a>
                                </span>
                            </div>

                            @if($communique->isPdf())
                                <div class="upac-doc-pages" data-doc-pages data-src="{{ $communique->documentUrl() }}">
                                    <div class="upac-doc-loading" data-doc-loading>
                                        <div class="upac-spinner"></div>
                                        Chargement du document…
                                    </div>
                                </div>
                            @elseif($communique->isImage())
                                <div class="upac-doc-pages">
                                    <a href="{{ $communique->documentUrl() }}" target="_blank" rel="noopener">
                                        <img src="{{ $communique->documentUrl() }}" alt="{{ $communique->title }}" class="upac-doc-image">
                                    </a>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="col-xl-4 col-lg-4">
                        <div class="rs-event-details-sidebar margin-15 rs-sidebar-sticky">
                            <div class="rs-event-details-meta sidebar-item">
                                <ul>
                                    <li><i class="ri-calendar-line"></i> {{ $communique->published_at->translatedFormat('d F Y') }}</li>
                                    @if($communique->reference)
                                    <li><i class="ri-hashtag"></i> {{ $communique->reference }}</li>
                                    @endif
                                    <li><i class="ri-folder-2-line"></i> {{ $communique->categoryLabel() }}</li>
                                    @if($communique->signatory)
                                    <li><i class="ri-quill-pen-line"></i> {{ $communique->signatory }}</li>
                                    @endif
                                </ul>
                                @if($communique->hasDocument())
                                <div class="rs-event-details-btn">
                                    <a class="rs-btn hover-yellow w-100" href="{{ route('communique-download', $communique->slug) }}">
                                        <i class="ri-download-2-line me-1"></i> Télécharger le document
                                    </a>
                                </div>
                                <div class="mt-10">
                                    <a class="upac-com-open" href="{{ $communique->documentUrl() }}" target="_blank" rel="noopener">
                                        <i class="ri-external-link-line"></i> Ouvrir dans un nouvel onglet
                                    </a>
                                </div>
                                @endif
                                <div class="mt-10">
                                    <a class="upac-com-open" href="#" id="upac-com-share" data-title="{{ $communique->title }}" data-url="{{ url()->current() }}">
                                        <i class="ri-share-line"></i> Partager ce communiqué
                                    </a>
                                </div>
                            </div>

                            @if($recent->isNotEmpty())
                            <div class="sidebar-item">
                                <h5 class="rs-event-details-map-title mb-15">Autres communiqués</h5>
                                <ul class="upac-other-events">
                                    @foreach($recent as $other)
                                    <li>
                                        <a href="{{ route('communique-details', $other->slug) }}">{{ $other->title }}</a>
                                        <small>{{ $other->published_at->translatedFormat('d F Y') }}</small>
                                    </li>
                                    @endforeach
                                </ul>
                                <a class="upac-com-open mt-10 d-inline-block" href="{{ route('communiques') }}">Voir tous les communiqués →</a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- communique details area end -->

    </main>
    <!-- Body main wrapper end -->

    <style>
        .upac-com-card { background: #fff; border-radius: 15px; padding: 35px; }
        .upac-com-tag { display: inline-block; background: var(--rs-theme-blue, #003A65); color: #fff; font-size: 13px; font-weight: 600; padding: 5px 14px; border-radius: 30px; }
        .upac-com-summary { font-size: 17px; font-weight: 500; color: var(--rs-title-tertiary, #051435); }
        .upac-com-content img { max-width: 100%; height: auto; }
        .upac-com-signatory { margin-top: 25px; text-align: right; font-weight: 700; font-style: italic; color: var(--rs-title-tertiary, #051435); }
        .upac-com-open { font-weight: 600; color: var(--rs-theme-blue, #003A65); font-size: 15px; }
        .upac-com-open:hover { color: var(--rs-theme-yellow, #FDC72F); }

        .upac-doc-viewer { background: #fff; border-radius: 15px; overflow: hidden; border: 1px solid var(--rs-border-primary, #e5e5e5); }
        .upac-doc-viewer:fullscreen { border-radius: 0; display: flex; flex-direction: column; }
        .upac-doc-viewer:fullscreen .upac-doc-pages { max-height: none; flex: 1; }
        .upac-doc-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 18px; background: var(--rs-theme-blue, #003A65); color: #fff; flex-wrap: wrap; }
        .upac-doc-title { font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .upac-doc-title i { font-size: 20px; }
        .upac-doc-pages-count { font-weight: 400; opacity: .8; font-size: 14px; }
        .upac-doc-tools { display: flex; align-items: center; gap: 6px; }
        .upac-doc-tools button, .upac-doc-tools a { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; background: rgba(255,255,255,.12); color: #fff; border: 0; font-size: 18px; transition: background .2s; }
        .upac-doc-tools button:hover, .upac-doc-tools a:hover { background: rgba(255,255,255,.28); color: #fff; }
        .upac-doc-zoom { min-width: 52px; text-align: center; font-size: 14px; }
        .upac-doc-pages { background: #525659; padding: 20px; max-height: 85vh; overflow: auto; text-align: center; }
        .upac-doc-page { margin: 0 auto 20px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.35); position: relative; }
        .upac-doc-page:last-child { margin-bottom: 0; }
        .upac-doc-page canvas { display: block; width: 100%; height: 100%; }
        .upac-doc-image { max-width: 100%; height: auto; box-shadow: 0 2px 10px rgba(0,0,0,.35); background: #fff; }
        .upac-doc-loading { color: #fff; padding: 60px 0; display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .upac-doc-error { background: #fff; padding: 30px; border-radius: 8px; color: var(--rs-text-primary, #4C4C4C); }
        .upac-spinner { width: 32px; height: 32px; border: 3px solid rgba(255,255,255,.25); border-top-color: #fff; border-radius: 50%; animation: upac-spin 1s linear infinite; }
        @keyframes upac-spin { to { transform: rotate(360deg); } }
        .upac-other-events { list-style: none; padding: 0; margin: 0; }
        .upac-other-events li { padding: 8px 0; border-bottom: 1px solid var(--rs-border-primary, #eee); }
        .upac-other-events li:last-child { border-bottom: 0; }
        .upac-other-events a { display: block; font-weight: 600; color: var(--rs-title-tertiary, #051435); }
        .upac-other-events small { color: var(--rs-text-secondary, #656565); }
    </style>

    <script>
        // Partage (API native, sinon copie du lien)
        document.getElementById('upac-com-share')?.addEventListener('click', async (e) => {
            e.preventDefault();
            const { title, url } = e.currentTarget.dataset;
            if (navigator.share) {
                try { await navigator.share({ title, url }); } catch (err) {}
            } else if (navigator.clipboard) {
                await navigator.clipboard.writeText(url);
                e.currentTarget.innerHTML = '<i class="ri-check-line"></i> Lien copié !';
            }
        });

        // Plein écran du lecteur
        document.querySelector('[data-doc-fullscreen]')?.addEventListener('click', () => {
            const viewer = document.getElementById('upac-doc-viewer');
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else if (viewer.requestFullscreen) {
                viewer.requestFullscreen();
            } else {
                window.open(@js($communique->documentUrl()), '_blank');
            }
        });
    </script>

    @if($communique->isPdf())
    <script type="module">
        // Lecteur PDF intégré (PDF.js) : fonctionne aussi sur mobile, où les PDF ne s'affichent pas dans une iframe.
        import * as pdfjsLib from 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs';
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';

        const container = document.querySelector('[data-doc-pages]');
        const countLabel = document.querySelector('[data-doc-count]');
        const zoomLabel = document.querySelector('[data-doc-zoom-label]');
        const ZOOMS = [0.5, 0.75, 1, 1.25, 1.5, 2, 2.5];
        let zoomIndex = 2;
        let pdf = null;
        let pages = [];

        const availableWidth = () => Math.max(container.clientWidth - 40, 200);

        const renderPage = async (item) => {
            if (item.rendered || item.rendering) return;
            item.rendering = true;
            const page = await pdf.getPage(item.number);
            const cssWidth = item.el.clientWidth;
            const viewport = page.getViewport({ scale: cssWidth / page.getViewport({ scale: 1 }).width });
            const ratio = window.devicePixelRatio || 1;
            const canvas = document.createElement('canvas');
            canvas.width = Math.floor(viewport.width * ratio);
            canvas.height = Math.floor(viewport.height * ratio);
            await page.render({
                canvasContext: canvas.getContext('2d'),
                viewport,
                transform: ratio !== 1 ? [ratio, 0, 0, ratio, 0, 0] : null,
            }).promise;
            item.el.replaceChildren(canvas);
            item.rendered = true;
            item.rendering = false;
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) renderPage(pages[entry.target.dataset.index]);
            });
        }, { root: container, rootMargin: '400px 0px' });

        const layout = async () => {
            observer.disconnect();
            container.replaceChildren();
            const baseWidth = availableWidth() * ZOOMS[zoomIndex];
            pages = [];
            for (let i = 1; i <= pdf.numPages; i++) {
                const page = await pdf.getPage(i);
                const vp = page.getViewport({ scale: 1 });
                const el = document.createElement('div');
                el.className = 'upac-doc-page';
                el.dataset.index = i - 1;
                el.style.width = baseWidth + 'px';
                el.style.height = (baseWidth * vp.height / vp.width) + 'px';
                container.appendChild(el);
                pages.push({ number: i, el, rendered: false, rendering: false });
                observer.observe(el);
            }
            zoomLabel && (zoomLabel.textContent = Math.round(ZOOMS[zoomIndex] * 100) + ' %');
            // La première page est affichée tout de suite, les suivantes à l'approche du défilement
            if (pages.length) renderPage(pages[0]);
        };

        document.querySelectorAll('[data-doc-zoom]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const next = zoomIndex + parseInt(btn.dataset.docZoom, 10);
                if (!pdf || next < 0 || next >= ZOOMS.length) return;
                zoomIndex = next;
                layout();
            });
        });

        let lastWidth = 0;
        let resizeTimer = null;
        new ResizeObserver(() => {
            const w = availableWidth();
            if (!pdf || Math.abs(w - lastWidth) < 30) return;
            lastWidth = w;
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(layout, 250);
        }).observe(container);

        try {
            pdf = await pdfjsLib.getDocument(container.dataset.src).promise;
            countLabel && (countLabel.textContent = '· ' + pdf.numPages + ' page' + (pdf.numPages > 1 ? 's' : ''));
            lastWidth = availableWidth();
            await layout();
        } catch (error) {
            console.error(error);
            container.innerHTML = '<div class="upac-doc-error">Impossible d\'afficher le document ici. '
                + '<a href="' + container.dataset.src + '" target="_blank" rel="noopener">Ouvrez-le dans un nouvel onglet</a> ou téléchargez-le.</div>';
        }
    </script>
    @endif
</div>
