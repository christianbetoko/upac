<div>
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
                    <div class="col-xl-5 col-lg-6">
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
                                            Événements
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="rs-breadcrumb-title-wrapper">
                                <h1 class="rs-breadcrumb-title">Événements</h1>
                                <span class="rs-breadcrumb-line"></span>
                            </div>
                            <p class="rs-breadcrumb-desc">Conférences, séminaires, journées portes ouvertes et rencontres : participez à la vie académique de l'U.PA.C.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- event area start -->
        <section class="upac-events bg-primary section-space">
            <div class="container">

                <div class="upac-events-head">
                    <div>
                        <span class="upac-events-kicker"><i class="ri-calendar-event-line"></i> Agenda U.PA.C</span>
                        <h2 class="upac-events-heading">
                            @if($periode === 'passes') Retour sur nos événements @else Ne manquez rien de la vie universitaire @endif
                        </h2>
                    </div>
                    <div class="upac-events-switch" role="tablist">
                        <button type="button" role="tab" wire:click="setPeriode('a-venir')" class="{{ $periode === 'a-venir' ? 'is-active' : '' }}" aria-selected="{{ $periode === 'a-venir' ? 'true' : 'false' }}">
                            À venir <span>{{ $counts['a-venir'] }}</span>
                        </button>
                        <button type="button" role="tab" wire:click="setPeriode('passes')" class="{{ $periode === 'passes' ? 'is-active' : '' }}" aria-selected="{{ $periode === 'passes' ? 'true' : 'false' }}">
                            Passés <span>{{ $counts['passes'] }}</span>
                        </button>
                    </div>
                </div>

                <div wire:loading.class="upac-is-loading" wire:target="setPeriode,gotoPage,nextPage,previousPage">

                @if($featured && $events->onFirstPage())
                @php($badge = $featured->statusBadge())
                <!-- prochain événement -->
                <article class="upac-ev-featured" wire:key="featured-{{ $featured->id }}">
                    <div class="upac-ev-featured-media" style="background-image: url('{{ $featured->coverUrl() }}')"></div>
                    <div class="upac-ev-featured-overlay"></div>
                    <div class="upac-ev-featured-content">
                        <div class="upac-ev-featured-top">
                            <span class="upac-ev-featured-kicker"><i class="ri-flashlight-line"></i> Prochain événement</span>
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
                                    <i class="ri-calendar-check-line"></i> Ajouter à mon agenda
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
                        <h4 class="upac-events-subheading">Également au programme</h4>
                    @endif
                    <div class="row g-4">
                        @foreach($events as $event)
                        <div class="col-xl-4 col-md-6" wire:key="event-{{ $event->id }}">
                            <x-event-card :event="$event" />
                        </div>
                        @endforeach
                    </div>

                    <div class="pagination-wrapper mt-50">
                        <div class="common-pagination text-start">
                            {{ $events->links() }}
                        </div>
                    </div>
                @elseif(! $featured)
                    <div class="upac-events-empty">
                        <div class="upac-events-empty-icon"><i class="ri-calendar-2-line"></i></div>
                        @if($periode === 'passes')
                            <h4>Aucun événement passé pour le moment</h4>
                            <p>Les événements organisés par l'université apparaîtront ici.</p>
                        @else
                            <h4>Aucun événement à venir pour le moment</h4>
                            <p>Revenez bientôt : de nouvelles conférences, cérémonies et journées portes ouvertes sont en préparation.</p>
                            @if($counts['passes'] > 0)
                            <button type="button" wire:click="setPeriode('passes')" class="rs-btn has-theme-yellow mt-10">Revoir les événements passés</button>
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
        .upac-events-kicker { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--rs-theme-blue, #003A65); }
        .upac-events-kicker i { color: var(--rs-theme-yellow, #FDC72F); font-size: 18px; }
        .upac-events-heading { margin: 8px 0 0; font-size: clamp(26px, 3.2vw, 40px); max-width: 640px; }
        .upac-events-subheading { margin: 0 0 24px; font-size: 22px; display: flex; align-items: center; gap: 14px; }
        .upac-events-subheading::after { content: ""; flex: 1; height: 1px; background: var(--rs-border-primary, #ddd); }

        .upac-events-switch { display: inline-flex; padding: 6px; border-radius: 50px; background: #fff; box-shadow: 0 8px 24px -14px rgba(0, 58, 101, .4); }
        .upac-events-switch button { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border: 0; border-radius: 50px; background: transparent; font-weight: 600; color: var(--rs-title-tertiary, #051435); transition: background .3s, color .3s; }
        .upac-events-switch button span { min-width: 24px; padding: 1px 7px; border-radius: 20px; font-size: 12px; background: var(--rs-bg-primary, #F6F4EE); color: var(--rs-theme-blue, #003A65); }
        .upac-events-switch button.is-active { background: var(--rs-theme-blue, #003A65); color: #fff; }
        .upac-events-switch button.is-active span { background: var(--rs-theme-yellow, #FDC72F); color: var(--rs-title-tertiary, #051435); }

        .upac-ev-featured { position: relative; overflow: hidden; border-radius: 24px; margin-bottom: 50px; min-height: 460px; display: flex; align-items: flex-end; isolation: isolate; box-shadow: 0 30px 60px -30px rgba(0, 31, 56, .6); }
        .upac-ev-featured-media { position: absolute; inset: 0; z-index: -2; background-size: cover; background-position: center; transform: scale(1.02); transition: transform 8s ease; }
        .upac-ev-featured:hover .upac-ev-featured-media { transform: scale(1.1); }
        .upac-ev-featured-overlay { position: absolute; inset: 0; z-index: -1; background: linear-gradient(100deg, rgba(0, 31, 56, .96) 0%, rgba(0, 58, 101, .88) 45%, rgba(0, 58, 101, .25) 100%); }
        .upac-ev-featured-overlay::after { content: ""; position: absolute; right: -120px; top: -120px; width: 360px; height: 360px; border-radius: 50%; border: 50px solid rgba(253, 199, 47, .12); }
        .upac-ev-featured-content { width: 100%; max-width: 760px; padding: 50px 55px; color: #fff; }
        .upac-ev-featured-top { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .upac-ev-featured-kicker { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 30px; background: var(--rs-theme-yellow, #FDC72F); color: var(--rs-title-tertiary, #051435); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .upac-ev-featured-title { font-size: clamp(26px, 3.4vw, 42px); line-height: 1.2; margin-bottom: 18px; }
        .upac-ev-featured-title a { color: #fff; }
        .upac-ev-featured-title a:hover { color: var(--rs-theme-yellow, #FDC72F); }
        .upac-ev-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .upac-ev-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; font-size: 14px; background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .15); }
        .upac-ev-chips span i { color: var(--rs-theme-yellow, #FDC72F); }
        .upac-ev-chips span.is-free { background: #15A656; border-color: #15A656; }
        .upac-ev-chips span.is-free i { color: #fff; }
        .upac-ev-chips span.is-paid { background: var(--rs-theme-yellow, #FDC72F); color: var(--rs-title-tertiary, #051435); font-weight: 700; }
        .upac-ev-chips span.is-paid i { color: inherit; }
        .upac-ev-featured-excerpt { color: rgba(255, 255, 255, .82); font-size: 16px; margin-bottom: 26px; max-width: 620px; }
        .upac-ev-featured-bottom { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .upac-ev-featured-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .upac-ev-ghost-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 22px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, .4); color: #fff; font-weight: 600; transition: background .3s, color .3s; }
        .upac-ev-ghost-btn:hover { background: #fff; color: var(--rs-theme-blue, #003A65); }
        .upac-ev-featured-speakers { display: flex; align-items: center; gap: 12px; }
        .upac-ev-featured-speakers small { color: rgba(255, 255, 255, .8); font-size: 13px; max-width: 220px; }
        .upac-ev-avatars.is-light img { border-color: var(--rs-theme-blue, #003A65); width: 40px; height: 40px; }
        @media (max-width: 767px) {
            .upac-ev-featured-content { padding: 32px 24px; }
            .upac-ev-featured-overlay { background: linear-gradient(180deg, rgba(0, 58, 101, .7) 0%, rgba(0, 31, 56, .96) 55%); }
        }

        .upac-events-empty { text-align: center; padding: 70px 20px; background: #fff; border-radius: 24px; border: 1px dashed var(--rs-border-primary, #ddd); }
        .upac-events-empty-icon { width: 90px; height: 90px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--rs-bg-primary, #F6F4EE); font-size: 40px; color: var(--rs-theme-blue, #003A65); }
        .upac-events-empty p { max-width: 520px; margin: 0 auto; }
    </style>
</div>
