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
            <span class="upac-doc-pageno" data-doc-pageno aria-live="polite"></span>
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

@include('partials.upac-doc-viewer-assets')
