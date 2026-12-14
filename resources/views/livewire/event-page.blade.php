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
        <section class="rs-event-area rs-event-two has-theme-yellow bg-primary section-space">
            <div class="container">
                <div class="row mb-40">
                    <div class="col-xl-12">
                        <div class="upac-event-tabs">
                            <button type="button" wire:click="setPeriode('a-venir')" class="upac-event-tab {{ $periode === 'a-venir' ? 'is-active' : '' }}">
                                Événements à venir
                            </button>
                            <button type="button" wire:click="setPeriode('passes')" class="upac-event-tab {{ $periode === 'passes' ? 'is-active' : '' }}">
                                Événements passés
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        @if($events->isNotEmpty())
                        <div class="rs-event-wrapper" wire:loading.class="opacity-50" wire:target="setPeriode,gotoPage,nextPage,previousPage">
                            @foreach($events as $event)
                            <div class="rs-event-item" wire:key="event-{{ $event->id }}">
                                <div class="rs-event-shape">
                                    <img src="{{asset('assets/images/shape/three-line-shape.webp')}}" alt="image">
                                </div>
                                <div class="rs-event-thumb">
                                    <a href="{{ route('event-details', $event->slug) }}">
                                        <img src="{{ $event->image_cover ? asset('storage/'.$event->image_cover) : asset('assets/upacvue.jpg') }}" alt="{{ $event->title }}">
                                    </a>
                                    <div class="rs-event-tag">
                                        {{ $event->placeLabel() }}
                                    </div>
                                </div>
                                <div class="rs-event-content">
                                    <div class="rs-event-meta">
                                        <span class="rs-event-meta-item">
                                            {{ $event->event_date?->translatedFormat('d F Y') }}
                                        </span>
                                        @if($event->timeRange())
                                        <span class="meta-divider"></span>
                                        <span class="rs-event-meta-item">
                                            {{ $event->timeRange() }}
                                        </span>
                                        @endif
                                        <span class="meta-divider"></span>
                                        <span class="rs-event-meta-item">
                                            {{ $event->priceLabel() }}
                                        </span>
                                    </div>
                                    <h5 class="rs-event-title"><a href="{{ route('event-details', $event->slug) }}">{{ $event->title }}</a></h5>
                                    <div class="rs-event-btn">
                                        <a class="rs-btn is-transparent" href="{{ route('event-details', $event->slug) }}">
                                            {{ $periode === 'passes' ? 'Voir les détails' : 'Détails & inscription' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="pagination-wrapper mt-40">
                            <div class="common-pagination text-start">
                                {{ $events->links() }}
                            </div>
                        </div>
                        @else
                        <div class="text-center py-5">
                            @if($periode === 'passes')
                                <p>Aucun événement passé pour le moment.</p>
                            @else
                                <p>Aucun événement à venir pour le moment. Revenez bientôt !</p>
                                <button type="button" wire:click="setPeriode('passes')" class="rs-btn has-theme-yellow mt-20">Voir les événements passés</button>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- event area end -->

    </main>
    <!-- Body main wrapper end -->

    <style>
        .upac-event-tabs { display: flex; flex-wrap: wrap; gap: 12px; }
        .upac-event-tab {
            padding: 12px 26px;
            border: 1px solid var(--rs-theme-blue, #003A65);
            background: transparent;
            color: var(--rs-theme-blue, #003A65);
            font-weight: 600;
            transition: all .3s ease;
        }
        .upac-event-tab:hover,
        .upac-event-tab.is-active { background: var(--rs-theme-blue, #003A65); color: #fff; }
    </style>
</div>
