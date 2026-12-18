@php
    $pageUrl = route('communique-details', $communique->slug);
    $date = $communique->published_at;
@endphp

<div>
@section('meta_tags')
    <meta name="description" content="{{ $communique->excerpt(160) }}">
    <meta property="og:title" content="{{ $communique->title }}">
    <meta property="og:description" content="{{ $communique->excerpt(160) }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta name="twitter:title" content="{{ $communique->title }}">
    <meta name="twitter:description" content="{{ $communique->excerpt(160) }}">
    <meta name="twitter:card" content="summary">
@endsection

<main class="upac-art upac-com">
    <div class="upac-art-progress" aria-hidden="true"></div>

    <x-upac-hero
        class="upac-hero--article"
        :kicker="'Communiqué officiel · ' . $communique->categoryLabel()"
        :title="e($communique->title)"
        :image="asset('storage/pages/seed/facade-upac.jpg')"
        :crumbs="['Communiqués' => route('communiques'), Str::limit($communique->title, 40)]">
        <div class="upac-art-meta">
            @if($date)<span><i class="ri-calendar-line" aria-hidden="true"></i> {{ __('Publié le :date', ['date' => $date->translatedFormat('d F Y')]) }}</span>@endif
            @if($communique->reference)<span><i class="ri-hashtag" aria-hidden="true"></i> {{ $communique->reference }}</span>@endif
            @if($communique->hasDocument())<span><i class="ri-attachment-2" aria-hidden="true"></i> {{ __('Document joint') }}</span>@endif
            @if($communique->views_count)<span><i class="ri-eye-line" aria-hidden="true"></i> {{ number_format($communique->views_count, 0, ',', ' ') }} consultation{{ $communique->views_count > 1 ? 's' : '' }}</span>@endif
        </div>
    </x-upac-hero>

    <section class="upac-art-body">
        <div class="container">
            <div class="upac-art-layout">
                <div>
                    <!-- Le communiqué, présenté comme un document officiel -->
                    <article class="upac-com-paper" data-upac-article>
                        <header class="upac-com-letterhead">
                            <div class="upac-com-brand">
                                @if($enterprise?->logo_without_bg)
                                    <img src="{{ asset('storage/' . $enterprise->logo_without_bg) }}" alt="" width="64" height="64">
                                @endif
                                <div>
                                    <strong>{{ __('Université Panafricaine du Congo') }}</strong>
                                    <small>{{ $communique->categoryLabel() }}</small>
                                </div>
                            </div>
                            <div class="upac-com-ref">
                                @if($communique->reference)<span>{{ __('Réf.') }} <b>{{ $communique->reference }}</b></span>@endif
                                @if($date)<span>Kinshasa, le {{ $date->translatedFormat('d F Y') }}</span>@endif
                            </div>
                        </header>

                        <div class="upac-com-head">
                            <h2 class="upac-com-title">{{ $communique->title }}</h2>
                            <span class="upac-com-stamp" aria-hidden="true">{{ __('Officiel') }}</span>
                        </div>

                        @if($communique->summary)
                            <p class="upac-art-lead">{{ $communique->summary }}</p>
                        @endif

                        @if($communique->content)
                            <div class="upac-prose">{!! \App\Support\SafeHtml::clean($communique->content) !!}</div>
                        @endif

                        @if($communique->signatory)
                            <div class="upac-com-sign">
                                <span>Fait à Kinshasa{{ $date ? ', le ' . $date->translatedFormat('d F Y') : '' }}</span>
                                <strong>{{ $communique->signatory }}</strong>
                            </div>
                        @endif

                        <div class="upac-art-foot">
                            <a href="{{ route('communiques') }}" class="upac-art-tag"><i class="ri-arrow-left-line" aria-hidden="true"></i> {{ __('Tous les communiqués') }}</a>
                            <x-upac-share :url="$pageUrl" :title="$communique->title" />
                        </div>
                    </article>

                    <livewire:components.comments type="communique" :target-id="$communique->id" :key="'cmt-com-' . $communique->id" />

                    @if($communique->hasDocument() && $communique->isReadableOnline())
                        <div class="upac-com-viewer">
                            <x-document-viewer
                                :url="$communique->documentUrl()"
                                :download-url="route('communique-download', $communique->slug)"
                                :type="$communique->isPdf() ? 'pdf' : 'image'"
                                title="{{ __('Document officiel') }}" />
                        </div>
                    @endif
                </div>

                <aside class="upac-art-side">
                    @if($communique->hasDocument())
                        <div class="upac-art-box upac-com-dl">
                            <i class="{{ $communique->isPdf() ? 'ri-file-pdf-2-line' : 'ri-file-text-line' }}" aria-hidden="true"></i>
                            <strong>{{ __('Document officiel') }}</strong>
                            <small>{{ $communique->document_name ?: Str::upper($communique->documentExtension()) }}@if($communique->downloads_count) · {{ $communique->downloads_count }} téléchargement{{ $communique->downloads_count > 1 ? 's' : '' }}@endif</small>
                            <a href="{{ route('communique-download', $communique->slug) }}" class="upac-com-dl-btn"><i class="ri-download-2-line" aria-hidden="true"></i> {{ __('Télécharger') }}</a>
                            <a href="{{ $communique->documentUrl() }}" target="_blank" rel="noopener" class="upac-com-dl-link">{{ __('Ouvrir dans un nouvel onglet') }} <i class="ri-external-link-line" aria-hidden="true"></i></a>
                        </div>
                    @endif

                    <div class="upac-art-box">
                        <h3><i class="ri-information-line" aria-hidden="true"></i> {{ __('Informations') }}</h3>
                        <ul class="upac-art-facts">
                            @if($date)<li><i class="ri-calendar-event-line" aria-hidden="true"></i><span><small>{{ __('Date de publication') }}</small><strong>{{ ucfirst($date->translatedFormat('l d F Y')) }}</strong></span></li>@endif
                            @if($communique->reference)<li><i class="ri-hashtag" aria-hidden="true"></i><span><small>{{ __('Référence') }}</small><strong>{{ $communique->reference }}</strong></span></li>@endif
                            <li><i class="ri-folder-3-line" aria-hidden="true"></i><span><small>{{ __('Catégorie') }}</small><strong>{{ $communique->categoryLabel() }}</strong></span></li>
                            @if($communique->signatory)<li><i class="ri-quill-pen-line" aria-hidden="true"></i><span><small>{{ __('Signataire') }}</small><strong>{{ $communique->signatory }}</strong></span></li>@endif
                        </ul>
                    </div>

                    <div class="upac-art-box">
                        <x-upac-share :url="$pageUrl" :title="$communique->title" label="Partager le communiqué" />
                    </div>

                    @if($recent->isNotEmpty())
                        <div class="upac-art-box">
                            <h3><i class="ri-megaphone-line" aria-hidden="true"></i> {{ __('Autres communiqués') }}</h3>
                            <ul class="upac-com-list">
                                @foreach($recent as $other)
                                    <li wire:key="com-{{ $other->id }}">
                                        <a href="{{ route('communique-details', $other->slug) }}">
                                            @if($other->published_at)
                                                <span class="upac-com-list-date"><b>{{ $other->published_at->format('d') }}</b><small>{{ $other->published_at->translatedFormat('M') }}</small></span>
                                            @endif
                                            <span class="upac-com-list-text">
                                                <strong>{{ $other->title }}</strong>
                                                <small>{{ $other->categoryLabel() }}</small>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('communiques') }}" class="upac-com-dl-link">{{ __('Voir tous les communiqués') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                        </div>
                    @endif

                    <livewire:components.newsletter-form variant="card" source="communique" :key="'nl-com-' . $communique->id" />
                </aside>
            </div>
        </div>
    </section>

    @include('partials.upac-article-styles')
    <style>
        .upac-com .upac-art-side { margin-top: -110px; position: sticky; }
        .upac-com-paper { position: relative; z-index: 2; margin-top: -110px; padding: clamp(26px, 5vw, 60px); border-radius: 30px; background: #fff; box-shadow: 0 40px 80px -50px rgba(0,31,56,.6); overflow: hidden; }
        .upac-com-paper::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 6px; background: linear-gradient(90deg, var(--blue) 0 70%, var(--yellow) 70%); }
        .upac-com-letterhead { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px; padding-bottom: 24px; margin-bottom: 34px; border-bottom: 2px solid var(--upac-mist); }
        .upac-com-brand { display: flex; align-items: center; gap: 14px; }
        .upac-com-brand img { flex: none; object-fit: contain; }
        .upac-com-brand strong { display: block; color: var(--ink); font-family: var(--rs-ff-title); font-size: 18px; line-height: 1.25; }
        .upac-com-brand small { display: block; margin-top: 2px; color: var(--blue); font-size: 12.5px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; }
        .upac-com-ref { display: grid; gap: 3px; text-align: right; color: var(--muted); font-size: 14px; }
        .upac-com-ref b { color: var(--ink); }
        .upac-com-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; }
        .upac-com-stamp { flex: none; margin-top: 6px; padding: 8px 18px; border: 3px solid rgba(214, 69, 69, .55); border-radius: 10px; color: rgba(214, 69, 69, .6); font-family: var(--rs-ff-title); font-size: 18px; font-weight: 800; letter-spacing: 4px; text-transform: uppercase; transform: rotate(-12deg); pointer-events: none; }
        .upac-com-title { margin: 0 0 24px; font-size: clamp(24px, 2.8vw, 34px); line-height: 1.25; color: var(--ink); }
        .upac-com-sign { display: grid; justify-items: end; gap: 4px; margin-top: 40px; text-align: right; }
        .upac-com-sign span { color: var(--muted); font-size: 14.5px; font-style: italic; }
        .upac-com-sign strong { position: relative; padding-top: 34px; color: var(--ink); font-size: 17px; }
        .upac-com-sign strong::before { content: ""; position: absolute; right: 0; top: 18px; width: 160px; border-top: 1.5px solid #cfdbe7; }
        .upac-com-viewer { margin-top: 30px; }

        .upac-com-dl { display: grid; justify-items: start; gap: 4px; background: linear-gradient(140deg, var(--navy), var(--blue)); color: #fff; }
        .upac-com-dl > i { display: grid; place-items: center; width: 52px; height: 52px; margin-bottom: 8px; border-radius: 16px; background: var(--yellow); color: var(--navy); font-size: 26px; }
        .upac-com-dl strong { font-size: 18px; }
        .upac-com-dl small { color: rgba(255,255,255,.7); font-size: 13px; word-break: break-word; }
        .upac-com-dl-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; margin-top: 14px; padding: 13px; border-radius: 50px; background: var(--yellow); color: var(--navy); font-weight: 700; transition: background-color .25s; }
        .upac-com-dl-btn:hover { background: #fff; color: var(--navy); }
        .upac-com-dl-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; font-size: 14px; font-weight: 700; color: var(--blue); }
        .upac-com-dl .upac-com-dl-link { color: rgba(255,255,255,.85); }
        .upac-com-dl .upac-com-dl-link:hover { color: var(--yellow); }

        .upac-com-list { margin: 0; padding: 0; list-style: none; }
        .upac-com-list li + li { border-top: 1px solid var(--upac-mist); }
        .upac-com-list a { display: flex; gap: 12px; align-items: flex-start; padding: 11px 0; color: var(--ink); }
        .upac-com-list-date { flex: none; display: grid; place-items: center; width: 48px; padding: 5px 0; border-radius: 12px; background: var(--cream); line-height: 1.1; }
        .upac-com-list-date b { font-size: 17px; } .upac-com-list-date small { font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--blue); }
        .upac-com-list-text strong { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 14.5px; line-height: 1.4; transition: color .2s; }
        .upac-com-list-text small { display: block; margin-top: 2px; color: var(--muted); font-size: 12.5px; }
        .upac-com-list a:hover strong { color: var(--blue); }

        @media (max-width: 991px) { .upac-com .upac-art-side { margin-top: 30px; } }
        @media (max-width: 575px) {
            .upac-com-paper { margin-top: -70px; border-radius: 22px; }
            .upac-com-stamp { font-size: 12px; padding: 5px 10px; letter-spacing: 2px; }
            .upac-com-ref { text-align: left; }
        }
    </style>
</main>
</div>
