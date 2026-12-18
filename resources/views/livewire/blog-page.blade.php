@php
    $postUrl = fn ($post) => $post->subCategory ? route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug]) : route('blog');
    $cover = fn ($post) => $post->image_cover ? asset('storage/' . $post->image_cover) : asset('storage/pages/seed/facade-upac.jpg');
    $date = fn ($post) => ($post->published_at ? \Carbon\Carbon::parse($post->published_at) : $post->created_at)?->translatedFormat('d F Y');
    $readTime = fn ($post) => max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 200));
    $excerpt = fn ($post, $n = 150) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $post->content)))), $n);
@endphp

<div>
    <x-upac-hero
        :kicker="__('Actualités')"
        :title="__('La vie de l\'UPAC, <em>au jour le jour</em>')"
        :subtitle="__('Rentrées, conférences, cérémonies, recherche et réussites : suivez l\'actualité de l\'Université Panafricaine du Congo.')"
        :image="asset('storage/pages/seed/amphitheatre.jpg')"
        :crumbs="['Actualités']">
        <div class="upac-hero-stats">
            <span><i class="ri-article-line"></i><strong>{{ $total }}</strong> article{{ $total > 1 ? 's' : '' }}</span>
            <span><i class="ri-price-tag-3-line"></i><strong>{{ $categories->count() }}</strong> rubrique{{ $categories->count() > 1 ? 's' : '' }}</span>
        </div>
    </x-upac-hero>

    <main class="upac-list upac-blog" data-list-top>
        <div class="container">

            {{-- Recherche et rubriques --}}
            <div class="upac-list-toolbar">
                <label class="upac-list-search">
                    <i class="ri-search-line" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.350ms="searchTerm" placeholder="{{ __('Rechercher un article…') }}" aria-label="{{ __('Rechercher un article') }}">
                    @if($searchTerm !== '')
                        <button type="button" wire:click="$set('searchTerm', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                    @endif
                </label>
                @if($categories->isNotEmpty())
                    <div class="upac-list-chips" role="tablist" aria-label="{{ __('Rubriques') }}">
                        <button type="button" wire:click="setCategory" class="{{ empty($categoryIds) ? 'is-active' : '' }}">{{ __('Toutes') }} <span>{{ $total }}</span></button>
                        @foreach($categories as $category)
                            <button type="button" wire:click="setCategory({{ $category->id }})" class="{{ in_array($category->id, $categoryIds) ? 'is-active' : '' }}">{{ $category->name }} <span>{{ $category->posts_count }}</span></button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($filtered)
                <div class="upac-list-result">
                    <span><strong>{{ $posts->total() }}</strong> article{{ $posts->total() > 1 ? 's' : '' }} trouvé{{ $posts->total() > 1 ? 's' : '' }}@if($searchTerm !== '') pour « {{ $searchTerm }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="searchTerm,setCategory,resetFilters,gotoPage,nextPage,previousPage">
                @if($posts->isNotEmpty())

                    @if($featured)
                        <article class="upac-blog-lead upac-list-enter" wire:key="lead-{{ $featured->id }}">
                            <a href="{{ $postUrl($featured) }}" class="upac-blog-lead-media">
                                <img src="{{ $cover($featured) }}" alt="{{ $featured->title }}">
                                <span class="upac-blog-badge"><i class="ri-flashlight-line" aria-hidden="true"></i> {{ __('À la une') }}</span>
                            </a>
                            <div class="upac-blog-lead-body">
                                <div class="upac-blog-meta">
                                    @if($featured->subCategory)<span class="upac-blog-cat">{{ $featured->subCategory->name }}</span>@endif
                                    <span><i class="ri-calendar-line" aria-hidden="true"></i> {{ $date($featured) }}</span>
                                    <span><i class="ri-time-line" aria-hidden="true"></i> {{ $readTime($featured) }} min</span>
                                </div>
                                <h2><a href="{{ $postUrl($featured) }}">{{ $featured->title }}</a></h2>
                                <p>{{ $excerpt($featured, 230) }}</p>
                                <div class="upac-blog-lead-foot">
                                    @if($featured->author)
                                        <span class="upac-blog-author"><span>{{ mb_strtoupper(mb_substr($featured->author->name, 0, 1)) }}</span>{{ $featured->author->name }}</span>
                                    @endif
                                    <a href="{{ $postUrl($featured) }}" class="upac-list-btn">{{ __('Lire l\'article') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </article>
                    @endif

                    <div class="upac-blog-grid">
                        @foreach($posts as $post)
                            @continue($featured && $post->is($featured))
                            <article class="upac-blog-card upac-list-enter" style="animation-delay: {{ ($loop->index % 3) * 70 }}ms" wire:key="post-{{ $post->id }}">
                                <a href="{{ $postUrl($post) }}" class="upac-blog-card-media">
                                    <img src="{{ $cover($post) }}" alt="{{ $post->title }}" loading="lazy">
                                    @if($post->subCategory)<span class="upac-blog-badge">{{ $post->subCategory->name }}</span>@endif
                                </a>
                                <div class="upac-blog-card-body">
                                    <div class="upac-blog-meta">
                                        <span><i class="ri-calendar-line" aria-hidden="true"></i> {{ $date($post) }}</span>
                                        <span><i class="ri-time-line" aria-hidden="true"></i> {{ $readTime($post) }} min</span>
                                    </div>
                                    <h3><a href="{{ $postUrl($post) }}">{{ $post->title }}</a></h3>
                                    <p>{{ $excerpt($post, 120) }}</p>
                                    <a href="{{ $postUrl($post) }}" class="upac-blog-more">{{ __('Lire la suite') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{ $posts->links() }}
                @else
                    <div class="upac-list-empty">
                        <i class="ri-article-line" aria-hidden="true"></i>
                        @if($filtered)
                            <h3>{{ __('Aucun article ne correspond') }}</h3>
                            <p>{{ __('Essayez un autre mot-clé ou une autre rubrique.') }}</p>
                            <button type="button" wire:click="resetFilters" class="upac-list-btn">{{ __('Voir tous les articles') }}</button>
                        @else
                            <h3>{{ __('Les premières actualités arrivent bientôt') }}</h3>
                            <p>{{ __('En attendant, découvrez nos communiqués officiels et nos prochains événements.') }}</p>
                            <a href="{{ route('communiques') }}" class="upac-list-btn">{{ __('Voir les communiqués') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="upac-blog-newsletter">
                <livewire:components.newsletter-form variant="card" source="blog" :key="'nl-blog'" />
            </div>
        </div>
    </main>

    <style>
        .upac-blog-newsletter { margin-top: 70px; }
        .upac-blog-badge { position: absolute; left: 16px; top: 16px; display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; background: var(--yellow); color: var(--navy); font-size: 12.5px; font-weight: 700; }
        .upac-blog-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; font-size: 13.5px; font-weight: 600; color: var(--muted); }
        .upac-blog-meta span { display: inline-flex; align-items: center; gap: 5px; }
        .upac-blog-cat { padding: 5px 12px; border-radius: 20px; background: rgba(0,58,101,.08); color: var(--blue); }

        /* Article à la une */
        .upac-blog-lead { display: grid; grid-template-columns: 1.15fr 1fr; margin-bottom: 34px; border-radius: 30px; overflow: hidden; background: #fff; box-shadow: 0 40px 70px -46px rgba(0,31,56,.6); }
        .upac-blog-lead-media { position: relative; display: block; min-height: 420px; overflow: hidden; }
        .upac-blog-lead-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s cubic-bezier(.2,.8,.2,1); }
        .upac-blog-lead:hover .upac-blog-lead-media img { transform: scale(1.05); }
        .upac-blog-lead-body { display: flex; flex-direction: column; justify-content: center; padding: 50px; }
        .upac-blog-lead h2 { margin: 18px 0 14px; font-size: clamp(26px, 2.6vw, 36px); line-height: 1.2; }
        .upac-blog-lead h2 a { color: var(--ink); }
        .upac-blog-lead h2 a:hover { color: var(--blue); }
        .upac-blog-lead p { margin: 0 0 28px; font-size: 16.5px; line-height: 1.7; color: var(--muted); }
        .upac-blog-lead-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-top: auto; }
        .upac-blog-author { display: inline-flex; align-items: center; gap: 10px; font-weight: 700; color: var(--ink); }
        .upac-blog-author > span { display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border-radius: 50%; background: var(--blue); color: var(--yellow); font-size: 15px; }

        /* Grille */
        .upac-blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 26px; }
        .upac-blog-card { display: flex; flex-direction: column; border-radius: 24px; overflow: hidden; background: #fff; border: 1px solid rgba(0,31,56,.05); transition: transform .45s cubic-bezier(.2,.8,.2,1), box-shadow .45s; }
        .upac-blog-card:hover { transform: translateY(-8px); box-shadow: 0 34px 60px -36px rgba(0,31,56,.55); }
        .upac-blog-card-media { position: relative; display: block; aspect-ratio: 16 / 10; overflow: hidden; }
        .upac-blog-card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
        .upac-blog-card:hover .upac-blog-card-media img { transform: scale(1.07); }
        .upac-blog-card-body { display: flex; flex-direction: column; flex: 1; padding: 24px 26px 26px; }
        .upac-blog-card h3 { margin: 12px 0 10px; font-size: 20px; line-height: 1.35; }
        .upac-blog-card h3 a { color: var(--ink); background: linear-gradient(var(--yellow), var(--yellow)) 0 100% / 0 2px no-repeat; transition: background-size .4s; }
        .upac-blog-card:hover h3 a { background-size: 100% 2px; }
        .upac-blog-card p { margin: 0 0 18px; font-size: 15px; line-height: 1.6; color: var(--muted); }
        .upac-blog-more { display: inline-flex; align-items: center; gap: 6px; margin-top: auto; font-weight: 700; color: var(--blue); }
        .upac-blog-more i { transition: transform .3s; }
        .upac-blog-card:hover .upac-blog-more i { transform: translate(3px, -3px); }

        @media (max-width: 1199px) { .upac-blog-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 991px) {
            .upac-blog-lead { grid-template-columns: 1fr; }
            .upac-blog-lead-media { min-height: 0; aspect-ratio: 16 / 9; }
            .upac-blog-lead-body { padding: 30px; }
        }
        @media (max-width: 767px) {
            .upac-blog-grid { grid-template-columns: 1fr; gap: 20px; }
            .upac-blog-lead { border-radius: 24px; }
            .upac-blog-lead-body { padding: 24px; }
        }
    </style>
</div>
