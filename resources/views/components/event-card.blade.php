{{-- Carte d'événement (liste des événements). --}}
@props(['event'])

@php
    $badge = $event->statusBadge();
    $fill = $event->isPast() ? null : $event->fillRate();
    $speakers = $event->relationLoaded('speakers') ? $event->speakers : collect();
@endphp

<article {{ $attributes->merge(['class' => 'upac-ev-card' . ($event->isPast() ? ' is-past' : '')]) }}>
    <a class="upac-ev-card-media" href="{{ route('event-details', $event->slug) }}" aria-label="{{ $event->title }}">
        <img src="{{ $event->coverUrl() }}" alt="{{ $event->title }}" loading="lazy">
        <span class="upac-ev-date">
            <strong>{{ $event->event_date?->format('d') }}</strong>
            <span>{{ $event->event_date?->translatedFormat('M') }}</span>
            <small>{{ $event->event_date?->format('Y') }}</small>
        </span>
        <span class="upac-ev-price {{ $event->isFree() ? 'is-free' : 'is-paid' }}">
            <i class="ri-ticket-2-line"></i> {{ $event->priceLabel() }}
        </span>
        @if($badge)
            <span class="upac-ev-badge {{ $badge[1] }}">{{ $badge[0] }}</span>
        @endif
    </a>

    <div class="upac-ev-card-body">
        <div class="upac-ev-card-meta">
            <span><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-2-line' }}"></i> {{ $event->placeLabel() }}</span>
            @if($event->timeRange())
                <span><i class="ri-time-line"></i> {{ $event->timeRange() }}</span>
            @endif
        </div>

        <h5 class="upac-ev-card-title">
            <a href="{{ route('event-details', $event->slug) }}">{{ $event->title }}</a>
        </h5>

        @if($event->excerpt())
            <p class="upac-ev-card-excerpt">{{ $event->excerpt(110) }}</p>
        @endif

        @if($fill !== null)
            <div class="upac-ev-fill" title="{{ $fill }} % des places réservées">
                <div class="upac-ev-fill-bar"><span style="width: {{ $fill }}%"></span></div>
                <small>{{ $event->remainingTickets() }} / {{ $event->available_tickets }} places disponibles</small>
            </div>
        @endif

        <div class="upac-ev-card-footer">
            @if($speakers->isNotEmpty())
                <div class="upac-ev-avatars" title="{{ $speakers->pluck('name')->join(', ') }}">
                    @foreach($speakers->take(4) as $speaker)
                        <img src="{{ $speaker->image ? asset('storage/'.$speaker->image) : asset('assets/images/logo.png') }}" alt="{{ $speaker->name }}">
                    @endforeach
                    @if($speakers->count() > 4)
                        <span>+{{ $speakers->count() - 4 }}</span>
                    @endif
                    <small>{{ $speakers->count() }} intervenant{{ $speakers->count() > 1 ? 's' : '' }}</small>
                </div>
            @else
                <span></span>
            @endif

            <span class="upac-ev-card-icons">
                @if($event->hasDocument())
                    <i class="ri-file-pdf-2-line" title="{{ $event->documentLabel() }} disponible"></i>
                @endif
                <a class="upac-ev-card-arrow" href="{{ route('event-details', $event->slug) }}" aria-label="Voir l'événement">
                    <i class="ri-arrow-right-up-line"></i>
                </a>
            </span>
        </div>
    </div>
</article>

@once
<style>
    .upac-ev-card { position: relative; display: flex; flex-direction: column; height: 100%; background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 10px 30px -18px rgba(5, 20, 53, .35); transition: transform .45s cubic-bezier(.2, .8, .2, 1), box-shadow .45s; }
    .upac-ev-card:hover { transform: translateY(-8px); box-shadow: 0 28px 50px -24px rgba(0, 58, 101, .45); }
    .upac-ev-card-media { position: relative; display: block; aspect-ratio: 16 / 10; overflow: hidden; }
    .upac-ev-card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s cubic-bezier(.2, .8, .2, 1); }
    .upac-ev-card-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0, 58, 101, 0) 45%, rgba(0, 31, 56, .75)); }
    .upac-ev-card:hover .upac-ev-card-media img { transform: scale(1.08); }
    .upac-ev-card.is-past .upac-ev-card-media img { filter: grayscale(.65); }
    .upac-ev-date { position: absolute; top: 16px; left: 16px; z-index: 2; width: 66px; padding: 8px 0 6px; text-align: center; background: #fff; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, .18); line-height: 1; }
    .upac-ev-date strong { display: block; font-family: var(--rs-ff-title); font-size: 28px; color: var(--rs-theme-blue, var(--upac-blue)); }
    .upac-ev-date span { display: block; margin-top: 4px; font-size: 13px; font-weight: 700; text-transform: uppercase; color: var(--rs-title-tertiary, var(--upac-ink)); }
    .upac-ev-date small { display: block; margin-top: 3px; padding-top: 4px; font-size: 11px; color: #fff; background: var(--rs-theme-blue, var(--upac-blue)); border-radius: 0 0 12px 12px; margin-bottom: -6px; padding-bottom: 4px; }
    .upac-ev-price { position: absolute; left: 16px; bottom: 14px; z-index: 2; padding: 6px 12px; border-radius: 30px; font-size: 13px; font-weight: 700; }
    .upac-ev-price.is-free { background: var(--upac-green); color: #fff; }
    .upac-ev-price.is-paid { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); }
    .upac-ev-badge { position: absolute; top: 16px; right: 16px; z-index: 2; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; letter-spacing: .3px; color: #fff; background: rgba(5, 20, 53, .65); backdrop-filter: blur(6px); }
    .upac-ev-badge.is-live { background: #E53935; padding-left: 24px; }
    .upac-ev-badge.is-live::before { content: ""; position: absolute; left: 11px; top: 50%; width: 7px; height: 7px; margin-top: -3.5px; border-radius: 50%; background: #fff; animation: upac-pulse 1.4s infinite; }
    .upac-ev-badge.is-hot { background: #F57C00; }
    .upac-ev-badge.is-full { background: var(--upac-muted); }
    .upac-ev-badge.is-soon { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); }
    @keyframes upac-pulse { 0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, .8); } 100% { box-shadow: 0 0 0 9px rgba(255, 255, 255, 0); } }
    .upac-ev-card-body { display: flex; flex-direction: column; flex: 1; padding: 22px 24px 20px; }
    .upac-ev-card-meta { display: flex; flex-wrap: wrap; gap: 6px 16px; font-size: 13px; color: var(--rs-text-secondary, var(--upac-muted)); margin-bottom: 10px; }
    .upac-ev-card-meta i { color: var(--rs-theme-blue, var(--upac-blue)); margin-right: 3px; }
    .upac-ev-card-title { font-size: 20px; line-height: 1.35; margin-bottom: 10px; }
    .upac-ev-card-title a { background-image: linear-gradient(var(--rs-theme-yellow, var(--upac-yellow)), var(--rs-theme-yellow, var(--upac-yellow))); background-size: 0 2px; background-repeat: no-repeat; background-position: 0 100%; transition: background-size .5s; }
    .upac-ev-card:hover .upac-ev-card-title a { background-size: 100% 2px; }
    .upac-ev-card-excerpt { font-size: 14.5px; line-height: 1.6; margin-bottom: 16px; }
    .upac-ev-fill { margin-bottom: 16px; }
    .upac-ev-fill-bar { height: 6px; border-radius: 6px; background: var(--rs-bg-primary, var(--upac-cream)); overflow: hidden; }
    .upac-ev-fill-bar span { display: block; height: 100%; border-radius: 6px; background: linear-gradient(90deg, var(--rs-theme-blue, var(--upac-blue)), #1f7fc4); }
    .upac-ev-fill small { display: block; margin-top: 6px; font-size: 12px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-ev-card-footer { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; padding-top: 16px; border-top: 1px dashed var(--rs-border-primary, #e3e3e3); }
    .upac-ev-avatars { display: flex; align-items: center; }
    .upac-ev-avatars img, .upac-ev-avatars span { width: 34px; height: 34px; border-radius: 50%; border: 2px solid #fff; object-fit: cover; margin-left: -10px; background: var(--rs-bg-primary, var(--upac-cream)); box-shadow: 0 2px 6px rgba(0, 0, 0, .15); }
    .upac-ev-avatars img:first-child { margin-left: 0; }
    .upac-ev-avatars span { display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: var(--rs-theme-blue, var(--upac-blue)); }
    .upac-ev-avatars small { margin-left: 10px; font-size: 13px; color: var(--rs-text-secondary, var(--upac-muted)); }
    .upac-ev-card-icons { display: flex; align-items: center; gap: 10px; }
    .upac-ev-card-icons > i { font-size: 20px; color: #c0392b; }
    .upac-ev-card-arrow { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; font-size: 20px; transition: transform .4s, background .4s; }
    .upac-ev-card:hover .upac-ev-card-arrow { transform: rotate(45deg); background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); }
</style>
@endonce
