<div>
@section('meta_tags')
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ $event->excerpt(160) }}">
    <meta property="og:image" content="{{ $event->coverUrl() }}">
    <meta name="twitter:image" content="{{ $event->coverUrl() }}">
    <meta property="og:type" content="article">
    <meta name="twitter:title" content="{{ $event->title }}">
    <meta name="twitter:description" content="{{ $event->excerpt(160) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="description" content="{{ $event->excerpt(160) }}">
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $event->title,
        'description' => $event->excerpt(300),
        'image' => [$event->coverUrl()],
        'startDate' => $event->startsAt()?->toIso8601String(),
        'endDate' => $event->endsAt()?->toIso8601String(),
        'eventAttendanceMode' => $event->is_online ? 'https://schema.org/OnlineEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
        'eventStatus' => 'https://schema.org/EventScheduled',
        'location' => $event->is_online
            ? ['@type' => 'VirtualLocation', 'url' => route('event-details', $event->slug)]
            : ['@type' => 'Place', 'name' => $event->placeLabel(), 'address' => $event->location ?: 'Kinshasa, RD Congo'],
        'offers' => ['@type' => 'Offer', 'price' => $event->isFree() ? 0 : (float) $event->ticket_price, 'priceCurrency' => $event->money ?: 'USD', 'url' => route('event-details', $event->slug)],
        'organizer' => ['@type' => 'Organization', 'name' => 'Université Panafricaine du Congo', 'url' => route('home')],
    ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@php
    $badge = $event->statusBadge();
    $fill = $event->fillRate();
    $remaining = $event->remainingTickets();
    $keynotes = $event->speakers->where('pivot.role', 'keynote');
    $others = $event->speakers->where('pivot.role', '!=', 'keynote');
    $pageUrl = route('event-details', $event->slug);
@endphp

    <!-- Body main wrapper start -->
    <main class="upac-art upac-evd">
        <div class="upac-art-progress" aria-hidden="true"></div>
        <!-- hero start -->
        <section class="upac-evd-hero">
            <div class="upac-evd-hero-media">
                <div class="upac-evd-hero-bg" style="background-image: url('{{ $event->coverUrl() }}')"></div>
                <div class="upac-evd-hero-overlay"></div>
            </div>
            <div class="container">
                <nav class="upac-hero-crumbs" aria-label="{{ __('Fil d\'Ariane') }}">
                    <a href="{{ route('home') }}"><i class="ri-home-5-line" aria-hidden="true"></i> {{ __('Accueil') }}</a>
                    <i class="ri-arrow-right-s-line"></i>
                    <a href="{{ route('events') }}">{{ __('Événements') }}</a>
                    <i class="ri-arrow-right-s-line"></i>
                    <span>{{ \Illuminate\Support\Str::limit($event->title, 40) }}</span>
                </nav>

                <div class="row align-items-end g-4">
                    <div class="col-lg-8">
                        <div class="upac-evd-hero-tags">
                            <span class="upac-evd-format"><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-building-4-line' }}"></i> {{ $event->is_online ? 'Événement en ligne' : 'Événement en présentiel' }}</span>
                            @if($badge)<span class="upac-ev-badge {{ $badge[1] }} position-relative">{{ $badge[0] }}</span>@endif
                        </div>
                        <h1 class="upac-evd-title">{{ $event->title }}</h1>
                        <div class="upac-ev-chips">
                            <span><i class="ri-calendar-line"></i> {{ ucfirst($event->event_date?->translatedFormat('l d F Y')) }}</span>
                            @if($event->timeRange())<span><i class="ri-time-line"></i> {{ $event->timeRange() }}</span>@endif
                            <span><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-2-line' }}"></i> {{ $event->placeLabel() }}</span>
                            <span class="{{ $event->isFree() ? 'is-free' : 'is-paid' }}"><i class="ri-ticket-2-line"></i> {{ $event->priceLabel() }}</span>
                        </div>
                        <div class="upac-evd-hero-actions">
                            @if($event->canRegister() && ! $confirmedReference)
                                <a class="rs-btn has-theme-yellow" href="#inscription">{{ __('Je réserve ma place') }}</a>
                            @endif
                            @if(! $event->isPast() && $event->startsAt())
                                <div class="upac-evd-cal">
                                    <button type="button" class="upac-ev-ghost-btn" data-cal-toggle aria-expanded="false">
                                        <i class="ri-calendar-check-line"></i> {{ __('Ajouter à mon agenda') }} <i class="ri-arrow-down-s-line"></i>
                                    </button>
                                    <div class="upac-evd-cal-menu">
                                        <a href="{{ $event->googleCalendarUrl() }}" target="_blank" rel="noopener"><i class="ri-google-fill"></i> {{ __('Google Agenda') }}</a>
                                        <a href="{{ route('event-calendar', $event->slug) }}"><i class="ri-microsoft-fill"></i> {{ __('Outlook') }}</a>
                                        <a href="{{ route('event-calendar', $event->slug) }}"><i class="ri-apple-fill"></i> {{ __('Apple Calendrier') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="upac-evd-glass">
                            @if($event->isOngoing())
                                <span class="upac-evd-glass-label">{{ __('Statut') }}</span>
                                <div class="upac-evd-live"><span></span> {{ __('L\'événement a lieu en ce moment') }}</div>
                            @elseif($event->startsAt() && $event->startsAt()->isFuture())
                                <span class="upac-evd-glass-label">{{ __('L\'événement commence dans') }}</span>
                                <x-event-countdown :event="$event" />
                            @else
                                <span class="upac-evd-glass-label">{{ __('Événement terminé') }}</span>
                                <p class="mb-0">{{ __('Merci à toutes et à tous pour votre participation. Découvrez nos') }} <a href="{{ route('events') }}">{{ __('prochains rendez-vous') }}</a>.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <svg class="upac-hero-wave upac-evd-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80V40C240 0 480 0 720 30s480 50 720 10v40z"/></svg>
        </section>
        <!-- hero end -->

        <!-- infos clés start -->
        <section class="upac-evd-strip">
            <div class="container">
                <div class="upac-evd-strip-grid">
                    <div class="upac-evd-strip-item">
                        <i class="ri-calendar-2-line"></i>
                        <div><small>{{ __('Date') }}</small><strong>{{ $event->event_date?->translatedFormat('d F Y') }}</strong></div>
                    </div>
                    <div class="upac-evd-strip-item">
                        <i class="ri-time-line"></i>
                        <div><small>{{ __('Horaire') }}</small><strong>{{ $event->timeRange() ?? 'À préciser' }}</strong></div>
                    </div>
                    <div class="upac-evd-strip-item">
                        <i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-2-line' }}"></i>
                        <div><small>{{ __('Lieu') }}</small><strong>{{ $event->placeLabel() }}</strong></div>
                    </div>
                    <div class="upac-evd-strip-item">
                        <i class="ri-group-line"></i>
                        <div>
                            <small>{{ __('Places') }}</small>
                            <strong>
                                @if($remaining === null) Ouvert à tous
                                @elseif($event->isPast()) {{ $event->available_tickets }} places
                                @else {{ $remaining }} restante{{ $remaining > 1 ? 's' : '' }} @endif
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- infos clés end -->

        <!-- event details area start -->
        <section class="upac-evd-body bg-primary">
            <div class="container">
                <div class="row g-5">
                    <div class="col-xl-8 col-lg-8" data-upac-article>

                        <div class="upac-evd-card">
                            <h4 class="upac-evd-section-title"><span>01</span> {{ __('À propos de l\'événement') }}</h4>
                            <div class="upac-prose upac-event-description">
                                {!! \App\Support\SafeHtml::clean($event->description) !!}
                            </div>
                        </div>

                        @if($event->speakers->isNotEmpty())
                        <div class="upac-evd-block">
                            <h4 class="upac-evd-section-title"><span>02</span> {{ $event->speakers->count() > 1 ? 'Les intervenants' : 'L\'intervenant' }}</h4>

                            @foreach($keynotes as $speaker)
                            <div class="upac-speaker is-keynote" wire:key="speaker-{{ $speaker->id }}">
                                <div class="upac-speaker-photo">
                                    <img src="{{ $speaker->image ? asset('storage/'.$speaker->image) : asset('assets/images/logo.png') }}" alt="{{ $speaker->name }}">
                                </div>
                                <div class="upac-speaker-info">
                                    <span class="upac-speaker-role"><i class="ri-mic-line"></i> {{ \App\Models\LookupOption::label('speaker_role', 'keynote') }}</span>
                                    <h5 class="upac-speaker-name">{{ $speaker->name }}</h5>
                                    @if($speaker->title)<span class="upac-speaker-title">{{ $speaker->title }}</span>@endif
                                    @if($speaker->bio)<p class="upac-speaker-bio">{{ $speaker->bio }}</p>@endif
                                    @include('livewire.partials.speaker-socials', ['speaker' => $speaker])
                                </div>
                            </div>
                            @endforeach

                            @if($others->isNotEmpty())
                            <div class="row g-4">
                                @foreach($others as $speaker)
                                <div class="col-md-4 col-sm-6" wire:key="speaker-{{ $speaker->id }}">
                                    <div class="upac-speaker">
                                        <div class="upac-speaker-photo">
                                            <img src="{{ $speaker->image ? asset('storage/'.$speaker->image) : asset('assets/images/logo.png') }}" alt="{{ $speaker->name }}">
                                        </div>
                                        <span class="upac-speaker-role">{{ \App\Models\LookupOption::label('speaker_role', $speaker->pivot->role, 'Invité') }}</span>
                                        <h5 class="upac-speaker-name">{{ $speaker->name }}</h5>
                                        @if($speaker->title)<span class="upac-speaker-title">{{ $speaker->title }}</span>@endif
                                        @include('livewire.partials.speaker-socials', ['speaker' => $speaker])
                                        @if($speaker->bio)
                                        <details class="upac-speaker-more">
                                            <summary>{{ __('Biographie') }}</summary>
                                            <p>{{ $speaker->bio }}</p>
                                        </details>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endif

                        @if($event->hasDocument())
                        <div class="upac-evd-block">
                            <h4 class="upac-evd-section-title"><span>{{ $event->speakers->isNotEmpty() ? '03' : '02' }}</span> {{ $event->documentLabel() }}</h4>
                            @if($event->isReadableOnline())
                                <x-document-viewer
                                    :url="$event->documentUrl()"
                                    :download-url="route('event-document', $event->slug)"
                                    :type="$event->isPdf() ? 'pdf' : 'image'"
                                    :title="$event->documentLabel()"
                                    :file-name="$event->document_name" />
                            @else
                                <a class="upac-evd-file" href="{{ route('event-document', $event->slug) }}">
                                    <i class="ri-file-text-line"></i>
                                    <span><strong>{{ $event->documentLabel() }}</strong><small>{{ $event->document_name ?? strtoupper($event->documentExtension()) }}</small></span>
                                    <i class="ri-download-2-line ms-auto"></i>
                                </a>
                            @endif
                        </div>
                        @endif

                        <!-- inscription start -->
                        <div id="inscription" class="upac-event-registration upac-evd-block rs-postbox-comment-form">
                            <div class="upac-evd-reg-head">
                                <div>
                                    <h4 class="upac-evd-section-title mb-5">{{ __('Réservez votre place') }}</h4>
                                    <p class="mb-0">
                                        @if($event->isFree()) Participation gratuite, inscription obligatoire.
                                        @else Participation : <strong>{{ $event->priceLabel() }}</strong>, paiement sécurisé par Mobile Money ou carte. @endif
                                    </p>
                                </div>
                                <span class="upac-evd-reg-price {{ $event->isFree() ? 'is-free' : '' }}">{{ $event->priceLabel() }}</span>
                            </div>

                            @if($confirmedReference)
                                <div class="upac-event-notice is-success">
                                    <h5>{{ __('Votre inscription est confirmée !') }}</h5>
                                    <p>{{ __('Votre référence :') }} <strong>{{ $confirmedReference }}</strong></p>
                                    <p class="mb-0">{{ __('Un email de confirmation vous a été envoyé. Présentez cette référence à l\'accueil le jour de l\'événement.') }}</p>
                                    @if($this->receiptUrl)
                                        <p class="mb-0 mt-2"><a href="{{ $this->receiptUrl }}" target="_blank" rel="noopener"><i class="ri-file-download-line"></i> Télécharger mon reçu (PDF)</a></p>
                                    @endif
                                </div>

                            @elseif($pendingReference)
                                @if(! $this->waitingExpired)
                                <div class="upac-event-notice is-pending" wire:poll.10s="checkPayment">
                                    <div class="upac-spinner"></div>
                                    <h5>{{ __('En attente de votre paiement…') }}</h5>
                                    <p>{{ __('Une demande de paiement de') }} <strong>{{ $event->priceLabel() }}</strong> {{ __('a été envoyée sur votre téléphone. Validez-la en saisissant votre code PIN Mobile Money.') }}</p>
                                    <p class="mb-0 small">Référence : {{ $pendingReference }} — cette page se met à jour automatiquement (encore ~{{ max(1, (int) ceil($this->remainingSeconds / 60)) }} min).</p>
                                    <button type="button" wire:click="cancelWaiting" class="rs-btn is-transparent mt-2">{{ __('Changer de moyen de paiement') }}</button>
                                </div>
                                @else
                                <div class="upac-event-notice is-pending">
                                    <h5>{{ __('Nous n\'avons pas encore reçu la confirmation du paiement.') }}</h5>
                                    <p>{{ __('Si vous avez validé le paiement, il sera confirmé automatiquement et vous recevrez un email. Référence :') }} <strong>{{ $pendingReference }}</strong></p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" wire:click="checkPayment" wire:loading.attr="disabled" class="rs-btn has-theme-yellow">
                                            <span wire:loading.remove wire:target="checkPayment">{{ __('Vérifier à nouveau') }}</span>
                                            <span wire:loading wire:target="checkPayment">{{ __('Vérification…') }}</span>
                                        </button>
                                        <button type="button" wire:click="cancelWaiting" class="rs-btn is-transparent">{{ __('Recommencer') }}</button>
                                    </div>
                                </div>
                                @endif

                            @elseif($event->isPast())
                                <div class="upac-event-notice">
                                    <p class="mb-0">{{ __('Cet événement est terminé. Consultez nos') }} <a href="{{ route('events') }}">{{ __('événements à venir') }}</a>.</p>
                                </div>

                            @elseif(! $event->canRegister())
                                <div class="upac-event-notice">
                                    <p class="mb-0">
                                        @if(! $event->registration_enabled)
                                            Les inscriptions en ligne ne sont pas ouvertes pour cet événement.
                                        @else
                                            Cet événement est complet.
                                        @endif
                                    </p>
                                </div>

                            @else
                                <form wire:submit.prevent="register">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="first_name" type="text" placeholder="{{ __('Votre prénom *') }}">
                                                </div>
                                                @error('first_name') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="last_name" type="text" placeholder="{{ __('Votre nom *') }}">
                                                </div>
                                                @error('last_name') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="email" type="email" placeholder="{{ __('Adresse email *') }}">
                                                </div>
                                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="phone" type="tel" placeholder="{{ __('Téléphone * (ex : 0812345678)') }}">
                                                </div>
                                                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        @unless($event->isFree())
                                        <div class="col-12">
                                            <p class="mb-10"><strong>Frais de participation : {{ $event->priceLabel() }}</strong> {{ __('— choisissez votre moyen de paiement :') }}</p>
                                        </div>
                                        <div class="col-md-6 mb-20">
                                            <label class="upac-pay-option {{ $payment_method === 'mobile_money' ? 'is-active' : '' }}">
                                                <input type="radio" wire:model.live="payment_method" value="mobile_money" class="form-check-input me-2">
                                                <span><strong>{{ __('Mobile Money') }}</strong><br><small>{{ __('M-Pesa, Orange Money, Airtel Money, Africell') }}</small></span>
                                            </label>
                                        </div>
                                        <div class="col-md-6 mb-20">
                                            <label class="upac-pay-option {{ $payment_method === 'card' ? 'is-active' : '' }}">
                                                <input type="radio" wire:model.live="payment_method" value="card" class="form-check-input me-2">
                                                <span><strong>{{ __('Carte bancaire') }}</strong><br><small>{{ __('Visa / Mastercard') }}</small></span>
                                            </label>
                                        </div>
                                        @if($payment_method === 'mobile_money')
                                        <div class="col-12 mb-20">
                                            <small class="text-muted">{{ __('La demande de paiement sera envoyée au numéro de téléphone indiqué ci-dessus.') }}</small>
                                        </div>
                                        @endif
                                        @error('payment_method') <div class="col-12"><span class="text-danger small">{{ $message }}</span></div> @enderror
                                        @endunless

                                        <div class="col-12 mb-20">
                                            <div class="rs-form-check">
                                                <input wire:model="terms" id="terms" type="checkbox">
                                                <label for="terms">J'accepte que mes informations soient utilisées pour la gestion de cet événement (<a href="{{ route('page', 'politique-de-confidentialite') }}" target="_blank" style="text-decoration: underline">{{ __('politique de confidentialité') }}</a>).</label>
                                            </div>
                                            @error('terms') <span class="text-danger small">{{ __('Veuillez accepter pour continuer.') }}</span> @enderror
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" wire:loading.attr="disabled" class="rs-btn has-theme-yellow hover-white w-100">
                                                <span wire:loading.remove wire:target="register">
                                                    @if($event->isFree())
                                                        Je m'inscris
                                                    @else
                                                        Payer {{ $event->priceLabel() }} et m'inscrire
                                                    @endif
                                                </span>
                                                <span wire:loading wire:target="register">{{ __('Traitement en cours...') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                        <!-- inscription end -->
                    </div>

                    <div class="col-xl-4 col-lg-4">
                        <div class="upac-evd-sidebar">

                            <!-- billet -->
                            <div class="upac-ticket">
                                <div class="upac-ticket-top">
                                    <span class="upac-ticket-label">{{ __('Billet d\'entrée') }}</span>
                                    <span class="upac-ticket-price">{{ $event->priceLabel() }}</span>
                                    <span class="upac-ticket-date">{{ ucfirst($event->event_date?->translatedFormat('l d F Y')) }}@if($event->timeRange()) · {{ $event->timeRange() }}@endif</span>
                                </div>
                                <div class="upac-ticket-bottom">
                                    @if($fill !== null && ! $event->isPast())
                                    <div class="upac-ev-fill">
                                        <div class="d-flex justify-content-between mb-5"><small>{{ __('Places réservées') }}</small><small><strong>{{ $fill }} %</strong></small></div>
                                        <div class="upac-ev-fill-bar"><span style="width: {{ $fill }}%"></span></div>
                                        <small>{{ $remaining }} place{{ $remaining > 1 ? 's' : '' }} disponible{{ $remaining > 1 ? 's' : '' }} sur {{ $event->available_tickets }}</small>
                                    </div>
                                    @endif

                                    @if($event->startsAt() && $event->startsAt()->isFuture())
                                        <x-event-countdown :event="$event" compact class="mb-20" />
                                    @endif

                                    @if($confirmedReference)
                                        <div class="upac-ticket-ok"><i class="ri-checkbox-circle-fill"></i> {{ __('Votre place est réservée') }}<br><small>Réf. {{ $confirmedReference }}</small></div>
                                    @elseif($event->canRegister())
                                        <a class="rs-btn has-theme-yellow w-100" href="#inscription">{{ __('Je réserve ma place') }}</a>
                                    @elseif(! $event->isPast())
                                        <div class="upac-ticket-closed">{{ $event->registration_enabled ? 'Complet' : 'Inscriptions fermées' }}</div>
                                    @endif

                                    @if($event->hasDocument())
                                    <a class="upac-ticket-link" href="{{ route('event-document', $event->slug) }}"><i class="ri-download-2-line"></i> Télécharger : {{ $event->documentLabel() }}</a>
                                    @endif

                                    <x-upac-share class="upac-evd-share" :url="$pageUrl" :title="$event->title" />
                                </div>
                            </div>

                            @if(! $event->is_online && $event->location)
                            <div class="upac-evd-side-card" wire:ignore>
                                <h5 class="upac-evd-side-title"><i class="ri-map-pin-2-line"></i> {{ __('Trouver le lieu') }}</h5>
                                <p class="small mb-15">{{ $event->location }}</p>
                                <div class="upac-evd-map">
                                    <iframe src="https://maps.google.com/maps?q={{ urlencode($event->location) }}&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Carte : {{ $event->location }}"></iframe>
                                </div>
                                <a class="upac-ticket-link" href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($event->location) }}" target="_blank" rel="noopener"><i class="ri-route-line"></i> {{ __('Itinéraire') }}</a>
                            </div>
                            @endif

                            @if($socials->isNotEmpty())
                            <div class="upac-evd-side-card">
                                <h5 class="upac-evd-side-title"><i class="ri-heart-line"></i> {{ __('Suivez-nous') }}</h5>
                                <div class="theme-social has-border">
                                    @foreach($socials as $social)
                                    <a href="{{ $social->url }}" target="_blank" rel="noopener"><i class="{{ $social->icon }}"></i></a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- event details area end -->
        <section class="upac-evd-comments" style="padding: 0 0 80px;">
            <div class="container"><div class="row"><div class="col-xl-8 col-lg-8">
                <livewire:components.comments type="event" :target-id="$event->id" :key="'cmt-event-' . $event->id" />
            </div></div></div>
        </section>
        @if($otherEvents->isNotEmpty())
        <section class="upac-art-more">
            <div class="container">
                <div class="upac-art-more-head">
                    <div>
                        <span>{{ __('À ne pas manquer') }}</span>
                        <h2>{{ __('Nos prochains rendez-vous') }}</h2>
                    </div>
                    <a href="{{ route('events') }}">{{ __('Tout l\'agenda') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="upac-art-grid">
                    @foreach($otherEvents as $other)
                        <a href="{{ route('event-details', $other->slug) }}" class="upac-art-mini" wire:key="other-{{ $other->id }}">
                            <div class="upac-art-mini-media">
                                <img src="{{ $other->coverUrl() }}" alt="" loading="lazy">
                                <span class="upac-art-mini-badge">{{ $other->priceLabel() }}</span>
                                @if($other->event_date)
                                    <span class="upac-art-mini-date"><b>{{ $other->event_date->format('d') }}</b><small>{{ $other->event_date->translatedFormat('M') }}</small></span>
                                @endif
                            </div>
                            <div class="upac-art-mini-body">
                                <small><i class="{{ $other->is_online ? 'ri-live-line' : 'ri-map-pin-2-line' }}" aria-hidden="true"></i> {{ $other->placeLabel() }}@if($other->timeRange()) · {{ $other->timeRange() }}@endif</small>
                                <strong>{{ $other->title }}</strong>
                                <em>{{ __('Voir l\'événement') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></em>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        @if($event->canRegister() && ! $confirmedReference)
        <!-- barre d'inscription mobile -->
        <div class="upac-evd-mobile-cta">
            <span><small>{{ $event->event_date?->translatedFormat('d M') }}</small><strong>{{ $event->priceLabel() }}</strong></span>
            <a class="rs-btn has-theme-yellow" href="#inscription">{{ __('Réserver') }}</a>
        </div>
        @endif

    </main>
    <!-- Body main wrapper end -->

    <style>
        /* ---------- Hero ---------- */
        .upac-evd-hero { position: relative; z-index: 1; padding: 170px 0 140px; color: #fff; isolation: isolate; }
        /* Le menu « agenda » doit passer au-dessus de la bande d'infos quand il est ouvert */
        .upac-evd-hero:has(.upac-evd-cal.is-open) { z-index: 5; }
        .upac-evd-hero-media { position: absolute; inset: 0; z-index: -1; overflow: hidden; }
        .upac-evd-hero-bg { position: absolute; inset: -20px; z-index: -2; background-size: cover; background-position: center; animation: upac-kenburns 22s ease-in-out infinite alternate; }
        @keyframes upac-kenburns { from { transform: scale(1); } to { transform: scale(1.12) translate(-1.5%, -1%); } }
        .upac-evd-hero-overlay { position: absolute; inset: 0; z-index: -1; background: linear-gradient(90deg, rgba(0, 24, 44, .95) 0%, rgba(0, 58, 101, .85) 55%, rgba(0, 58, 101, .55) 100%); }
        .upac-evd-hero-overlay::before { content: ""; position: absolute; right: -140px; top: -140px; width: 520px; height: 520px; border-radius: 50%; border: 70px solid rgba(253, 199, 47, .08); }
        .upac-evd-hero-tags { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .upac-evd-format { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 30px; background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; }
        .upac-evd-title { color: #fff; font-size: clamp(30px, 4.4vw, 56px); line-height: 1.12; margin-bottom: 22px; text-wrap: balance; }
        .upac-evd-hero-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 8px; }
        .upac-ev-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .upac-ev-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 30px; font-size: 14px; background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .15); }
        .upac-ev-chips span i { color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-ev-chips span.is-free { background: var(--upac-green); border-color: var(--upac-green); }
        .upac-ev-chips span.is-free i { color: #fff; }
        .upac-ev-chips span.is-paid { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); font-weight: 700; }
        .upac-ev-chips span.is-paid i { color: inherit; }
        .upac-ev-ghost-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 22px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, .4); background: transparent; color: #fff; font-weight: 600; transition: background .3s, color .3s; }
        .upac-ev-ghost-btn:hover { background: #fff; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-evd-cal { position: relative; }
        .upac-evd-cal-menu { position: absolute; top: calc(100% + 8px); left: 0; z-index: 20; min-width: 220px; padding: 8px; background: #fff; border-radius: 12px; box-shadow: 0 20px 40px -12px rgba(0, 0, 0, .35); opacity: 0; visibility: hidden; transform: translateY(-6px); transition: all .25s; }
        .upac-evd-cal.is-open .upac-evd-cal-menu { opacity: 1; visibility: visible; transform: none; }
        .upac-evd-cal-menu a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: var(--rs-title-tertiary, var(--upac-ink)); font-weight: 500; }
        .upac-evd-cal-menu a:hover { background: var(--rs-bg-primary, var(--upac-cream)); color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-evd-cal-menu i { font-size: 18px; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-evd-glass { padding: 26px; border-radius: 18px; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .16); backdrop-filter: blur(10px); }
        .upac-evd-glass p, .upac-evd-glass a { color: rgba(255, 255, 255, .85); }
        .upac-evd-glass a { text-decoration: underline; }
        .upac-evd-glass-label { display: block; margin-bottom: 14px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-evd-live { display: flex; align-items: center; gap: 12px; font-size: 18px; font-weight: 600; }
        .upac-evd-live span { width: 12px; height: 12px; border-radius: 50%; background: #E53935; animation: upac-pulse-red 1.4s infinite; }
        @keyframes upac-pulse-red { 0% { box-shadow: 0 0 0 0 rgba(229, 57, 53, .7); } 100% { box-shadow: 0 0 0 14px rgba(229, 57, 53, 0); } }

        /* Badges */
        .upac-ev-badge { display: inline-block; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; color: #fff; background: rgba(5, 20, 53, .65); }
        .upac-ev-badge.is-live { background: #E53935; }
        .upac-ev-badge.is-hot { background: #F57C00; }
        .upac-ev-badge.is-full { background: var(--upac-muted); }
        .upac-ev-badge.is-soon { background: #fff; color: var(--rs-theme-blue, var(--upac-blue)); }

        /* ---------- Bande d'infos ---------- */
        .upac-evd-strip { position: relative; z-index: 3; margin-top: -60px; }
        .upac-evd-strip-grid { display: grid; grid-template-columns: repeat(4, 1fr); background: #fff; border-radius: 18px; box-shadow: 0 25px 50px -25px rgba(0, 31, 56, .45); overflow: hidden; }
        .upac-evd-strip-item { display: flex; align-items: center; gap: 14px; padding: 24px 26px; border-right: 1px solid var(--rs-border-primary, #eee); }
        .upac-evd-strip-item:last-child { border-right: 0; }
        .upac-evd-strip-item > i { flex: none; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: var(--rs-bg-primary, var(--upac-cream)); color: var(--rs-theme-blue, var(--upac-blue)); font-size: 22px; transition: transform .4s, background .4s, color .4s; }
        .upac-evd-strip-item:hover > i { transform: rotate(-8deg) scale(1.08); background: var(--rs-theme-blue, var(--upac-blue)); color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-evd-strip-item small { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--rs-text-secondary, var(--upac-muted)); }
        .upac-evd-strip-item strong { display: block; color: var(--rs-title-tertiary, var(--upac-ink)); font-size: 15px; line-height: 1.35; }
        @media (max-width: 991px) { .upac-evd-strip-grid { grid-template-columns: repeat(2, 1fr); } .upac-evd-strip-item:nth-child(2) { border-right: 0; } .upac-evd-strip-item:nth-child(-n+2) { border-bottom: 1px solid var(--rs-border-primary, #eee); } }
        @media (max-width: 575px) { .upac-evd-strip-grid { grid-template-columns: 1fr; } .upac-evd-strip-item { border-right: 0; border-bottom: 1px solid var(--rs-border-primary, #eee); } }

        /* ---------- Corps ---------- */
        .upac-evd-body { margin-top: -40px; padding: 110px 0 110px; }
        .upac-evd-card, .upac-event-registration { background: #fff; border-radius: 18px; padding: 38px; }
        .upac-evd-block { margin-top: 50px; }
        .upac-evd-section-title { display: flex; align-items: center; gap: 12px; font-size: 24px; margin-bottom: 26px; }
        .upac-evd-section-title span { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 10px; background: var(--rs-theme-blue, var(--upac-blue)); color: var(--rs-theme-yellow, var(--upac-yellow)); font-size: 14px; }
        .upac-event-description img { max-width: 100%; height: auto; border-radius: 12px; }
        .upac-evd-file { display: flex; align-items: center; gap: 16px; padding: 20px 24px; background: #fff; border-radius: 14px; border: 1px solid var(--rs-border-primary, #eee); color: var(--rs-title-tertiary, var(--upac-ink)); transition: border-color .3s, transform .3s; }
        .upac-evd-file:hover { border-color: var(--rs-theme-blue, var(--upac-blue)); transform: translateY(-2px); }
        .upac-evd-file i { font-size: 28px; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-evd-file small { display: block; color: var(--rs-text-secondary, var(--upac-muted)); }

        /* Intervenants */
        .upac-speaker { position: relative; height: 100%; text-align: center; padding: 30px 22px 24px; background: #fff; border-radius: 18px; transition: transform .4s, box-shadow .4s; }
        .upac-speaker:hover { transform: translateY(-6px); box-shadow: 0 24px 40px -24px rgba(0, 58, 101, .45); }
        .upac-speaker-photo { position: relative; width: 120px; height: 120px; margin: 0 auto 18px; border-radius: 50%; padding: 5px; background: conic-gradient(var(--rs-theme-yellow, var(--upac-yellow)), var(--rs-theme-blue, var(--upac-blue)), var(--rs-theme-yellow, var(--upac-yellow))); }
        .upac-speaker-photo img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 4px solid #fff; background: #fff; }
        .upac-speaker:hover .upac-speaker-photo { animation: upac-spin-ring 3s linear infinite; }
        .upac-speaker:hover .upac-speaker-photo img { animation: upac-spin-ring 3s linear infinite reverse; }
        @keyframes upac-spin-ring { to { transform: rotate(360deg); } }
        .upac-speaker-role { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 30px; background: var(--rs-bg-primary, var(--upac-cream)); color: var(--rs-theme-blue, var(--upac-blue)); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; }
        .upac-speaker-name { margin: 12px 0 4px; font-size: 19px; }
        .upac-speaker-title { display: block; font-size: 14px; color: var(--rs-text-secondary, var(--upac-muted)); }
        .upac-speaker-socials { display: flex; justify-content: center; gap: 6px; margin-top: 14px; }
        .upac-speaker-socials a { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--rs-bg-primary, var(--upac-cream)); color: var(--rs-theme-blue, var(--upac-blue)); font-size: 15px; transition: all .3s; }
        .upac-speaker-socials a:hover { background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; }
        .upac-speaker-more { margin-top: 14px; text-align: left; }
        .upac-speaker-more summary { cursor: pointer; text-align: center; font-size: 14px; font-weight: 600; color: var(--rs-theme-blue, var(--upac-blue)); list-style: none; }
        .upac-speaker-more summary::-webkit-details-marker { display: none; }
        .upac-speaker-more summary::after { content: " +"; }
        .upac-speaker-more[open] summary::after { content: " −"; }
        .upac-speaker-more p { margin: 10px 0 0; font-size: 14px; }
        .upac-speaker.is-keynote { display: flex; align-items: center; gap: 34px; text-align: left; padding: 34px; margin-bottom: 24px; background: linear-gradient(120deg, #fff 60%, rgba(253, 199, 47, .18)); border: 1px solid rgba(253, 199, 47, .5); }
        .upac-speaker.is-keynote .upac-speaker-photo { flex: none; width: 170px; height: 170px; margin: 0; }
        .upac-speaker.is-keynote .upac-speaker-role { background: var(--rs-theme-yellow, var(--upac-yellow)); color: var(--rs-title-tertiary, var(--upac-ink)); }
        .upac-speaker.is-keynote .upac-speaker-name { font-size: 26px; }
        .upac-speaker.is-keynote .upac-speaker-socials { justify-content: flex-start; }
        .upac-speaker-bio { margin: 12px 0 0; font-size: 15px; }
        @media (max-width: 767px) { .upac-speaker.is-keynote { flex-direction: column; text-align: center; } .upac-speaker.is-keynote .upac-speaker-socials { justify-content: center; } }

        /* Inscription */
        .upac-evd-reg-head { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding-bottom: 24px; margin-bottom: 28px; border-bottom: 1px dashed var(--rs-border-primary, #ddd); }
        .upac-evd-reg-price { flex: none; padding: 10px 18px; border-radius: 12px; background: var(--rs-theme-yellow, var(--upac-yellow)); font-family: var(--rs-ff-title); font-size: 22px; font-weight: 700; color: var(--rs-title-tertiary, var(--upac-ink)); }
        .upac-evd-reg-price.is-free { background: var(--upac-green); color: #fff; }
        .upac-event-registration input[type=checkbox] ~ label { color: var(--rs-text-primary, #4C4C4C); font-size: 15px; }
        .upac-event-registration input[type=checkbox] ~ label::after { border-color: var(--rs-theme-blue, var(--upac-blue)); z-index: 1; }
        .upac-event-registration input[type=checkbox] ~ label::before { color: #fff; z-index: 2; }
        .upac-event-registration input[type=checkbox]:checked ~ label::after { background-color: var(--rs-theme-blue, var(--upac-blue)); border-color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-event-notice { border-left: 4px solid var(--rs-theme-blue, var(--upac-blue)); background: var(--rs-bg-primary, var(--upac-cream)); padding: 20px 25px; border-radius: 8px; }
        .upac-event-notice.is-success { border-color: var(--upac-green); }
        .upac-event-notice.is-pending { border-color: var(--rs-theme-yellow, var(--upac-yellow)); }
        .upac-pay-option { display: flex; align-items: center; gap: 6px; border: 1px solid var(--rs-border-primary, #ddd); border-radius: 10px; padding: 14px 16px; cursor: pointer; height: 100%; transition: border-color .2s, box-shadow .2s; }
        .upac-pay-option.is-active { border-color: var(--rs-theme-blue, var(--upac-blue)); box-shadow: 0 0 0 1px var(--rs-theme-blue, var(--upac-blue)); }
        .upac-spinner { width: 32px; height: 32px; border: 3px solid rgba(0, 58, 101, .2); border-top-color: var(--rs-theme-blue, var(--upac-blue)); border-radius: 50%; animation: upac-spin 1s linear infinite; margin-bottom: 12px; }
        @keyframes upac-spin { to { transform: rotate(360deg); } }

        /* ---------- Barre latérale ---------- */
        .upac-evd-sidebar { position: sticky; top: 110px; display: flex; flex-direction: column; gap: 24px; }
        .upac-ticket { border-radius: 18px; overflow: hidden; box-shadow: 0 25px 50px -28px rgba(0, 31, 56, .55); }
        .upac-ticket-top { position: relative; padding: 28px; background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; }
        .upac-ticket-top::after { content: ""; position: absolute; left: 22px; right: 22px; bottom: -1px; border-bottom: 2px dashed rgba(255, 255, 255, .35); }
        .upac-ticket-label { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--rs-theme-yellow, var(--upac-yellow)); font-weight: 700; }
        .upac-ticket-price { display: block; margin: 6px 0; font-family: var(--rs-ff-title); font-size: 40px; font-weight: 700; line-height: 1.1; }
        .upac-ticket-date { font-size: 14px; color: rgba(255, 255, 255, .8); }
        .upac-ticket-bottom { position: relative; padding: 26px 28px 24px; background: #fff; }
        .upac-ticket-bottom::before, .upac-ticket-bottom::after { content: ""; position: absolute; top: -14px; width: 28px; height: 28px; border-radius: 50%; background: var(--rs-bg-primary, var(--upac-cream)); }
        .upac-ticket-bottom::before { left: -14px; }
        .upac-ticket-bottom::after { right: -14px; }
        .upac-ev-fill { margin-bottom: 20px; }
        .upac-ev-fill-bar { height: 8px; border-radius: 8px; background: var(--rs-bg-primary, var(--upac-cream)); overflow: hidden; }
        .upac-ev-fill-bar span { display: block; height: 100%; border-radius: 8px; background: linear-gradient(90deg, var(--rs-theme-blue, var(--upac-blue)), #1f7fc4); }
        .upac-ev-fill small { display: block; margin-top: 6px; font-size: 12.5px; color: var(--rs-text-secondary, var(--upac-muted)); }
        .upac-ticket-ok { padding: 14px; border-radius: 10px; background: rgba(21, 166, 86, .1); color: #0f7a3f; font-weight: 600; text-align: center; }
        .upac-ticket-ok i { font-size: 20px; vertical-align: middle; }
        .upac-ticket-closed { padding: 14px; border-radius: 10px; background: var(--rs-bg-primary, var(--upac-cream)); text-align: center; font-weight: 700; color: var(--rs-text-secondary, var(--upac-muted)); }
        .upac-ticket-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 16px; font-weight: 600; font-size: 14.5px; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-ticket-link:hover { color: #c99700; }
        .upac-evd-side-card { padding: 26px; background: #fff; border-radius: 18px; }
        .upac-evd-side-title { display: flex; align-items: center; gap: 8px; font-size: 18px; margin-bottom: 16px; }
        .upac-evd-side-title i { color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-evd-map iframe { width: 100%; height: 220px; border: 0; border-radius: 12px; display: block; }
        .upac-mini-event { display: flex; align-items: center; gap: 14px; padding: 10px 0; border-bottom: 1px solid var(--rs-border-primary, #eee); }
        .upac-mini-event img { flex: none; width: 64px; height: 64px; border-radius: 12px; object-fit: cover; transition: transform .4s; }
        .upac-mini-event:hover img { transform: scale(1.08) rotate(-2deg); }
        .upac-mini-event small { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--rs-theme-blue, var(--upac-blue)); }
        .upac-mini-event strong { display: block; font-size: 15px; line-height: 1.35; color: var(--rs-title-tertiary, var(--upac-ink)); }
        .upac-mini-event:hover strong { color: var(--rs-theme-blue, var(--upac-blue)); }

        /* Barre d'inscription mobile */
        .upac-evd-mobile-cta { display: none; }
        @media (max-width: 991px) {
            .upac-evd-sidebar { position: static; }
            .upac-evd-hero { padding: 130px 0 110px; }
            .upac-evd-card, .upac-event-registration { padding: 26px 22px; }
            .upac-evd-reg-head { flex-direction: column; align-items: flex-start; }
            .upac-evd-mobile-cta { position: fixed; left: 12px; right: 12px; bottom: 12px; z-index: 99; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 10px 10px 18px; border-radius: 14px; background: var(--rs-theme-blue, var(--upac-blue)); color: #fff; box-shadow: 0 16px 30px -10px rgba(0, 0, 0, .5); }
            .upac-evd-mobile-cta small { display: block; font-size: 12px; opacity: .75; text-transform: uppercase; }
            .upac-evd-mobile-cta strong { font-size: 18px; }
            .upac-evd-mobile-cta .rs-btn { padding: 12px 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .upac-evd-hero-bg, .upac-speaker:hover .upac-speaker-photo, .upac-speaker:hover .upac-speaker-photo img { animation: none; }
        }
        /* ---------- Harmonisation 2026 (même style que les actualités) ---------- */
        .upac-evd .upac-evd-hero { padding-bottom: 170px; }
        .upac-evd .upac-evd-hero-overlay { background: linear-gradient(100deg, rgba(0, 20, 45, .95) 0%, rgba(0, 40, 85, .86) 48%, rgba(0, 58, 101, .5) 100%); }
        .upac-evd-wave { z-index: 0; }
        .upac-evd .upac-evd-strip { margin-top: -100px; }
        .upac-evd .upac-evd-strip-grid { border-radius: 24px; }
        .upac-evd .upac-evd-body { margin-top: 0; padding: 60px 0 100px; background: transparent; }
        .upac-evd .upac-evd-card, .upac-evd .upac-event-registration { border-radius: 28px; padding: clamp(26px, 4vw, 46px); box-shadow: 0 30px 60px -50px rgba(0,31,56,.5); }
        .upac-evd .upac-speaker, .upac-evd .upac-evd-side-card, .upac-evd .upac-evd-file { border-radius: 24px; }
        .upac-evd .upac-ticket { border-radius: 24px; }
        .upac-evd .upac-evd-section-title span { border-radius: 12px; }
        .upac-evd-share { margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--upac-mist); justify-content: space-between; }
        .upac-evd-share .upac-share-btns a, .upac-evd-share .upac-share-btns button { width: 36px; height: 36px; font-size: 16px; }
        @media (max-width: 767px) { .upac-evd .upac-evd-body .row.g-5 { --bs-gutter-x: 1.5rem; } }
    </style>
    @include('partials.upac-article-styles')

    <script>
        // Menu « Ajouter à mon agenda » (délégation : survit aux mises à jour Livewire)
        if (!window.upacEventDetailsReady) {
            window.upacEventDetailsReady = true;
            document.addEventListener('click', (e) => {
                const toggle = e.target.closest('[data-cal-toggle]');
                document.querySelectorAll('.upac-evd-cal.is-open').forEach((menu) => {
                    if (!toggle || !menu.contains(toggle)) menu.classList.remove('is-open');
                });
                if (toggle) {
                    const wrap = toggle.closest('.upac-evd-cal');
                    wrap.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', wrap.classList.contains('is-open'));
                }
            });
        }
    </script>
</div>
