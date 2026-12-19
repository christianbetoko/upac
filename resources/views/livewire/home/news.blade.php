{{-- Page d'accueil : actualités & communiqués --}}
@if($posts->isNotEmpty() || $communiques->isNotEmpty())
<section class="upac-hm-section">
    <div class="container">
        <div class="upac-hm-head is-split upac-reveal">
            <div>
                <span class="upac-hm-eyebrow">{{ $home->text('news.eyebrow') }}</span>
                <h2 class="upac-hm-title">@if($posts->isNotEmpty()){{ $home->title('news.title') }}@else{{ __('Les derniers') }} <em>{{ __('communiqués') }}</em>@endif</h2>
            </div>
            <div class="upac-hm-actions">
                @if($posts->isNotEmpty())<a href="{{ route('blog') }}" class="upac-hm-link">{{ __('Toutes les actualités') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>@endif
            </div>
        </div>
        <div class="row g-4">
            @if($posts->isNotEmpty())
                <div class="{{ $communiques->isNotEmpty() ? 'col-lg-8' : 'col-12' }}">
                    <div class="upac-hm-news {{ $communiques->isNotEmpty() ? '' : 'is-wide' }}">
                        @foreach($posts as $post)
                            @php($postUrl = $post->subCategory ? route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug]) : route('blog'))
                            <article class="upac-hm-news-card upac-reveal {{ $loop->first ? 'is-lead' : '' }}" style="--d: {{ $loop->index * 90 }}ms">
                                <a href="{{ $postUrl }}" class="upac-hm-news-thumb">
                                    <img src="{{ $post->image_cover ? asset('storage/' . $post->image_cover) : asset('storage/pages/seed/facade-upac.jpg') }}" alt="{{ $post->title }}" loading="lazy">
                                    @if($post->subCategory)<span>{{ $post->subCategory->name }}</span>@endif
                                </a>
                                <div class="upac-hm-news-body">
                                    <time>{{ ($post->published_at ?? $post->created_at)?->translatedFormat('d F Y') }}</time>
                                    <h3><a href="{{ $postUrl }}">{{ $post->title }}</a></h3>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($communiques->isNotEmpty())
                <div class="{{ $posts->isNotEmpty() ? 'col-lg-4' : 'col-12' }}">
                    <aside class="upac-hm-board upac-reveal {{ $posts->isEmpty() ? 'is-wide' : '' }}" style="--d: 150ms">
                        <div class="upac-hm-board-head">
                            <i class="ri-megaphone-line" aria-hidden="true"></i>
                            <span>{{ __('Communiqués officiels') }}</span>
                        </div>
                        <ul>
                            @foreach($communiques as $communique)
                                <li>
                                    <a href="{{ route('communique-details', $communique->slug) }}">
                                        <span class="upac-hm-board-meta">
                                            @if($communique->is_pinned)<i class="ri-pushpin-2-fill" aria-label="{{ __('Épinglé') }}"></i>@endif
                                            {{ $communique->categoryLabel() }} · {{ $communique->published_at?->translatedFormat('d M Y') }}
                                        </span>
                                        <strong>{{ $communique->title }}</strong>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('communiques') }}" class="upac-hm-board-more">{{ __('Tous les communiqués') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </aside>
                </div>
            @endif
        </div>
    </div>
</section>
@endif
