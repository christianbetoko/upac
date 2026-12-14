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

                        @if($communique->hasDocument() && $communique->isReadableOnline())
                            <x-document-viewer class="mt-40"
                                :url="$communique->documentUrl()"
                                :download-url="route('communique-download', $communique->slug)"
                                :type="$communique->isPdf() ? 'pdf' : 'image'"
                                title="Document officiel" />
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
    </script>

</div>
