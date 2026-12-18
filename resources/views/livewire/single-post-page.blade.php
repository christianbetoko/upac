@php
    $cover = $post->image_cover ? asset('storage/' . $post->image_cover) : asset('storage/pages/seed/facade-upac.jpg');
    $postUrl = fn ($p) => \App\Livewire\SinglePostPage::url($p);
    $coverOf = fn ($p) => $p->image_cover ? asset('storage/' . $p->image_cover) : asset('storage/pages/seed/facade-upac.jpg');
    $date = $post->published_at ?? $post->created_at;
    $category = $post->subCategory;
    $authorName = $post->author?->name;
    $shareUrl = url()->current();
@endphp

<div class="upac-art">
@section('meta_tags')
    <meta name="description" content="{{ $excerpt }}">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $excerpt }}">
    <meta property="og:image" content="{{ $cover }}">
    <meta property="og:url" content="{{ $shareUrl }}">
    <meta property="og:type" content="article">
    <meta property="article:published_time" content="{{ $date?->toIso8601String() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $post->title }}">
    <meta name="twitter:description" content="{{ $excerpt }}">
    <meta name="twitter:image" content="{{ $cover }}">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => Str::limit($post->title, 110, ''),
        'image' => [$cover],
        'datePublished' => $date?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'author' => $authorName ? ['@type' => 'Person', 'name' => $authorName] : ['@type' => 'Organization', 'name' => 'Université Panafricaine du Congo'],
        'publisher' => ['@type' => 'Organization', 'name' => 'Université Panafricaine du Congo'],
        'mainEntityOfPage' => $shareUrl,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

    <div class="upac-art-progress" aria-hidden="true"></div>

    <x-upac-hero
        class="upac-hero--article"
        :kicker="$category?->name ?? 'Actualité'"
        :title="e($post->title)"
        :image="$cover"
        :crumbs="['Actualités' => route('blog'), Str::limit($post->title, 40)]">
        <div class="upac-art-meta">
            @if($authorName)
                <span><b class="upac-art-avatar">{{ Str::upper(Str::substr($authorName, 0, 1)) }}</b> {{ $authorName }}</span>
            @endif
            @if($date)
                <span><i class="ri-calendar-line" aria-hidden="true"></i> {{ $date->translatedFormat('d F Y') }}</span>
            @endif
            <span><i class="ri-time-line" aria-hidden="true"></i> {{ $readingTime }} min de lecture</span>
            @if($post->views_count)
                <span><i class="ri-eye-line" aria-hidden="true"></i> {{ number_format($post->views_count, 0, ',', ' ') }} lecture{{ $post->views_count > 1 ? 's' : '' }}</span>
            @endif
        </div>
    </x-upac-hero>

    <section class="upac-art-body">
        <div class="container">
            <div class="upac-art-layout">
                <div>
                    <figure class="upac-art-cover">
                        <img src="{{ $cover }}" alt="{{ $post->title }}">
                        @if($category)<figcaption>{{ $category->name }}</figcaption>@endif
                    </figure>

                    <article class="upac-art-card" data-upac-article>
                        <div class="upac-prose">
                            {!! $content !!}
                        </div>

                        @if($post->file_path)
                            <a href="{{ asset('storage/' . $post->file_path) }}" target="_blank" rel="noopener" class="upac-art-file">
                                <i class="{{ Str::endsWith(Str::lower($post->file_path), '.pdf') ? 'ri-file-pdf-2-line' : 'ri-file-word-2-line' }}" aria-hidden="true"></i>
                                <span>
                                    <strong>{{ __('Document joint') }}</strong>
                                    <small>{{ Str::upper(pathinfo($post->file_path, PATHINFO_EXTENSION)) }} · Cliquez pour ouvrir ou télécharger</small>
                                </span>
                                <i class="ri-download-2-line" aria-hidden="true"></i>
                            </a>
                        @endif

                        <div class="upac-art-foot">
                            @if($category)
                                <a href="{{ route('blog', ['selected_category' => [$category->id]]) }}" class="upac-art-tag"><i class="ri-price-tag-3-line" aria-hidden="true"></i> {{ $category->name }}</a>
                            @else
                                <span></span>
                            @endif
                            <x-upac-share :url="$shareUrl" :title="$post->title" />
                        </div>
                    </article>

                    <livewire:components.comments type="post" :target-id="$post->id" :key="'cmt-post-' . $post->id" />

                    @if($previous || $next)
                        <nav class="upac-art-nav" aria-label="{{ __('Autres actualités') }}">
                            @if($previous)
                                <a href="{{ $postUrl($previous) }}" wire:navigate>
                                    <small><i class="ri-arrow-left-line" aria-hidden="true"></i> {{ __('Précédent') }}</small>
                                    <strong>{{ $previous->title }}</strong>
                                </a>
                            @endif
                            @if($next)
                                <a href="{{ $postUrl($next) }}" class="is-next" wire:navigate>
                                    <small>{{ __('Suivant') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></small>
                                    <strong>{{ $next->title }}</strong>
                                </a>
                            @endif
                        </nav>
                    @endif
                </div>

                <aside class="upac-art-side">
                    @if(count($toc) >= 2)
                        <div class="upac-art-box upac-art-toc-box">
                            <h3><i class="ri-list-unordered" aria-hidden="true"></i> {{ __('Sommaire') }}</h3>
                            <ul class="upac-art-toc">
                                @foreach($toc as $item)
                                    <li><a href="#{{ $item['id'] }}" class="{{ $item['level'] === 3 ? 'is-sub' : '' }}">{{ $item['text'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="upac-art-box">
                        <h3><i class="ri-information-line" aria-hidden="true"></i> {{ __('En bref') }}</h3>
                        <ul class="upac-art-facts">
                            @if($date)
                                <li><i class="ri-calendar-event-line" aria-hidden="true"></i><span><small>{{ __('Publié le') }}</small><strong>{{ $date->translatedFormat('l d F Y') }}</strong></span></li>
                            @endif
                            @if($category)
                                <li><i class="ri-folder-3-line" aria-hidden="true"></i><span><small>{{ __('Rubrique') }}</small><strong>{{ $category->name }}</strong></span></li>
                            @endif
                            <li><i class="ri-book-open-line" aria-hidden="true"></i><span><small>{{ __('Lecture') }}</small><strong>Environ {{ $readingTime }} minute{{ $readingTime > 1 ? 's' : '' }}</strong></span></li>
                        </ul>
                    </div>

                    <div class="upac-art-box">
                        <x-upac-share :url="$shareUrl" :title="$post->title" label="Partager l'article" />
                    </div>

                    <livewire:components.newsletter-form variant="card" source="article" :key="'nl-post-' . $post->id" />
                </aside>
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="upac-art-more">
            <div class="container">
                <div class="upac-art-more-head">
                    <div>
                        <span>{{ __('À lire aussi') }}</span>
                        <h2>{{ __('D\'autres actualités de l\'UPAC') }}</h2>
                    </div>
                    <a href="{{ route('blog') }}">{{ __('Toutes les actualités') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="upac-art-grid">
                    @foreach($related as $item)
                        <a href="{{ $postUrl($item) }}" class="upac-art-mini" wire:navigate wire:key="rel-{{ $item->id }}">
                            <div class="upac-art-mini-media">
                                <img src="{{ $coverOf($item) }}" alt="" loading="lazy">
                                @if($item->subCategory)<span class="upac-art-mini-badge">{{ $item->subCategory->name }}</span>@endif
                            </div>
                            <div class="upac-art-mini-body">
                                @if($item->published_at)<small><i class="ri-calendar-line" aria-hidden="true"></i> {{ $item->published_at->translatedFormat('d F Y') }}</small>@endif
                                <strong>{{ $item->title }}</strong>
                                <em>{{ __('Lire l\'article') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></em>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.upac-article-styles')
</div>
