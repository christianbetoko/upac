<div>
@section('meta_tags')
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
    @if($event->image_cover)
    <meta property="og:image" content="{{ asset('storage/'.$event->image_cover) }}">
    <meta name="twitter:image" content="{{ asset('storage/'.$event->image_cover) }}">
    @endif
    <meta property="og:type" content="article">
    <meta name="twitter:title" content="{{ $event->title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
    <meta name="twitter:card" content="summary_large_image">
@endsection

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
                    <div class="col-xl-6 col-lg-10">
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
                                            <a href="{{route('events')}}">
                                                Événements
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="rs-breadcrumb-title-wrapper">
                                <h1 class="rs-breadcrumb-title">{{ $event->title }}</h1>
                                <span class="rs-breadcrumb-line"></span>
                            </div>
                            <p class="rs-breadcrumb-desc">
                                {{ $event->event_date?->translatedFormat('l d F Y') }} — {{ $event->placeLabel() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- event details area start -->
        <section class="rs-event-details section-space bg-primary">
            <div class="container">
                <div class="row g-5">
                    <div class="col-xl-8 col-lg-8">
                        <div class="rs-event-details">
                            @if($event->image_cover)
                            <div class="rs-event-details-thumb">
                                <img src="{{ asset('storage/'.$event->image_cover) }}" alt="{{ $event->title }}">
                            </div>
                            @endif
                            <div class="rs-event-content">
                                <h3 class="section-title has-theme-blue">{{ $event->title }}</h3>
                                <div class="rs-desc-text upac-event-description">
                                    {!! $event->description !!}
                                </div>
                            </div>
                        </div>

                        @if($event->speakers->isNotEmpty())
                        <div class="rs-team-area rs-team-two pt-65">
                            <h4 class="rs-team-sec-title mb-40">Intervenants</h4>
                            <div class="rs-team-wrapper">
                                @foreach($event->speakers as $speaker)
                                <div class="rs-team-item" wire:key="speaker-{{ $speaker->id }}">
                                    <div class="rs-team-thumb">
                                        <img src="{{ $speaker->image ? asset('storage/'.$speaker->image) : asset('assets/images/logo.png') }}" alt="{{ $speaker->name }}">
                                    </div>
                                    <div class="rs-team-content">
                                        <h5 class="rs-team-title">{{ $speaker->name }}</h5>
                                        <span class="rs-team-designation">
                                            {{ $speaker->title }}
                                            @if($speaker->pivot->role && $speaker->pivot->role !== 'guest')
                                                <br><small>{{ \App\Models\EventSpeakerRelation::ROLES[$speaker->pivot->role] ?? '' }}</small>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- inscription start -->
                        <div id="inscription" class="upac-event-registration rs-postbox-comment-form mt-60">
                            <h4 class="rs-team-sec-title mb-20">Inscription</h4>

                            @if($confirmedReference)
                                <div class="upac-event-notice is-success">
                                    <h5>Votre inscription est confirmée !</h5>
                                    <p>Votre référence : <strong>{{ $confirmedReference }}</strong></p>
                                    <p class="mb-0">Un email de confirmation vous a été envoyé. Présentez cette référence à l'accueil le jour de l'événement.</p>
                                </div>

                            @elseif($pendingReference)
                                @if(! $this->waitingExpired)
                                <div class="upac-event-notice is-pending" wire:poll.5s="checkPayment">
                                    <div class="upac-spinner"></div>
                                    <h5>En attente de votre paiement…</h5>
                                    <p>Une demande de paiement de <strong>{{ $event->priceLabel() }}</strong> a été envoyée sur votre téléphone. Validez-la en saisissant votre code PIN Mobile Money.</p>
                                    <p class="mb-0 small">Référence : {{ $pendingReference }} — cette page se met à jour automatiquement.</p>
                                </div>
                                @else
                                <div class="upac-event-notice is-pending">
                                    <h5>Nous n'avons pas encore reçu la confirmation du paiement.</h5>
                                    <p>Si vous avez validé le paiement, il sera confirmé automatiquement et vous recevrez un email. Référence : <strong>{{ $pendingReference }}</strong></p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" wire:click="checkPayment" wire:loading.attr="disabled" class="rs-btn has-theme-yellow">
                                            <span wire:loading.remove wire:target="checkPayment">Vérifier à nouveau</span>
                                            <span wire:loading wire:target="checkPayment">Vérification…</span>
                                        </button>
                                        <button type="button" wire:click="cancelWaiting" class="rs-btn is-transparent">Recommencer</button>
                                    </div>
                                </div>
                                @endif

                            @elseif($event->isPast())
                                <div class="upac-event-notice">
                                    <p class="mb-0">Cet événement est terminé. Consultez nos <a href="{{ route('events') }}">événements à venir</a>.</p>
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
                                                    <input wire:model="first_name" type="text" placeholder="Votre prénom *">
                                                </div>
                                                @error('first_name') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="last_name" type="text" placeholder="Votre nom *">
                                                </div>
                                                @error('last_name') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="email" type="email" placeholder="Adresse email *">
                                                </div>
                                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rs-contact-input-box mb-20">
                                                <div class="rs-contact-input">
                                                    <input wire:model="phone" type="tel" placeholder="Téléphone * (ex : 0812345678)">
                                                </div>
                                                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        @unless($event->isFree())
                                        <div class="col-12">
                                            <p class="mb-10"><strong>Frais de participation : {{ $event->priceLabel() }}</strong> — choisissez votre moyen de paiement :</p>
                                        </div>
                                        <div class="col-md-6 mb-20">
                                            <label class="upac-pay-option {{ $payment_method === 'mobile_money' ? 'is-active' : '' }}">
                                                <input type="radio" wire:model.live="payment_method" value="mobile_money" class="form-check-input me-2">
                                                <span><strong>Mobile Money</strong><br><small>M-Pesa, Orange Money, Airtel Money, Africell</small></span>
                                            </label>
                                        </div>
                                        <div class="col-md-6 mb-20">
                                            <label class="upac-pay-option {{ $payment_method === 'card' ? 'is-active' : '' }}">
                                                <input type="radio" wire:model.live="payment_method" value="card" class="form-check-input me-2">
                                                <span><strong>Carte bancaire</strong><br><small>Visa / Mastercard</small></span>
                                            </label>
                                        </div>
                                        @if($payment_method === 'mobile_money')
                                        <div class="col-12 mb-20">
                                            <small class="text-muted">La demande de paiement sera envoyée au numéro de téléphone indiqué ci-dessus.</small>
                                        </div>
                                        @endif
                                        @error('payment_method') <div class="col-12"><span class="text-danger small">{{ $message }}</span></div> @enderror
                                        @endunless

                                        <div class="col-12 mb-20">
                                            <div class="rs-form-check">
                                                <input wire:model="terms" id="terms" type="checkbox">
                                                <label for="terms">J'accepte que mes informations soient utilisées pour la gestion de cet événement.</label>
                                            </div>
                                            @error('terms') <span class="text-danger small">Veuillez accepter pour continuer.</span> @enderror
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
                                                <span wire:loading wire:target="register">Traitement en cours...</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                        <!-- inscription end -->
                    </div>

                    <div class="col-xl-4 col-lg-4">
                        <div class="rs-event-details-sidebar margin-15 rs-sidebar-sticky">
                            <div class="rs-event-details-meta sidebar-item">
                                <ul>
                                    @if($event->event_date)
                                    <li>
                                        <i class="ri-calendar-line"></i> {{ $event->event_date->translatedFormat('d F Y') }}
                                    </li>
                                    @endif
                                    @if($event->timeRange())
                                    <li>
                                        <i class="ri-time-line"></i> {{ $event->timeRange() }}
                                    </li>
                                    @endif
                                    <li>
                                        <i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-2-line' }}"></i> {{ $event->placeLabel() }}
                                    </li>
                                    <li>
                                        <i class="ri-ticket-2-line"></i> {{ $event->priceLabel() }}
                                    </li>
                                    @if(! $event->isPast() && $event->remainingTickets() !== null)
                                    <li>
                                        <i class="ri-group-line"></i> {{ $event->remainingTickets() }} place(s) restante(s)
                                    </li>
                                    @endif
                                </ul>
                                @if($event->canRegister() && ! $confirmedReference)
                                <div class="rs-event-details-btn">
                                    <a class="rs-btn hover-yellow w-100" href="#inscription">
                                        S'inscrire à l'événement
                                    </a>
                                </div>
                                @endif
                            </div>

                            @if(! $event->is_online && $event->location)
                            <div class="rs-event-details-map sidebar-item" wire:ignore>
                                <h5 class="rs-event-details-map-title mb-15">Trouver le lieu</h5>
                                <div class="rs-google-map">
                                    <iframe src="https://maps.google.com/maps?q={{ urlencode($event->location) }}&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                            @endif

                            @if($otherEvents->isNotEmpty())
                            <div class="sidebar-item">
                                <h5 class="rs-event-details-map-title mb-15">Autres événements à venir</h5>
                                <ul class="upac-other-events">
                                    @foreach($otherEvents as $other)
                                    <li>
                                        <a href="{{ route('event-details', $other->slug) }}">{{ $other->title }}</a>
                                        <small>{{ $other->event_date?->translatedFormat('d F Y') }}</small>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if($socials->isNotEmpty())
                            <div class="rs-event-details-social sidebar-item">
                                <h5 class="rs-event-details-social-title mb-15">Suivez-nous</h5>
                                <div class="theme-social has-border">
                                    @foreach($socials as $social)
                                    <a href="{{ $social->url }}" target="_blank"><i class="{{ $social->icon }}"></i></a>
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

    </main>
    <!-- Body main wrapper end -->

    <style>
        .upac-event-registration { background: #fff; border-radius: 15px; padding: 35px; }
        .upac-event-description img { max-width: 100%; height: auto; }
        .upac-event-registration input[type=checkbox] ~ label { color: var(--rs-text-primary, #4C4C4C); font-size: 15px; }
        .upac-event-registration input[type=checkbox] ~ label::after { border-color: var(--rs-theme-blue, #003A65); z-index: 1; }
        .upac-event-registration input[type=checkbox] ~ label::before { color: #fff; z-index: 2; }
        .upac-event-registration input[type=checkbox]:checked ~ label::after { background-color: var(--rs-theme-blue, #003A65); border-color: var(--rs-theme-blue, #003A65); }
        .upac-event-notice { border-left: 4px solid var(--rs-theme-blue, #003A65); background: var(--rs-bg-primary, #F6F4EE); padding: 20px 25px; border-radius: 8px; }
        .upac-event-notice.is-success { border-color: #15A656; }
        .upac-event-notice.is-pending { border-color: var(--rs-theme-yellow, #FDC72F); }
        .upac-pay-option { display: flex; align-items: center; gap: 6px; border: 1px solid var(--rs-border-primary, #ddd); border-radius: 6px; padding: 14px 16px; cursor: pointer; height: 100%; transition: border-color .2s; }
        .upac-pay-option.is-active { border-color: var(--rs-theme-blue, #003A65); box-shadow: 0 0 0 1px var(--rs-theme-blue, #003A65); }
        .upac-spinner { width: 32px; height: 32px; border: 3px solid rgba(0, 58, 101, .2); border-top-color: var(--rs-theme-blue, #003A65); border-radius: 50%; animation: upac-spin 1s linear infinite; margin-bottom: 12px; }
        @keyframes upac-spin { to { transform: rotate(360deg); } }
        .upac-other-events { list-style: none; padding: 0; margin: 0; }
        .upac-other-events li { padding: 8px 0; border-bottom: 1px solid var(--rs-border-primary, #eee); }
        .upac-other-events li:last-child { border-bottom: 0; }
        .upac-other-events a { display: block; font-weight: 600; color: var(--rs-title-tertiary, #051435); }
        .upac-other-events small { color: var(--rs-text-secondary, #656565); }
    </style>
</div>
