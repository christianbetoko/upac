{{-- Carte d'une ressource de marque téléchargeable --}}
@php($preview = $asset->previewUrl())
<article class="upac-br-asset">
    <div class="upac-br-preview is-{{ $asset->preview_background ?: 'light' }}">
        @if($preview)
            <img src="{{ $preview }}" alt="{{ $asset->title }}" loading="lazy">
        @else
            <i class="{{ match ($asset->extension()) { 'pdf' => 'ri-file-pdf-2-line', 'zip' => 'ri-folder-zip-line', 'ppt', 'pptx' => 'ri-slideshow-line', 'doc', 'docx' => 'ri-file-word-line', default => 'ri-file-line' } }}" aria-hidden="true"></i>
        @endif
    </div>
    <div class="upac-br-asset-body">
        <h3>{{ $asset->title }}</h3>
        @if($asset->description)<p>{{ $asset->description }}</p>@endif
        <span class="upac-br-asset-meta">{{ strtoupper($asset->extension()) }}@if($asset->fileSize()) · {{ $asset->fileSize() }}@endif</span>
        <a href="{{ route('media.brand.download', $asset) }}" class="upac-br-dl" rel="nofollow"><i class="ri-download-2-line"></i> Télécharger</a>
    </div>
</article>
