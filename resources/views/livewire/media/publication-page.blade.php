@section('meta_tags')
    <meta name="description" content="{{ $publication->excerpt(160) ?: $publication->title }}">
    <meta property="og:title" content="{{ $publication->title }}">
    <meta property="og:description" content="{{ $publication->excerpt(160) }}">
    @if($publication->coverUrl())<meta property="og:image" content="{{ $publication->coverUrl() }}">@endif
    <meta property="og:type" content="article">
    <meta name="citation_title" content="{{ $publication->title }}">
    @foreach(preg_split('/\s*(?:;|&| et )\s*/u', (string) $publication->author) as $author)
        @if(trim($author) !== '')<meta name="citation_author" content="{{ trim($author) }}">@endif
    @endforeach
    <meta name="citation_publication_date" content="{{ $publication->published_at->format('Y/m/d') }}">
    @if($publication->journal)<meta name="citation_journal_title" content="{{ $publication->journal }}">@endif
    @if($publication->doi)<meta name="citation_doi" content="{{ $publication->doi }}">@endif
    @if($publication->hasFile())<meta name="citation_pdf_url" content="{{ $publication->fileUrl() }}">@endif
@endsection

@php($pub = $publication)
<div>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="$pub->typeLabel()"
        :title="e($pub->title)"
        :subtitle="$pub->author"
        :image="asset('storage/pages/seed/bibliotheque.jpg')"
        :crumbs="['Médias', 'Publications' => route('media.publications'), \Illuminate\Support\Str::limit($pub->title, 40)]" />

    <main class="upac-md upac-pd">
        <div class="container">
            <div class="upac-pd-grid">
                <div class="upac-pd-main">
                    @if($pub->description)
                        <section class="upac-md-panel">
                            <span class="upac-md-kicker">{{ __('Résumé') }}</span>
                            <div class="upac-pd-abstract">{!! nl2br(e($pub->description)) !!}</div>
                            @if($keywords = $pub->keywordList())
                                <div class="upac-md-chiprow upac-pd-kw">
                                    @foreach($keywords as $kw)
                                        <a href="{{ route('media.publications', ['q' => $kw]) }}">#{{ $kw }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    @endif

                    @if($pub->hasFile() && $pub->isPdf())
                        <section class="upac-pd-viewer" id="lecture">
                            <div class="upac-pd-viewer-head">
                                <span class="upac-md-kicker">{{ __('Lire en ligne') }}</span>
                                <a href="{{ route('media.publication.download', $pub->slug) }}" class="upac-md-copy" rel="nofollow" download><i class="ri-download-2-line"></i> Télécharger @if($size = $pub->fileSize())<small>({{ $size }})</small>@endif</a>
                            </div>
                            <x-document-viewer :url="$pub->fileUrl()" :download-url="route('media.publication.download', $pub->slug)" type="pdf" :title="$pub->typeLabel()" :file-name="$pub->downloadName()" />
                        </section>
                    @endif

                    <section class="upac-md-panel upac-pd-cite" x-data="upacCopy(@js($pub->citation()))">
                        <div class="upac-pd-cite-head">
                            <span class="upac-md-kicker">{{ __('Citer cette publication') }}</span>
                            <button type="button" class="upac-md-copy" :class="{ 'is-done': done }" @click="copy()">
                                <i :class="done ? 'ri-check-line' : 'ri-file-copy-line'"></i> <span x-text="done ? 'Copiée !' : 'Copier'"></span>
                            </button>
                        </div>
                        <blockquote>{{ $pub->citation() }}</blockquote>
                    </section>

                    <x-upac-share :url="url()->current()" :title="$pub->title" />
                </div>

                <aside class="upac-pd-side">
                    <div class="upac-md-panel upac-pd-card">
                        <div class="upac-pd-cover">
                            @if($pub->coverUrl())
                                <img src="{{ $pub->coverUrl() }}" alt="Couverture : {{ $pub->title }}">
                            @else
                                <span class="upac-pub-cover-ph"><i class="{{ $pub->typeIcon() }}"></i><small>{{ $pub->published_at->format('Y') }}</small></span>
                            @endif
                        </div>
                        <div class="upac-pd-actions">
                            @if($pub->hasFile() && $pub->isPdf())
                                <a href="#lecture" class="upac-list-btn is-yellow" onclick="event.preventDefault(); document.getElementById('lecture').scrollIntoView({ behavior: 'smooth', block: 'start' })"><i class="ri-book-read-line"></i> {{ __('Lire le document') }}</a>
                            @endif
                            @if($pub->hasFile())
                                <a href="{{ route('media.publication.download', $pub->slug) }}" class="upac-list-btn" rel="nofollow" download>
                                    <i class="ri-download-2-line"></i> {{ __('Télécharger') }}
                                    <small class="upac-pd-size">{{ strtoupper(pathinfo($pub->file, PATHINFO_EXTENSION)) }}@if($size = $pub->fileSize()) · {{ $size }}@endif</small>
                                </a>
                            @endif
                            @if($pub->external_url)
                                <a href="{{ $pub->external_url }}" class="upac-list-btn" target="_blank" rel="noopener"><i class="ri-external-link-line"></i> {{ __('Voir chez l\'éditeur') }}</a>
                            @endif
                        </div>
                        <dl class="upac-pd-facts">
                            <div><dt>{{ __('Type') }}</dt><dd>{{ $pub->typeLabel() }}</dd></div>
                            <div><dt>{{ __('Parution') }}</dt><dd>{{ $pub->published_at->translatedFormat('d F Y') }}</dd></div>
                            @if($pub->author)<div><dt>Auteur(s)</dt><dd>{{ $pub->author }}</dd></div>@endif
                            @if($pub->journal)<div><dt>{{ __('Revue / éditeur') }}</dt><dd>{{ $pub->journal }}</dd></div>@endif
                            @if($pub->volume || $pub->issue)<div><dt>{{ __('Volume / n°') }}</dt><dd>{{ collect([$pub->volume ? 'vol. ' . $pub->volume : null, $pub->issue ? 'n° ' . $pub->issue : null])->filter()->join(', ') }}</dd></div>@endif
                            @if($pub->pages)<div><dt>{{ __('Pages') }}</dt><dd>{{ $pub->pages }}</dd></div>@endif
                            @if($pub->isbn)<div><dt>{{ __('ISBN / ISSN') }}</dt><dd>{{ $pub->isbn }}</dd></div>@endif
                            @if($pub->doiUrl())<div><dt>{{ __('DOI') }}</dt><dd><a href="{{ $pub->doiUrl() }}" target="_blank" rel="noopener">{{ $pub->doi }}</a></dd></div>@endif
                            @if($pub->department)<div><dt>{{ __('Filière') }}</dt><dd><a href="{{ route('filiere', $pub->department->slug) }}">{{ $pub->department->name }}</a></dd></div>@endif
                            <div><dt>{{ __('Consultations') }}</dt><dd>{{ number_format($pub->views_count, 0, ',', ' ') }}</dd></div>
                            @if($pub->hasFile())<div><dt>{{ __('Téléchargements') }}</dt><dd>{{ number_format($pub->downloads_count, 0, ',', ' ') }}</dd></div>@endif
                        </dl>
                    </div>
                </aside>
            </div>

            @if($related->isNotEmpty())
                <section class="upac-pd-related">
                    <div class="upac-md-head">
                        <div>
                            <span class="upac-md-kicker">{{ __('Pour aller plus loin') }}</span>
                            <h2>{{ __('Publications similaires') }}</h2>
                        </div>
                        <a href="{{ route('media.publications') }}" class="upac-list-btn">{{ __('Toutes les publications') }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                    <div class="upac-md-grid">
                        @foreach($related as $r)
                            <article class="upac-md-card">
                                <a href="{{ route('media.publication', $r->slug) }}" class="upac-md-card-link" aria-label="{{ $r->title }}"></a>
                                <div class="upac-md-card-body">
                                    <div class="upac-md-meta"><span><i class="{{ $r->typeIcon() }}"></i> {{ $r->typeLabel() }}</span><span>{{ $r->published_at->format('Y') }}</span></div>
                                    <h3><a href="{{ route('media.publication', $r->slug) }}">{{ $r->title }}</a></h3>
                                    @if($r->author)<p>{{ $r->author }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
        <div class="container" style="padding-bottom: 70px;">
            <div style="max-width: 860px;"><livewire:components.comments type="publication" :target-id="$pub->id" :key="'cmt-publication-' . $pub->id" /></div>
        </div>
    </main>

    <style>
        .upac-pd { padding: 70px 0 90px; }
        .upac-pd-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; align-items: start; gap: 34px; }
        .upac-pd-main { display: grid; gap: 26px; min-width: 0; }
        .upac-pd-main > * { min-width: 0; }
        .upac-pd-abstract { margin-top: 14px; color: var(--upac-ink); font-size: 16.5px; line-height: 1.85; text-align: justify; }
        .upac-pd-kw { margin-top: 20px; }
        .upac-pd-cite-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
        .upac-pd-cite blockquote { margin: 0; padding: 18px 20px; border-left: 4px solid var(--upac-yellow); border-radius: 0 12px 12px 0; background: var(--upac-cream); font-family: Georgia, serif; font-size: 15.5px; line-height: 1.7; color: var(--upac-ink); word-break: break-word; }
        .upac-pd-side { position: sticky; top: 110px; }
        .upac-pd-card { padding: 22px; }
        .upac-pd-cover { width: 70%; margin: -60px auto 20px; aspect-ratio: 3 / 4; overflow: hidden; border-radius: 14px; box-shadow: 0 30px 50px -24px rgba(0, 31, 56, .7); }
        .upac-pd-cover img { width: 100%; height: 100%; object-fit: cover; }
        .upac-pub-cover-ph { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; height: 100%; background: linear-gradient(160deg, var(--upac-blue), var(--upac-navy)); color: var(--upac-yellow); font-size: 52px; }
        .upac-pub-cover-ph small { color: rgba(255,255,255,.75); font-size: 15px; font-weight: 700; letter-spacing: 2px; }
        .upac-pd-actions { display: grid; gap: 10px; margin-bottom: 20px; }
        .upac-pd-actions .upac-list-btn { justify-content: center; }
        .upac-pd-size { font-size: 12px; font-weight: 600; opacity: .75; }
        .upac-pd-viewer { scroll-margin-top: 110px; }
        .upac-pd-viewer-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
        .upac-pd-viewer-head small { font-weight: 600; opacity: .7; }
        .upac-pd-facts { display: grid; margin: 0; }
        .upac-pd-facts div { display: grid; grid-template-columns: 110px 1fr; gap: 10px; padding: 11px 0; border-top: 1px solid var(--upac-line); font-size: 14px; }
        .upac-pd-facts dt { color: var(--upac-muted); font-weight: 600; }
        .upac-pd-facts dd { margin: 0; color: var(--upac-ink); font-weight: 600; word-break: break-word; }
        .upac-pd-facts a { color: var(--upac-blue); }
        .upac-pd-related { margin-top: 80px; }
        @media (max-width: 991px) {
            .upac-pd-grid { grid-template-columns: 1fr; }
            .upac-pd-side { position: static; order: -1; }
            .upac-pd-cover { width: 180px; margin-top: 0; }
        }
    </style>
</div>
