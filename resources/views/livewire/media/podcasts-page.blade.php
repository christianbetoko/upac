<div>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="__('Médiathèque')"
        :title="__('Podcasts <em>& interviews</em>')"
        :subtitle="__('Des voix qui inspirent : enseignants, chercheurs, alumni et partenaires partagent leurs parcours, leurs idées et leur vision de l\'Afrique de demain.')"
        :image="asset('storage/pages/seed/salle-de-cours.jpg')"
        :crumbs="['Médias', 'Podcasts & interviews']">
        @if($total)
            <div class="upac-hero-stats">
                @foreach(\App\Models\LookupOption::options('podcast_type') as $key => $label)
                    @if($counts->get($key))<span><i class="{{ $key === 'podcast' ? 'ri-headphone-line' : 'ri-mic-2-line' }}"></i><strong>{{ $counts->get($key) }}</strong> {{ \Illuminate\Support\Str::lower($label) }}{{ $counts->get($key) > 1 ? 's' : '' }}</span>@endif
                @endforeach
            </div>
        @endif
    </x-upac-hero>

    <main class="upac-list upac-md">
        <div class="container">
            @if($featured)
                <section class="upac-pc-feat">
                    <a href="{{ route('media.podcast', $featured->slug) }}" class="upac-pc-feat-cover">
                        @if($featured->coverUrl())<img src="{{ $featured->coverUrl() }}" alt="">@else<span class="upac-pc-ph"><i class="ri-mic-2-line"></i></span>@endif
                    </a>
                    <div class="upac-pc-feat-body">
                        <span class="upac-md-kicker">{{ $featured->is_featured ? 'À la une' : 'Dernier épisode' }} · {{ $featured->label() }}</span>
                        <h2><a href="{{ route('media.podcast', $featured->slug) }}">{{ $featured->title }}</a></h2>
                        @if($featured->guest_name)
                            <p class="upac-pc-guest"><i class="ri-user-voice-line"></i> {{ __('Avec') }} <strong>{{ $featured->guest_name }}</strong>@if($featured->guest_role), {{ $featured->guest_role }}@endif</p>
                        @endif
                        @if($featured->excerpt())<p class="upac-pc-sum">{{ $featured->excerpt(240) }}</p>@endif
                        @include('livewire.media.partials.podcast-player', ['episode' => $featured, 'onPlay' => '$wire.played(' . $featured->id . ')'])
                    </div>
                </section>
            @endif

            @if($total > 1 || $filtering)
                <div class="upac-list-toolbar">
                    <label class="upac-list-search">
                        <i class="ri-search-line" aria-hidden="true"></i>
                        <input type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('Un thème, un invité…') }}" aria-label="{{ __('Rechercher un épisode') }}">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" aria-label="{{ __('Effacer la recherche') }}"><i class="ri-close-line"></i></button>
                        @endif
                    </label>
                    @if($counts->count() > 1)
                        <div class="upac-list-chips" role="tablist" aria-label="{{ __('Formats') }}">
                            <button type="button" wire:click="setType('')" class="{{ $type === '' ? 'is-active' : '' }}">{{ __('Tous') }}</button>
                            @foreach(\App\Models\LookupOption::options('podcast_type') as $key => $label)
                                @if($counts->get($key))<button type="button" wire:click="setType('{{ $key }}')" class="{{ $type === $key ? 'is-active' : '' }}">{{ $label }}s</button>@endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($filtering)
                <div class="upac-list-result">
                    <span><strong>{{ $episodes->total() }}</strong> épisode{{ $episodes->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</span>
                    <button type="button" wire:click="resetFilters">{{ __('Tout afficher') }}</button>
                </div>
            @endif

            <div class="upac-list-loading" wire:loading.class="is-loading" wire:target="search,setType,resetFilters,gotoPage,nextPage,previousPage">
                @if($episodes->isNotEmpty())
                    <div class="upac-pc-list">
                        @foreach($episodes as $ep)
                            <article class="upac-pc upac-list-enter" style="animation-delay: {{ min($loop->index, 6) * 50 }}ms" wire:key="ep-{{ $ep->id }}">
                                <a href="{{ route('media.podcast', $ep->slug) }}" class="upac-pc-cover" tabindex="-1" aria-hidden="true">
                                    @if($ep->coverUrl())<img src="{{ $ep->coverUrl() }}" alt="" loading="lazy">@else<span class="upac-pc-ph"><i class="ri-mic-2-line"></i></span>@endif
                                    <span class="upac-pc-cover-play"><i class="ri-play-fill"></i></span>
                                </a>
                                <div class="upac-pc-body">
                                    <div class="upac-md-meta">
                                        <span class="upac-pc-label">{{ $ep->label() }}</span>
                                        <span><i class="ri-calendar-line"></i> {{ $ep->published_at->translatedFormat('d M Y') }}</span>
                                        @if($ep->duration)<span><i class="ri-time-line"></i> {{ $ep->duration }}</span>@endif
                                    </div>
                                    <h3><a href="{{ route('media.podcast', $ep->slug) }}">{{ $ep->title }}</a></h3>
                                    @if($ep->guest_name)<p class="upac-pc-guest"><i class="ri-user-voice-line"></i> {{ $ep->guest_name }}@if($ep->guest_role) · <span>{{ $ep->guest_role }}</span>@endif</p>@endif
                                    @if($ep->excerpt())<p class="upac-pc-sum">{{ $ep->excerpt(150) }}</p>@endif
                                </div>
                                <a href="{{ route('media.podcast', $ep->slug) }}" class="upac-pc-go" aria-label="Écouter {{ $ep->title }}"><i class="ri-headphone-line"></i><span>{{ __('Écouter') }}</span></a>
                            </article>
                        @endforeach
                    </div>
                    {{ $episodes->links() }}
                @elseif(! $featured)
                    <div class="upac-list-empty">
                        <i class="ri-mic-2-line" aria-hidden="true"></i>
                        @if($filtering)
                            <h3>{{ __('Aucun épisode ne correspond') }}</h3>
                            <p>{{ __('Essayez un autre mot-clé.') }}</p>
                            <button type="button" class="upac-list-btn" wire:click="resetFilters">{{ __('Voir tous les épisodes') }}</button>
                        @else
                            <h3>{{ __('Le premier épisode se prépare') }}</h3>
                            <p>{{ __('Podcasts et interviews de la communauté UPAC seront bientôt disponibles ici.') }}</p>
                            <a href="{{ route('media.videos') }}" class="upac-list-btn"><i class="ri-play-circle-line"></i> {{ __('Voir les vidéos') }}</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    <style>
        .upac-pc-feat { display: grid; grid-template-columns: 320px 1fr; align-items: center; gap: 40px; margin-bottom: 50px; padding: 26px; border-radius: 30px; background: linear-gradient(125deg, var(--upac-navy), var(--upac-blue)); color: #fff; box-shadow: var(--upac-shadow); }
        .upac-pc-feat-cover { display: block; aspect-ratio: 1; overflow: hidden; border-radius: 22px; box-shadow: 0 30px 60px -26px #000; }
        .upac-pc-feat-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s var(--upac-ease); }
        .upac-pc-feat-cover:hover img { transform: scale(1.05); }
        .upac-pc-feat .upac-md-kicker { color: var(--upac-yellow); }
        .upac-pc-feat h2 { margin: 12px 0 12px; font-size: clamp(24px, 2.8vw, 34px); line-height: 1.2; }
        .upac-pc-feat h2 a { color: #fff; }
        .upac-pc-feat .upac-pc-guest { color: rgba(255,255,255,.85); }
        .upac-pc-feat .upac-pc-guest i { color: var(--upac-yellow); }
        .upac-pc-feat .upac-pc-sum { margin: 0 0 22px; color: rgba(255,255,255,.72); line-height: 1.7; }
        .upac-pc-feat .upac-au { background: rgba(255,255,255,.08); box-shadow: none; border: 1px solid rgba(255,255,255,.12); }
        .upac-pc-ph { display: grid; place-items: center; width: 100%; height: 100%; background: linear-gradient(140deg, var(--upac-blue), var(--upac-navy)); color: var(--upac-yellow); font-size: 48px; }
        .upac-pc-list { display: grid; gap: 16px; }
        .upac-pc { display: grid; grid-template-columns: 112px 1fr auto; align-items: center; gap: 24px; padding: 16px 22px 16px 16px; border-radius: 22px; background: #fff; box-shadow: 0 20px 40px -34px rgba(0, 31, 56, .55); transition: transform .35s var(--upac-ease), box-shadow .35s; }
        .upac-pc:hover { transform: translateY(-3px); box-shadow: 0 30px 50px -34px rgba(0, 31, 56, .6); }
        .upac-pc-cover { position: relative; display: block; aspect-ratio: 1; overflow: hidden; border-radius: 16px; }
        .upac-pc-cover img { width: 100%; height: 100%; object-fit: cover; }
        .upac-pc-cover-play { position: absolute; inset: 0; display: grid; place-items: center; background: rgba(0, 31, 56, .45); color: var(--upac-yellow); font-size: 34px; opacity: 0; transition: opacity .3s; }
        .upac-pc:hover .upac-pc-cover-play { opacity: 1; }
        .upac-pc-body { min-width: 0; }
        .upac-pc-body h3 { margin: 2px 0 6px; font-size: 19px; line-height: 1.35; }
        .upac-pc-body h3 a { color: var(--upac-ink); }
        .upac-pc-body h3 a:hover { color: var(--upac-blue); }
        .upac-pc-label { padding: 4px 10px; border-radius: 20px; background: var(--upac-yellow); color: var(--upac-navy); font-weight: 700; }
        .upac-pc-guest { margin: 0 0 6px; font-weight: 600; color: var(--upac-ink); }
        .upac-pc-guest i { color: var(--upac-blue); }
        .upac-pc-guest span { font-weight: 400; color: var(--upac-muted); }
        .upac-pc-sum { margin: 0; color: var(--upac-muted); font-size: 14.5px; line-height: 1.6; }
        .upac-pc-go { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 40px; background: var(--upac-mist); color: var(--upac-blue); font-weight: 700; transition: background-color .25s, color .25s; }
        .upac-pc-go:hover { background: var(--upac-blue); color: #fff; }
        @media (max-width: 991px) { .upac-pc-feat { grid-template-columns: 1fr; gap: 22px; padding: 18px; } .upac-pc-feat-cover { max-width: 260px; } }
        @media (max-width: 767px) {
            .upac-pc { grid-template-columns: 76px 1fr; gap: 14px; padding: 12px; }
            .upac-pc-go { display: none; }
            .upac-pc-sum { display: none; }
            .upac-pc-body h3 { font-size: 16.5px; }
        }
    </style>
</div>
