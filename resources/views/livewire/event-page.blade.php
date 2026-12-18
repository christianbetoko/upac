<div>
    <!-- Body main wrapper start -->
    <main class="upac-ev-main">

        <x-upac-hero
            :kicker="__('Agenda U.PA.C')"
            :title="__('Conférences, cérémonies <em>& rencontres</em>')"
            :subtitle="__('Journées portes ouvertes, collations, colloques scientifiques : retrouvez tous les rendez-vous de l\'Université Panafricaine du Congo et réservez votre place.')"
            :image="asset('storage/pages/seed/amphitheatre.jpg')"
            :crumbs="['Événements']">
            <div class="upac-hero-stats">
                <span><i class="ri-calendar-event-line"></i><strong>{{ $counts['a-venir'] }}</strong> {{ __('à venir') }}</span>
                <span><i class="ri-history-line"></i><strong>{{ $counts['passes'] }}</strong> passé{{ $counts['passes'] > 1 ? 's' : '' }}</span>
            </div>
        </x-upac-hero>

        <!-- event area start -->
        <section class="upac-events upac-list" data-list-top>
            <div class="container">

                <div class="upac-events-head">
                    <div>
                        <span class="upac-events-kicker"><i class="ri-calendar-event-line"></i> {{ __('Calendrier') }}</span>
                        <h2 class="upac-events-heading">
                            @if($periode === 'passes') Retour sur nos événements @else Ne manquez rien de la vie universitaire @endif
                        </h2>
                    </div>
                    <div class="upac-events-switch" role="tablist">
                        <button type="button" role="tab" wire:click="setPeriode('a-venir')" class="{{ $periode === 'a-venir' ? 'is-active' : '' }}" aria-selected="{{ $periode === 'a-venir' ? 'true' : 'false' }}">
                            {{ __('À venir') }} <span>{{ $counts['a-venir'] }}</span>
                        </button>
                        <button type="button" role="tab" wire:click="setPeriode('passes')" class="{{ $periode === 'passes' ? 'is-active' : '' }}" aria-selected="{{ $periode === 'passes' ? 'true' : 'false' }}">
                            {{ __('Passés') }} <span>{{ $counts['passes'] }}</span>
                        </button>
                    </div>
                </div>

                <div wire:loading.class="upac-is-loading" wire:target="setPeriode,gotoPage,nextPage,previousPage">

                @if($featured && $events->onFirstPage())
                @php($badge = $featured->statusBadge())
                <!-- prochain événement -->
                <article class="upac-ev-featured upac-list-enter" wire:key="featured-{{ $featured->id }}">
                    <div class="upac-ev-featured-media" style="background-image: url('{{ $featured->coverUrl() }}')"></div>
                    <div class="upac-ev-featured-overlay"></div>
                    <div class="upac-ev-featured-content">
                        <div class="upac-ev-featured-top">
                            <span class="upac-ev-featured-kicker"><i class="ri-flashlight-line"></i> {{ __('Prochain événement') }}</span>
                            @if($badge)<span class="upac-ev-badge {{ $badge[1] }} position-static">{{ $badge[0] }}</span>@endif
                        </div>

                        <h3 class="upac-ev-featured-title">
                            <a href="{{ route('event-details', $featured->slug) }}">{{ $featured->title }}</a>
                        </h3>

                        <div class="upac-ev-chips">
                            <span><i class="ri-calendar-line"></i> {{ ucfirst($featured->event_date->translatedFormat('l d F Y')) }}</span>
                            @if($featured->timeRange())<span><i class="ri-time-line"></i> {{ $featured->timeRange() }}</span>@endif
                            <span><i class="{{ $featured->is_online ? 'ri-live-line' : 'ri-map-pin-2-line' }}"></i> {{ $featured->placeLabel() }}</span>
                            <span class="{{ $featured->isFree() ? 'is-free' : 'is-paid' }}"><i class="ri-ticket-2-line"></i> {{ $featured->priceLabel() }}</span>
                        </div>

                        @if($featured->excerpt())
                            <p class="upac-ev-featured-excerpt">{{ $featured->excerpt(190) }}</p>
                        @endif

                        <x-event-countdown :event="$featured" class="mb-30" />

                        <div class="upac-ev-featured-bottom">
                            <div class="upac-ev-featured-actions">
                                <a class="rs-btn has-theme-yellow" href="{{ route('event-details', $featured->slug) }}{{ $featured->canRegister() ? '#inscription' : '' }}">
                                    {{ $featured->canRegister() ? 'Je réserve ma place' : 'Découvrir l\'événement' }}
                                </a>
                                <a class="upac-ev-ghost-btn" href="{{ route('event-calendar', $featured->slug) }}">
                                    <i class="ri-calendar-check-line"></i> {{ __('Ajouter à mon agenda') }}
                                </a>
                            </div>
                            @if($featured->speakers->isNotEmpty())
                            <div class="upac-ev-featured-speakers">
                                <div class="upac-ev-avatars is-light">
                                    @foreach($featured->speakers->take(5) as $speaker)
                                        <img src="{{ $speaker->image ? asset('storage/'.$speaker->image) : asset('assets/images/logo.png') }}" alt="{{ $speaker->name }}" title="{{ $speaker->name }}">
                                    @endforeach
                                </div>
                                <small>Avec {{ $featured->speakers->take(2)->pluck('name')->join(', ') }}@if($featured->speakers->count() > 2) et {{ $featured->speakers->count() - 2 }} autre{{ $featured->speakers->count() > 3 ? 's' : '' }}@endif</small>
                            </div>
                            @endif
                        </div>
                    </div>
                </article>
                @endif

                @if($events->isNotEmpty())
                    @if($featured && $events->onFirstPage())
                        <h4 class="upac-events-subheading upac-list-enter">{{ __('Également au programme') }}</h4>
                    @endif
                    <div class="row g-4">
                        @foreach($events as $event)
                        <div class="col-xl-4 col-md-6 upac-list-enter" style="animation-delay: {{ ($loop->index % 3) * 70 }}ms" wire:key="event-{{ $event->id }}">
                            <x-event-card :event="$event" />
                        </div>
                        @endforeach
                    </div>

                    {{ $events->links() }}
                @elseif(! $featured)
                    <div class="upac-events-empty">
                        <div class="upac-events-empty-icon"><i class="ri-calendar-2-line"></i></div>
                        @if($periode === 'passes')
                            <h4>{{ __('Aucun événement passé pour le moment') }}</h4>
                            <p>{{ __('Les événements organisés par l\'université apparaîtront ici.') }}</p>
                        @else
                            <h4>{{ __('Aucun événement à venir pour le moment') }}</h4>
                            <p>{{ __('Revenez bientôt : de nouvelles conférences, cérémonies et journées portes ouvertes sont en préparation.') }}</p>
                            @if($counts['passes'] > 0)
                            <button type="button" wire:click="setPeriode('passes')" class="upac-list-btn mt-10">{{ __('Revoir les événements passés') }}</button>
                            @endif
                        @endif
                    </div>
                @endif

                </div>
            </div>
        </section>
        <!-- event area end -->

    </main>
    <!-- Body main wrapper end -->

    <style>
        .upac-is-loading { opacity: .45; transition: opacity .2s; pointer-events: none; }
        .upac-events-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 40px; }
        .upac-events-kicker { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-events-kicker i { color: var(--rs-theme-yellow, var(--upac-yellow)); font-size: 18px; }
        .upac-events-heading { margin: 8px 0 0; font-size: clamp(26px, 3.2vw, 40px); max-width: 640px; }
        .upac-events-subheading { margin: 0 0 24px; font-size: 22px; display: flex; align-items: center; gap: 14px; }
        .upac-events-subheading::after { content: ""; flex: 1; height: 1px; background: var(--rs-border-primary, #ddd); }

        .upac-events-head { padding: 26px 30px; border-radius: 26px; background: #fff; box-shadow: 0 20px 50px -36px rgba(0,31,56,.5); align-items: center; }
        .upac-events-heading { font-size: clamp(22px, 2.4vw, 30px); }
        .upac-events-switch { display: inline-flex; padding: 6px; border-radius: 50px; background: var(--upac-cream); }
        .upac-events-switch button { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border: 0; border-radius: 50px; background: transparent; font-weight: 600; color: var(--rs-title-tertiary, var(--upac-ink)); transition: background .3s, color .3s; }
        .upac-events-switch button span { min-width: 24px; padding: 1px 7px; border-radius: 20px; font-size: 12px; background: #fff; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-events-switch button.is-active { background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; }
        .upac-events-switch button.is-active span { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); }

        .upac-ev-featured { position: relative; overflow: hidden; border-radius: 30px; margin-bottom: 50px; min-height: 460px; display: flex; align-items: flex-end; isolation: isolate; box-shadow: 0 30px 60px -30px rgba(0, 31, 56, .6); }
        .upac-ev-featured-media { position: absolute; inset: 0; z-index: -2; background-size: cover; background-position: center; transform: scale(1.02); transition: transform 8s ease; }
        .upac-ev-featured:hover .upac-ev-featured-media { transform: scale(1.1); }
        .upac-ev-featured-overlay { position: absolute; inset: 0; z-index: -1; background: linear-gradient(100deg, rgba(0, 31, 56, .96) 0%, rgba(0, 58, 101, .88) 45%, rgba(0, 58, 101, .25) 100%); }
        .upac-ev-featured-overlay::after { content: ""; position: absolute; right: -120px; top: -120px; width: 360px; height: 360px; border-radius: 50%; border: 50px solid rgba(253, 199, 47, .12); }
        .upac-ev-featured-content { width: 100%; max-width: 760px; padding: 50px 55px; color: #fff; }
        .upac-ev-featured-top { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .upac-ev-featured-kicker { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 30px; background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .upac-ev-featured-title { font-size: clamp(26px, 3.4vw, 42px); line-height: 1.2; margin-bottom: 18px; }
        .upac-ev-featured-title a { color: #fff; }
        .upac-ev-featured-title a:hover { color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-ev-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .upac-ev-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; font-size: 14px; background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .15); }
        .upac-ev-chips span i { color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-ev-chips span.is-free { background: var(--upac-green); border-color: var(--upac-green); }
        .upac-ev-chips span.is-free i { color: #fff; }
        .upac-ev-chips span.is-paid { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); font-weight: 700; }
        .upac-ev-chips span.is-paid i { color: inherit; }
        .upac-ev-featured-excerpt { color: rgba(255, 255, 255, .82); font-size: 16px; margin-bottom: 26px; max-width: 620px; }
        .upac-ev-featured-bottom { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .upac-ev-featured-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .upac-ev-ghost-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 22px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, .4); color: #fff; font-weight: 600; transition: background .3s, color .3s; }
        .upac-ev-ghost-btn:hover { background: #fff; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-ev-featured-speakers { display: flex; align-items: center; gap: 12px; }
        .upac-ev-featured-speakers small { color: rgba(255, 255, 255, .8); font-size: 13px; max-width: 220px; }
        .upac-ev-avatars.is-light img { border-color: var(--rs-theme-blue, var(--upac-blue)); width: 40px; height: 40px; }
        @media (max-width: 767px) {
            .upac-events-head { padding: 20px; }
            .upac-events-switch { width: 100%; }
            .upac-events-switch button { flex: 1; justify-content: center; padding: 10px 12px; }
            .upac-ev-featured-content { padding: 32px 24px; }
            .upac-ev-featured-overlay { background: linear-gradient(180deg, rgba(0, 58, 101, .7) 0%, rgba(0, 31, 56, .96) 55%); }
        }

        .upac-events-empty { text-align: center; padding: 70px 20px; background: #fff; border-radius: 28px; border: 1.5px dashed rgba(0,31,56,.14); }
        .upac-events-empty-icon { width: 90px; height: 90px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--rs-bg-primary, var(--upac-cream)); font-size: 40px; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-events-empty p { max-width: 520px; margin: 0 auto; }
    </style>
</div>
