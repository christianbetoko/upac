{{-- Page d'accueil : événements --}}
@if($events->isNotEmpty())
<section class="upac-hm-section is-cream">
    <div class="container">
        <div class="upac-hm-head is-split upac-reveal">
            <div>
                <span class="upac-hm-eyebrow">{{ $home->text('events.eyebrow') }}</span>
                <h2 class="upac-hm-title">{{ $home->title('events.title') }}</h2>
            </div>
            <a href="{{ route('events') }}" class="upac-hm-link">{{ __('Tout l\'agenda') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
        </div>
        <div class="row g-4">
            @foreach($events as $event)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('event-details', $event->slug) }}" class="upac-hm-event upac-reveal" style="--d: {{ $loop->index * 90 }}ms">
                        <span class="upac-hm-event-thumb"><img src="{{ $event->coverUrl() }}" alt="{{ $event->title }}" loading="lazy"></span>
                        <span class="upac-hm-event-date">
                            <strong>{{ $event->event_date?->format('d') }}</strong>
                            <small>{{ $event->event_date?->translatedFormat('M Y') }}</small>
                        </span>
                        <span class="upac-hm-event-body">
                            <span class="upac-hm-event-meta"><i class="ri-map-pin-line" aria-hidden="true"></i> {{ $event->placeLabel() }}@if($event->timeRange()) · {{ $event->timeRange() }}@endif</span>
                            <strong>{{ $event->title }}</strong>
                            <span class="upac-hm-link">{{ __('Voir le détail') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
