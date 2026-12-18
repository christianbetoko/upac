@section('meta_tags')
    <meta name="description" content="Plan du site de l'Université Panafricaine du Congo : toutes les pages, formations, actualités et médias en un coup d'œil.">
@endsection

<div>
    <x-upac-hero
        :kicker="__('Navigation')"
        :title="__('Plan <em>du site</em>')"
        :subtitle="__('Toutes les pages de l\'Université Panafricaine du Congo, en un coup d\'œil.')"
        :image="asset('storage/pages/seed/facade-upac.jpg')"
        :crumbs="['Plan du site']" />

    <main class="upac-sm">
        <div class="container">
            <div class="upac-sm-grid">
                @foreach($sections as $section)
                    <section class="upac-sm-card {{ isset($section['groups']) ? 'is-wide' : '' }}">
                        <h2><i class="{{ $section['icon'] }}" aria-hidden="true"></i> {{ $section['title'] }}</h2>

                        @if(! empty($section['links']))
                            <ul>
                                @foreach($section['links'] as $link)
                                    <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endif

                        @if(! empty($section['groups']))
                            <div class="upac-sm-groups">
                                @foreach($section['groups'] as $group => $links)
                                    <div>
                                        <h3>{{ $group }}</h3>
                                        <ul>
                                            @foreach($links as $link)
                                                <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if(! empty($section['recent']))
                            <h3>{{ __('Derniers articles') }}</h3>
                            <ul class="is-recent">
                                @foreach($section['recent'] as $link)
                                    <li><a href="{{ $link['url'] }}">{{ \Illuminate\Support\Str::limit($link['label'], 70) }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>
        </div>
    </main>

    <style>
        .upac-sm { padding: 70px 0 90px; background: var(--upac-cream); }
        .upac-sm-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; align-items: start; }
        .upac-sm-card { padding: 28px 30px; border-radius: var(--upac-radius); background: #fff; box-shadow: 0 24px 50px -40px rgba(0, 31, 56, .55); }
        .upac-sm-card.is-wide { grid-column: 1 / -1; }
        .upac-sm-card h2 { display: flex; align-items: center; gap: 12px; margin: 0 0 18px; padding-bottom: 16px; border-bottom: 1px solid var(--upac-line); color: var(--upac-ink); font-size: 21px; }
        .upac-sm-card h2 i { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 12px; background: var(--upac-mist); color: var(--upac-blue); font-size: 20px; }
        .upac-sm-card h3 { margin: 18px 0 8px; color: var(--upac-blue); font-size: 14px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .upac-sm-card ul { margin: 0; padding: 0; list-style: none; display: grid; gap: 2px; }
        .upac-sm-card li a { position: relative; display: block; padding: 7px 0 7px 18px; color: var(--upac-ink); font-size: 15px; line-height: 1.45; transition: color .2s, padding-left .25s var(--upac-ease); }
        .upac-sm-card li a::before { content: ""; position: absolute; left: 0; top: 15px; width: 7px; height: 7px; border-radius: 50%; background: var(--upac-yellow); }
        .upac-sm-card li a:hover { color: var(--upac-blue); padding-left: 24px; }
        .upac-sm-card ul.is-recent a { font-size: 14px; color: var(--upac-muted); }
        .upac-sm-groups { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 4px 34px; }
        .upac-sm-groups h3 { margin-top: 8px; }
        @media (max-width: 991px) { .upac-sm-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 640px) { .upac-sm-grid { grid-template-columns: 1fr; } .upac-sm-card { padding: 22px; } }
    </style>
</div>
