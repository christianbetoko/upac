@section('meta_tags')
    <meta name="description" content="{{ $podcast->excerpt(160) ?: $podcast->title }}">
    <meta property="og:title" content="{{ $podcast->title }} - U.PA.C">
    <meta property="og:description" content="{{ $podcast->excerpt(160) }}">
    @if($podcast->coverUrl())<meta property="og:image" content="{{ $podcast->coverUrl() }}">@endif
    <meta property="og:type" content="{{ $podcast->audioUrl() ? 'music.song' : 'video.other' }}">
    @if($podcast->audioUrl())<meta property="og:audio" content="{{ $podcast->audioUrl() }}">@endif
@endsection

@php($ep = $podcast)
<div>
    @include('partials.upac-media')
    @include('partials.upac-article-styles')

    <section class="upac-pp-hero">
        <div class="upac-pp-hero-bg" @if($ep->coverUrl()) style="background-image: url('{{ $ep->coverUrl() }}')" @endif></div>
        <div class="container">
            <nav class="upac-pp-crumbs" aria-label="{{ __('Fil d\'Ariane') }}">
                <a href="{{ route('home') }}">{{ __('Accueil') }}</a><i class="ri-arrow-right-s-line"></i>
                <a href="{{ route('media.podcasts') }}">Podcasts &amp; interviews</a><i class="ri-arrow-right-s-line"></i>
                <span>{{ $ep->label() }}</span>
            </nav>
            <div class="upac-pp-head">
                <div class="upac-pp-cover">
                    @if($ep->coverUrl())<img src="{{ $ep->coverUrl() }}" alt="">@else<span class="upac-pc-ph"><i class="ri-mic-2-line"></i></span>@endif
                </div>
                <div class="upac-pp-info">
                    <span class="upac-pp-kicker"><i class="{{ $ep->type === 'podcast' ? 'ri-headphone-line' : 'ri-mic-2-line' }}"></i> {{ $ep->label() }}</span>
                    <h1>{{ $ep->title }}</h1>
                    <div class="upac-pp-meta">
                        <span><i class="ri-calendar-line"></i> {{ $ep->published_at->translatedFormat('d F Y') }}</span>
                        @if($ep->duration)<span><i class="ri-time-line"></i> {{ $ep->duration }}</span>@endif
                        @if($ep->host_name)<span><i class="ri-mic-line"></i> {{ __('Animé par :name', ['name' => $ep->host_name]) }}</span>@endif
                    </div>
                    @if(! $ep->isVideo())
                        <div class="upac-pp-player">
                            @include('livewire.media.partials.podcast-player', ['episode' => $ep, 'onPlay' => '$wire.played()'])
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <main class="upac-md upac-pp">
        <div class="container">
            <div class="upac-pp-grid">
                <div class="upac-pp-main">
                    @if($ep->isVideo())
                        @include('livewire.media.partials.podcast-player', ['episode' => $ep])
                    @endif

                    @if($ep->summary)
                        <p class="upac-pp-lead">{{ $ep->summary }}</p>
                    @endif

                    @if($ep->content)
                        <section class="upac-md-panel upac-pp-notes">
                            <span class="upac-md-kicker">{{ __('Notes de l\'épisode') }}</span>
                            <div class="upac-prose">{!! str($ep->content)->sanitizeHtml() !!}</div>
                        </section>
                    @endif

                    <x-upac-share :url="url()->current()" :title="$ep->title" />

                    @if($previous || $next)
                        <nav class="upac-pp-nav" aria-label="{{ __('Épisodes') }}">
                            @if($previous)
                                <a href="{{ route('media.podcast', $previous->slug) }}" class="is-prev"><small><i class="ri-arrow-left-line"></i> {{ __('Précédent') }}</small><strong>{{ $previous->title }}</strong></a>
                            @else<span></span>@endif
                            @if($next)
                                <a href="{{ route('media.podcast', $next->slug) }}" class="is-next"><small>{{ __('Suivant') }} <i class="ri-arrow-right-line"></i></small><strong>{{ $next->title }}</strong></a>
                            @endif
                        </nav>
                    @endif
                </div>

                <aside class="upac-pp-side">
                    @if($ep->guest_name)
                        <div class="upac-md-panel upac-pp-guest">
                            <span class="upac-md-kicker">L'invité(e)</span>
                            <div class="upac-pp-guest-id">
                                @if($ep->guestPhotoUrl())<img src="{{ $ep->guestPhotoUrl() }}" alt="{{ $ep->guest_name }}">@else<span><i class="ri-user-3-line"></i></span>@endif
                                <div>
                                    <h3>{{ $ep->guest_name }}</h3>
                                    @if($ep->guest_role)<p>{{ $ep->guest_role }}</p>@endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($others->isNotEmpty())
                        <div class="upac-md-panel upac-pp-more">
                            <span class="upac-md-kicker">{{ __('À écouter aussi') }}</span>
                            <ul>
                                @foreach($others as $o)
                                    <li>
                                        <a href="{{ route('media.podcast', $o->slug) }}">
                                            @if($o->coverUrl())<img src="{{ $o->coverUrl() }}" alt="" loading="lazy">@else<span class="upac-pc-ph"><i class="ri-mic-2-line"></i></span>@endif
                                            <span><small>{{ $o->label() }}</small>{{ \Illuminate\Support\Str::limit($o->title, 70) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('media.podcasts') }}" class="upac-list-btn">{{ __('Tous les épisodes') }} <i class="ri-arrow-right-line"></i></a>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
        <div class="container" style="padding-bottom: 70px;">
            <div style="max-width: 860px;"><livewire:components.comments type="podcast" :target-id="$ep->id" :key="'cmt-podcast-' . $ep->id" /></div>
        </div>
    </main>

    <style>
        .upac-pp-hero { position: relative; overflow: hidden; padding: 170px 0 70px; background: var(--upac-navy); color: #fff; }
        .upac-pp-hero-bg { position: absolute; inset: -40px; background: center / cover; filter: blur(40px) saturate(1.2); opacity: .35; transform: scale(1.1); }
        .upac-pp-hero::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0, 31, 56, .55), var(--upac-navy)); }
        .upac-pp-hero .container { position: relative; z-index: 1; }
        .upac-pp-crumbs { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 34px; font-size: 14px; color: rgba(255,255,255,.65); }
        .upac-pp-crumbs a { color: rgba(255,255,255,.85); }
        .upac-pp-crumbs a:hover { color: var(--upac-yellow); }
        .upac-pp-head { display: grid; grid-template-columns: 260px 1fr; align-items: center; gap: 44px; }
        .upac-pp-cover { aspect-ratio: 1; overflow: hidden; border-radius: 26px; box-shadow: 0 40px 80px -30px #000; }
        .upac-pp-cover img { width: 100%; height: 100%; object-fit: cover; }
        .upac-pc-ph { display: grid; place-items: center; width: 100%; height: 100%; background: linear-gradient(140deg, var(--upac-blue), var(--upac-navy)); color: var(--upac-yellow); font-size: 56px; }
        .upac-pp-kicker { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 30px; background: var(--upac-yellow); color: var(--upac-navy); font-size: 13px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; }
        .upac-pp-info h1 { margin: 16px 0 14px; color: #fff; font-size: clamp(28px, 4vw, 46px); line-height: 1.15; }
        .upac-pp-meta { display: flex; flex-wrap: wrap; gap: 8px 20px; margin-bottom: 26px; color: rgba(255,255,255,.75); font-size: 15px; }
        .upac-pp-meta i { color: var(--upac-yellow); }
        .upac-pp-player .upac-au { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); box-shadow: none; backdrop-filter: blur(10px); }
        .upac-pp { padding: 60px 0 90px; }
        .upac-pp-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; align-items: start; gap: 34px; }
        .upac-pp-main { display: grid; gap: 26px; min-width: 0; }
        .upac-pp-main > * { min-width: 0; }
        .upac-pp-lead { margin: 0; font-size: 19px; line-height: 1.75; color: var(--upac-ink); }
        .upac-pp-notes .upac-prose { margin-top: 14px; }
        .upac-pp-nav { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .upac-pp-nav a { display: grid; gap: 6px; padding: 18px 22px; border-radius: 18px; background: #fff; border: 1px solid var(--upac-line); color: var(--upac-ink); transition: border-color .25s, transform .3s; }
        .upac-pp-nav a:hover { border-color: var(--upac-yellow); transform: translateY(-3px); }
        .upac-pp-nav .is-next { text-align: right; }
        .upac-pp-nav small { color: var(--upac-blue); font-weight: 700; }
        .upac-pp-side { display: grid; gap: 22px; position: sticky; top: 110px; }
        .upac-pp-guest-id { display: flex; align-items: center; gap: 16px; margin-top: 16px; }
        .upac-pp-guest-id img, .upac-pp-guest-id > span { flex: none; display: grid; place-items: center; width: 76px; height: 76px; border-radius: 50%; object-fit: cover; background: var(--upac-mist); color: var(--upac-blue); font-size: 30px; border: 3px solid var(--upac-yellow); }
        .upac-pp-guest-id h3 { margin: 0 0 4px; font-size: 18px; }
        .upac-pp-guest-id p { margin: 0; color: var(--upac-muted); font-size: 14px; }
        .upac-pp-more ul { margin: 16px 0 20px; padding: 0; list-style: none; display: grid; gap: 12px; }
        .upac-pp-more li a { display: flex; align-items: center; gap: 12px; color: var(--upac-ink); font-weight: 600; font-size: 14.5px; line-height: 1.35; }
        .upac-pp-more li a:hover { color: var(--upac-blue); }
        .upac-pp-more img, .upac-pp-more .upac-pc-ph { flex: none; width: 56px; height: 56px; border-radius: 12px; object-fit: cover; font-size: 22px; }
        .upac-pp-more small { display: block; color: var(--upac-muted); font-weight: 600; font-size: 12px; }
        @media (max-width: 991px) {
            .upac-pp-head { grid-template-columns: 1fr; gap: 26px; }
            .upac-pp-cover { width: 200px; }
            .upac-pp-grid { grid-template-columns: 1fr; }
            .upac-pp-side { position: static; }
        }
        @media (max-width: 767px) {
            .upac-pp-hero { padding: 130px 0 50px; }
            .upac-pp-nav { grid-template-columns: 1fr; }
            .upac-pp-nav .is-next { text-align: left; }
        }
    </style>
</div>
