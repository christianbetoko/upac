{{--
    Lecteur de document intégré : PDF (rendu avec PDF.js, fonctionne aussi sur mobile) ou image.
    Utilisation : <x-document-viewer :url="..." :download-url="..." type="pdf|image" title="..." />
--}}
@props([
    'url',
    'downloadUrl' => null,
    'type' => 'pdf',
    'title' => 'Document',
    'fileName' => null,
])

@php($viewerId = 'upac-doc-' . substr(md5($url), 0, 8))

<div {{ $attributes->merge(['class' => 'upac-doc-viewer']) }} id="{{ $viewerId }}" data-upac-viewer wire:ignore>
    <div class="upac-doc-toolbar">
        <span class="upac-doc-title">
            <i class="{{ $type === 'pdf' ? 'ri-file-pdf-2-line' : 'ri-image-line' }}"></i>
            <span>
                {{ $title }}
                @if($type === 'pdf')
                    <span class="upac-doc-pages-count" data-doc-count></span>
                @endif
                @if($fileName)
                    <small class="upac-doc-filename">{{ $fileName }}</small>
                @endif
            </span>
        </span>
        <span class="upac-doc-tools">
            @if($type === 'pdf')
            <button type="button" data-doc-zoom="-1" title="Dézoomer" aria-label="Dézoomer"><i class="ri-zoom-out-line"></i></button>
            <span class="upac-doc-zoom" data-doc-zoom-label>100 %</span>
            <button type="button" data-doc-zoom="1" title="Zoomer" aria-label="Zoomer"><i class="ri-zoom-in-line"></i></button>
            @endif
            <button type="button" data-doc-fullscreen title="Plein écran" aria-label="Plein écran"><i class="ri-fullscreen-line"></i></button>
            <a href="{{ $url }}" target="_blank" rel="noopener" title="Ouvrir dans un nouvel onglet" aria-label="Ouvrir dans un nouvel onglet"><i class="ri-external-link-line"></i></a>
            @if($downloadUrl)
            <a href="{{ $downloadUrl }}" title="Télécharger" aria-label="Télécharger"><i class="ri-download-2-line"></i></a>
            @endif
        </span>
    </div>

    @if($type === 'pdf')
        <div class="upac-doc-pages" data-doc-pages data-src="{{ $url }}" data-lenis-prevent>
            <div class="upac-doc-loading">
                <div class="upac-doc-spinner"></div>
                Chargement du document…
            </div>
        </div>
    @else
        <div class="upac-doc-pages">
            <a href="{{ $url }}" target="_blank" rel="noopener">
                <img src="{{ $url }}" alt="{{ $title }}" class="upac-doc-image" loading="lazy">
            </a>
        </div>
    @endif
</div>

@once
<style>
    .upac-doc-viewer { background: #fff; border-radius: 15px; overflow: hidden; border: 1px solid var(--rs-border-primary, #e5e5e5); box-shadow: 0 20px 50px -25px rgba(0, 58, 101, .35); }
    .upac-doc-viewer:fullscreen { border-radius: 0; display: flex; flex-direction: column; }
    .upac-doc-viewer:fullscreen .upac-doc-pages { max-height: none; flex: 1; }
    .upac-doc-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 18px; background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; flex-wrap: wrap; }
    .upac-doc-title { font-weight: 600; display: flex; align-items: center; gap: 10px; line-height: 1.3; }
    .upac-doc-title > i { font-size: 22px; color: var(--rs-theme-yellow, var(--upac-yellow)); }
    .upac-doc-pages-count { font-weight: 400; opacity: .8; font-size: 14px; }
    .upac-doc-filename { display: block; font-weight: 400; opacity: .7; font-size: 12px; }
    .upac-doc-tools { display: flex; align-items: center; gap: 6px; }
    .upac-doc-tools button, .upac-doc-tools a { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; background: rgba(255,255,255,.12); color: #fff; border: 0; font-size: 18px; transition: background .2s, transform .2s; }
    .upac-doc-tools button:hover, .upac-doc-tools a:hover { background: rgba(255,255,255,.28); color: #fff; transform: translateY(-1px); }
    .upac-doc-zoom { min-width: 52px; text-align: center; font-size: 14px; }
    .upac-doc-pages { background: #525659; padding: 20px; max-height: 85vh; overflow: auto; text-align: center; }
    .upac-doc-page { margin: 0 auto 20px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.35); position: relative; }
    .upac-doc-page:last-child { margin-bottom: 0; }
    .upac-doc-page canvas { display: block; width: 100%; height: 100%; }
    .upac-doc-image { max-width: 100%; height: auto; box-shadow: 0 2px 10px rgba(0,0,0,.35); background: #fff; }
    .upac-doc-loading { color: #fff; padding: 60px 0; display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .upac-doc-error { background: #fff; padding: 30px; border-radius: 8px; color: var(--rs-text-primary, #4C4C4C); }
    .upac-doc-spinner { width: 32px; height: 32px; border: 3px solid rgba(255,255,255,.25); border-top-color: #fff; border-radius: 50%; animation: upac-doc-spin 1s linear infinite; }
    @keyframes upac-doc-spin { to { transform: rotate(360deg); } }
</style>

<script>
    // Plein écran (délégation : fonctionne pour tous les lecteurs de la page)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-doc-fullscreen]');
        if (!btn) return;
        const viewer = btn.closest('[data-upac-viewer]');
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else if (viewer.requestFullscreen) {
            viewer.requestFullscreen();
        }
    });
</script>

<script type="module">
    import * as pdfjsLib from 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs';
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';

    const ZOOMS = [0.5, 0.75, 1, 1.25, 1.5, 2, 2.5];

    const initViewer = async (viewer) => {
        const container = viewer.querySelector('[data-doc-pages][data-src]');
        if (!container || container.dataset.ready) return;
        container.dataset.ready = '1';

        const countLabel = viewer.querySelector('[data-doc-count]');
        const zoomLabel = viewer.querySelector('[data-doc-zoom-label]');
        let zoomIndex = 2;
        let pdf = null;
        let pages = [];

        const availableWidth = () => Math.max(container.clientWidth - 40, 200);

        const renderPage = async (item) => {
            if (!item || item.rendered || item.rendering) return;
            item.rendering = true;
            const page = await pdf.getPage(item.number);
            const viewport = page.getViewport({ scale: item.el.clientWidth / page.getViewport({ scale: 1 }).width });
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

        // Les pages sont dessinées à l'approche du défilement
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
                const vp = (await pdf.getPage(i)).getViewport({ scale: 1 });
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
            renderPage(pages[0]);
        };

        viewer.querySelectorAll('[data-doc-zoom]').forEach((btn) => {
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
            const link = document.createElement('a');
            link.href = container.dataset.src;
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = 'Ouvrez-le dans un nouvel onglet';
            const box = document.createElement('div');
            box.className = 'upac-doc-error';
            box.append('Impossible d\'afficher le document ici. ', link, ' ou téléchargez-le.');
            container.replaceChildren(box);
        }
    };

    document.querySelectorAll('[data-upac-viewer]').forEach(initViewer);
</script>
@endonce
