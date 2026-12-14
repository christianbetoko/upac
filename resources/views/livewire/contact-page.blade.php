@php
    $phones = $enterprise?->phones() ?? [];
    $whatsapp = $phones ? preg_replace('/^0/', '243', preg_replace('/[^0-9]/', '', $phones[0])) : null;
    $mapsQuery = urlencode('Université Panafricaine du Congo, Mont-Ngafula, Kinshasa');
@endphp

<div class="upac-ct">
    <main>

        {{-- ============ EN-TÊTE ============ --}}
        <section class="upac-ct-hero" wire:ignore>
            <div class="upac-ct-hero-bg" style="background-image: url('{{ asset('storage/pages/seed/facade-upac.jpg') }}')"></div>
            <div class="container">
                <nav class="upac-ct-crumbs upac-reveal" aria-label="Fil d'Ariane">
                    <a href="{{ route('home') }}">Accueil</a><i class="ri-arrow-right-s-line" aria-hidden="true"></i><span>Contact</span>
                </nav>
                <span class="upac-ct-kicker upac-reveal" style="--d: 80ms">Contact</span>
                <h1 class="upac-reveal" style="--d: 140ms">Parlons de <em>votre projet</em></h1>
                <p class="upac-reveal" style="--d: 200ms">Une question sur nos formations, l'admission ou la vie à l'UPAC ? Notre équipe vous répond.</p>
            </div>
        </section>

        {{-- ============ MOYENS DE CONTACT ============ --}}
        <div class="upac-ct-cards-wrap" wire:ignore>
            <div class="container">
                <div class="upac-ct-cards">
                    <div class="upac-ct-card upac-reveal">
                        <span class="upac-ct-card-icon"><i class="ri-mail-send-line" aria-hidden="true"></i></span>
                        <h2>Écrivez-nous</h2>
                        @if($enterprise?->email)
                            <a href="mailto:{{ $enterprise->email }}">{{ $enterprise->email }}</a>
                        @endif
                        <a href="#contact-form" class="upac-ct-card-more">Utiliser le formulaire <i class="ri-arrow-down-line" aria-hidden="true"></i></a>
                    </div>
                    <div class="upac-ct-card upac-reveal" style="--d: 90ms">
                        <span class="upac-ct-card-icon"><i class="ri-phone-line" aria-hidden="true"></i></span>
                        <h2>Appelez-nous</h2>
                        @forelse($phones as $phone)
                            <a href="{{ $enterprise->telLink($phone) }}">{{ $phone }}</a>
                        @empty
                            <p>Laissez-nous votre message : nous vous rappelons ou vous répondons par e-mail.</p>
                        @endforelse
                        @if($phones)
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="upac-ct-card-more">Écrire sur WhatsApp <i class="ri-whatsapp-line" aria-hidden="true"></i></a>
                        @endif
                    </div>
                    <div class="upac-ct-card upac-reveal" style="--d: 180ms">
                        <span class="upac-ct-card-icon"><i class="ri-map-pin-2-line" aria-hidden="true"></i></span>
                        <h2>Rendez-nous visite</h2>
                        <p>{{ $enterprise?->address ?: 'Mont-Ngafula, Kinshasa — RDC' }}</p>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapsQuery }}" target="_blank" rel="noopener" class="upac-ct-card-more">Itinéraire <i class="ri-direction-line" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ FORMULAIRE ============ --}}
        <section class="upac-ct-main">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="upac-ct-form upac-reveal" id="contact-form" wire:ignore.self>
                            @if($sent)
                                <div class="upac-ct-success">
                                    <span><i class="ri-check-double-line" aria-hidden="true"></i></span>
                                    <h2>Message envoyé !</h2>
                                    <p>Merci de nous avoir écrit. Une confirmation vous a été envoyée par e-mail et notre équipe vous répondra dans les meilleurs délais.</p>
                                    <button type="button" wire:click="nouveauMessage" class="upac-ct-btn is-outline">Écrire un autre message</button>
                                </div>
                            @else
                                <span class="upac-ct-eyebrow">Formulaire de contact</span>
                                <h2 class="upac-ct-title">Envoyez-nous un message</h2>
                                <p class="upac-ct-sub">Les champs marqués d'un astérisque (*) sont obligatoires.</p>

                                <form wire:submit.prevent="envoyer" novalidate>
                                    <div class="upac-ct-grid">
                                        <div class="upac-ct-field @error('first_name') has-error @enderror">
                                            <label for="first_name">Prénom *</label>
                                            <div class="upac-ct-input"><i class="ri-user-line" aria-hidden="true"></i><input id="first_name" wire:model="first_name" type="text" autocomplete="given-name" placeholder="Votre prénom"></div>
                                            @error('first_name')<small>{{ $message }}</small>@enderror
                                        </div>
                                        <div class="upac-ct-field @error('last_name') has-error @enderror">
                                            <label for="last_name">Nom *</label>
                                            <div class="upac-ct-input"><i class="ri-user-line" aria-hidden="true"></i><input id="last_name" wire:model="last_name" type="text" autocomplete="family-name" placeholder="Votre nom"></div>
                                            @error('last_name')<small>{{ $message }}</small>@enderror
                                        </div>
                                        <div class="upac-ct-field is-full @error('email') has-error @enderror">
                                            <label for="email">Adresse e-mail *</label>
                                            <div class="upac-ct-input"><i class="ri-at-line" aria-hidden="true"></i><input id="email" wire:model="email" type="email" autocomplete="email" placeholder="vous@exemple.com"></div>
                                            @error('email')<small>{{ $message }}</small>@enderror
                                        </div>
                                        <div class="upac-ct-field is-full @error('message') has-error @enderror">
                                            <label for="message">Message *</label>
                                            <div class="upac-ct-input is-area"><textarea id="message" wire:model="message" rows="6" placeholder="Comment pouvons-nous vous aider ?"></textarea></div>
                                            @error('message')<small>{{ $message }}</small>@enderror
                                        </div>
                                    </div>

                                    <label class="upac-ct-check @error('terms') has-error @enderror" for="terms">
                                        <input wire:model="terms" id="terms" type="checkbox">
                                        <span class="upac-ct-check-box"><i class="ri-check-line" aria-hidden="true"></i></span>
                                        <span>J'accepte les conditions d'utilisation et que mes données soient utilisées pour me répondre.</span>
                                    </label>
                                    @error('terms')<small class="upac-ct-error">{{ $message }}</small>@enderror

                                    <button type="submit" wire:loading.attr="disabled" wire:target="envoyer" class="upac-ct-btn">
                                        <span wire:loading.remove wire:target="envoyer">Envoyer le message <i class="ri-send-plane-2-line" aria-hidden="true"></i></span>
                                        <span wire:loading wire:target="envoyer"><i class="ri-loader-4-line upac-ct-spin" aria-hidden="true"></i> Envoi en cours…</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <aside class="upac-ct-aside upac-reveal" style="--d: 120ms" wire:ignore>
                            <h2>Vous cherchez peut-être…</h2>
                            <a href="{{ route('admission') }}" class="upac-ct-shortcut">
                                <i class="ri-user-add-line" aria-hidden="true"></i>
                                <span><strong>L'admission</strong><small>Conditions, dossier et inscription en ligne</small></span>
                                <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('faq') }}" class="upac-ct-shortcut">
                                <i class="ri-question-answer-line" aria-hidden="true"></i>
                                <span><strong>Les questions fréquentes</strong><small>Des réponses immédiates</small></span>
                                <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('communiques') }}" class="upac-ct-shortcut">
                                <i class="ri-megaphone-line" aria-hidden="true"></i>
                                <span><strong>Les communiqués</strong><small>Calendrier et informations officielles</small></span>
                                <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                            </a>
                            <a href="https://ent.upac-rdc.com" target="_blank" rel="noopener" class="upac-ct-shortcut">
                                <i class="ri-door-open-line" aria-hidden="true"></i>
                                <span><strong>L'espace étudiant</strong><small>Cours, notes et suivi</small></span>
                                <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                            </a>

                            <div class="upac-ct-promise">
                                <i class="ri-time-line" aria-hidden="true"></i>
                                <p>Chaque message est lu par notre équipe et transmis au service concerné.</p>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ CARTE ============ --}}
        <section class="upac-ct-map-wrap" wire:ignore>
            <div class="container">
                <div class="upac-ct-map upac-reveal">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d281.57565507420844!2d15.257819979058826!3d-4.435399576779028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a6a3b000d9caacf%3A0xa5b9f38c8cd24f0a!2sUniversit%C3%A9%20Panafricaine%20du%20Congo!5e1!3m2!1sfr!2scd!4v1784116885809!5m2!1sfr!2scd" title="Plan d'accès à l'Université Panafricaine du Congo" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    <div class="upac-ct-map-card">
                        <img src="{{ $enterprise?->logo_without_bg ? asset('storage/' . $enterprise->logo_without_bg) : asset('storage/pages/seed/logo-upac.png') }}" alt="" width="56" height="56">
                        <div>
                            <strong>Campus de Mont-Ngafula</strong>
                            <span>Réf. : Paroisse Saint Ignace / Cité verte</span>
                        </div>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapsQuery }}" target="_blank" rel="noopener" aria-label="Itinéraire vers l'UPAC"><i class="ri-direction-fill"></i></a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <style>
        .upac-ct { --blue: var(--rs-theme-blue, #003A65); --yellow: var(--rs-theme-yellow, #FDC72F); --red: #d7141a; --navy: #001f38; --ink: var(--rs-title-tertiary, #051435); --cream: #F6F4EE; --muted: #5f6b7a; overflow-x: clip; }
        .upac-ct .upac-reveal { opacity: 0; transform: translateY(24px); transition: opacity .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms), transform .8s cubic-bezier(.2,.8,.2,1) var(--d, 0ms); }
        .upac-ct .upac-reveal.is-visible { opacity: 1; transform: none; }
        .upac-ct #contact-form { scroll-margin-top: 120px; }

        /* En-tête */
        .upac-ct-hero { position: relative; overflow: hidden; padding: 150px 0 190px; background: var(--navy); color: #fff; text-align: center; }
        .upac-ct-hero-bg { position: absolute; inset: -20px; background-size: cover; background-position: center; opacity: .3; animation: upac-ct-zoom 20s ease-in-out infinite alternate; }
        .upac-ct-hero::after { content: ""; position: absolute; inset: 0; background: radial-gradient(ellipse at 50% 0%, rgba(0,58,101,.35), transparent 60%), linear-gradient(180deg, rgba(0,31,56,.4), var(--navy)); }
        .upac-ct-hero .container { position: relative; z-index: 1; }
        @keyframes upac-ct-zoom { to { transform: scale(1.08); } }
        .upac-ct-crumbs { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 26px; padding: 8px 16px; border-radius: 30px; background: rgba(255,255,255,.08); font-size: 14px; color: rgba(255,255,255,.7); }
        .upac-ct-crumbs a { color: #fff; }
        .upac-ct-crumbs a:hover { color: var(--yellow); }
        .upac-ct-kicker { display: flex; justify-content: center; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.6px; text-transform: uppercase; color: var(--yellow); }
        .upac-ct-kicker::before, .upac-ct-kicker::after { content: ""; width: 30px; height: 2px; background: var(--yellow); }
        .upac-ct-hero h1 { margin: 16px auto 18px; max-width: 760px; font-size: clamp(38px, 5.4vw, 68px); line-height: 1.08; color: #fff; }
        .upac-ct-hero h1 em { color: var(--yellow); }
        .upac-ct-hero p { max-width: 600px; margin: 0 auto; font-size: 18px; color: rgba(255,255,255,.75); }

        /* Moyens de contact */
        .upac-ct-cards-wrap { position: relative; z-index: 2; margin-top: -120px; }
        .upac-ct-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .upac-ct-card { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; padding: 32px 30px; border-radius: 26px; background: #fff; box-shadow: 0 40px 70px -40px rgba(0,31,56,.55); transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s; }
        .upac-ct-card:hover { transform: translateY(-6px); box-shadow: 0 46px 80px -40px rgba(0,31,56,.7); }
        .upac-ct-card-icon { display: inline-flex; width: 60px; height: 60px; align-items: center; justify-content: center; border-radius: 18px; background: var(--blue); color: var(--yellow); font-size: 27px; margin-bottom: 14px; transition: transform .4s, background-color .4s, color .4s; }
        .upac-ct-card:hover .upac-ct-card-icon { transform: rotate(-8deg); background: var(--yellow); color: var(--navy); }
        .upac-ct-card h2 { margin: 0 0 4px; font-size: 22px; color: var(--ink); }
        .upac-ct-card > a:not(.upac-ct-card-more) { font-size: 16.5px; font-weight: 600; color: var(--blue); word-break: break-word; }
        .upac-ct-card > a:not(.upac-ct-card-more):hover { color: var(--red); }
        .upac-ct-card p { margin: 0; font-size: 15.5px; line-height: 1.6; color: var(--muted); }
        .upac-ct-card-more { display: inline-flex; align-items: center; gap: 7px; margin-top: auto; padding-top: 16px; font-size: 14.5px; font-weight: 700; color: var(--ink); }
        .upac-ct-card-more i { display: inline-flex; width: 28px; height: 28px; align-items: center; justify-content: center; border-radius: 50%; background: var(--cream); transition: background-color .3s, transform .3s; }
        .upac-ct-card-more:hover { color: var(--blue); }
        .upac-ct-card-more:hover i { background: var(--yellow); transform: translateX(3px); }

        /* Formulaire */
        .upac-ct-main { padding: 100px 0 90px; }
        .upac-ct-form { padding: 46px; border-radius: 30px; background: var(--cream); }
        .upac-ct-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase; color: var(--blue); }
        .upac-ct-eyebrow::before { content: ""; width: 28px; height: 2px; background: var(--yellow); }
        .upac-ct-title { margin: 12px 0 6px; font-size: clamp(28px, 3vw, 38px); color: var(--ink); }
        .upac-ct-sub { margin: 0 0 30px; color: var(--muted); font-size: 15px; }
        .upac-ct-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .upac-ct-field.is-full { grid-column: 1 / -1; }
        .upac-ct-field label { display: block; margin-bottom: 8px; font-size: 14.5px; font-weight: 700; color: var(--ink); }
        .upac-ct-input { position: relative; display: flex; align-items: center; border-radius: 16px; background: #fff; border: 1.5px solid transparent; box-shadow: 0 1px 0 rgba(0,31,56,.04); transition: border-color .25s, box-shadow .25s; }
        .upac-ct-input > i { position: absolute; left: 18px; font-size: 19px; color: #9aa6b4; transition: color .25s; pointer-events: none; }
        .upac-ct-input input, .upac-ct-input textarea { width: 100%; height: 56px; padding: 0 18px 0 48px; border: 0; border-radius: 16px; background: transparent; font-size: 16px; color: var(--ink); outline: none; }
        .upac-ct-input textarea { height: auto; min-height: 160px; padding: 16px 18px; resize: vertical; line-height: 1.6; }
        .upac-ct-input:focus-within { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0,58,101,.1); }
        .upac-ct-input:focus-within > i { color: var(--blue); }
        .upac-ct-field small, .upac-ct-error { display: flex; align-items: center; gap: 5px; margin-top: 6px; font-size: 13.5px; font-weight: 600; color: var(--red); }
        .upac-ct-field small::before, .upac-ct-error::before { content: "\eca1"; font-family: remixicon; }
        .upac-ct-field.has-error .upac-ct-input { border-color: rgba(215,20,26,.6); }
        .upac-ct-check { position: relative; display: flex; align-items: flex-start; gap: 12px; margin: 24px 0 0; cursor: pointer; font-size: 15px; color: var(--muted); line-height: 1.5; }
        .upac-ct-check input { position: absolute; opacity: 0; width: 22px; height: 22px; margin: 0; }
        .upac-ct-check-box { display: inline-flex; flex: none; width: 24px; height: 24px; align-items: center; justify-content: center; border-radius: 7px; border: 2px solid #c2cad3; background: #fff; color: transparent; font-size: 16px; transition: background-color .2s, border-color .2s, color .2s; }
        .upac-ct-check input:checked + .upac-ct-check-box { background: var(--blue); border-color: var(--blue); color: var(--yellow); }
        .upac-ct-check input:focus-visible + .upac-ct-check-box { box-shadow: 0 0 0 4px rgba(0,58,101,.15); }
        .upac-ct-check.has-error .upac-ct-check-box { border-color: var(--red); }
        .upac-ct-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; margin-top: 28px; padding: 18px 28px; border: 0; border-radius: 50px; background: var(--blue); color: #fff; font-size: 16.5px; font-weight: 700; box-shadow: 0 18px 34px -18px rgba(0,58,101,.9); transition: background-color .3s, transform .3s, color .3s; }
        .upac-ct-btn span { display: inline-flex; align-items: center; gap: 10px; }
        .upac-ct-btn:hover { background: var(--yellow); color: var(--navy); transform: translateY(-2px); }
        .upac-ct-btn[disabled] { opacity: .75; transform: none; }
        .upac-ct-btn.is-outline { width: auto; background: transparent; color: var(--blue); border: 2px solid var(--blue); box-shadow: none; }
        .upac-ct-btn.is-outline:hover { background: var(--blue); color: #fff; }
        .upac-ct-spin { display: inline-block; animation: upac-ct-spin 1s linear infinite; }
        @keyframes upac-ct-spin { to { transform: rotate(360deg); } }
        .upac-ct-success { padding: 30px 10px; text-align: center; }
        .upac-ct-success > span { display: inline-flex; width: 86px; height: 86px; align-items: center; justify-content: center; border-radius: 50%; background: #1f9d55; color: #fff; font-size: 40px; box-shadow: 0 0 0 12px rgba(31,157,85,.15); animation: upac-ct-pop .6s cubic-bezier(.2,1.4,.4,1); }
        @keyframes upac-ct-pop { from { transform: scale(.4); opacity: 0; } }
        .upac-ct-success h2 { margin: 28px 0 10px; font-size: 30px; color: var(--ink); }
        .upac-ct-success p { max-width: 460px; margin: 0 auto 26px; color: var(--muted); }

        /* Colonne d'aide */
        .upac-ct-aside { position: sticky; top: 120px; }
        .upac-ct-aside > h2 { margin: 0 0 20px; font-size: 24px; color: var(--ink); }
        .upac-ct-shortcut { display: flex; align-items: center; gap: 16px; padding: 18px 20px; margin-bottom: 12px; border-radius: 20px; border: 1px solid rgba(0,31,56,.08); background: #fff; color: var(--ink); transition: border-color .3s, transform .3s, box-shadow .3s; }
        .upac-ct-shortcut > i:first-child { display: inline-flex; flex: none; width: 48px; height: 48px; align-items: center; justify-content: center; border-radius: 14px; background: var(--cream); color: var(--blue); font-size: 22px; transition: background-color .3s, color .3s; }
        .upac-ct-shortcut strong { display: block; font-size: 16px; }
        .upac-ct-shortcut small { display: block; font-size: 13.5px; color: var(--muted); }
        .upac-ct-shortcut > i:last-child { margin-left: auto; font-size: 19px; color: #a9b4c0; transition: transform .3s, color .3s; }
        .upac-ct-shortcut:hover { border-color: var(--blue); transform: translateX(4px); box-shadow: 0 20px 40px -30px rgba(0,31,56,.6); color: var(--ink); }
        .upac-ct-shortcut:hover > i:first-child { background: var(--blue); color: var(--yellow); }
        .upac-ct-shortcut:hover > i:last-child { color: var(--blue); transform: translate(2px, -2px); }
        .upac-ct-promise { display: flex; gap: 14px; align-items: center; margin-top: 22px; padding: 20px 22px; border-radius: 20px; background: var(--navy); color: rgba(255,255,255,.85); }
        .upac-ct-promise i { font-size: 28px; color: var(--yellow); }
        .upac-ct-promise p { margin: 0; font-size: 15px; color: inherit; }

        /* Carte */
        .upac-ct-map-wrap { padding-bottom: 110px; }
        .upac-ct-map { position: relative; height: 460px; border-radius: 30px; overflow: hidden; box-shadow: 0 40px 80px -50px rgba(0,31,56,.7); }
        .upac-ct-map iframe { width: 100%; height: 100%; border: 0; filter: saturate(.9); }
        .upac-ct-map-card { position: absolute; left: 24px; bottom: 24px; display: flex; align-items: center; gap: 14px; padding: 14px 14px 14px 16px; border-radius: 22px; background: rgba(255,255,255,.95); box-shadow: 0 24px 50px -24px rgba(0,31,56,.6); backdrop-filter: blur(8px); }
        .upac-ct-map-card img { width: 56px; height: 56px; object-fit: contain; }
        .upac-ct-map-card strong { display: block; font-size: 16px; color: var(--ink); }
        .upac-ct-map-card span { display: block; font-size: 13.5px; color: var(--muted); }
        .upac-ct-map-card a { display: inline-flex; width: 50px; height: 50px; align-items: center; justify-content: center; border-radius: 16px; background: var(--yellow); color: var(--navy); font-size: 22px; transition: background-color .3s, color .3s; }
        .upac-ct-map-card a:hover { background: var(--blue); color: #fff; }

        @media (max-width: 991px) {
            .upac-ct-cards { grid-template-columns: 1fr 1fr; }
            .upac-ct-cards > :last-child { grid-column: 1 / -1; }
            .upac-ct-aside { position: static; }
        }
        @media (max-width: 767px) {
            .upac-ct-hero { padding: 90px 0 150px; }
            .upac-ct-cards-wrap { margin-top: -100px; }
            .upac-ct-cards { grid-template-columns: 1fr; gap: 14px; }
            .upac-ct-card { padding: 24px; }
            .upac-ct-main { padding: 60px 0; }
            .upac-ct-form { padding: 28px 20px; border-radius: 24px; }
            .upac-ct-grid { grid-template-columns: 1fr; }
            .upac-ct-map { height: 380px; border-radius: 22px; }
            .upac-ct-map-card { left: 12px; right: 12px; bottom: 12px; }
            .upac-ct-map-wrap { padding-bottom: 70px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .upac-ct .upac-reveal { opacity: 1; transform: none; transition: none; }
            .upac-ct-hero-bg { animation: none; }
        }
    </style>

    <script>
        (() => {
            const root = document.querySelector('.upac-ct');
            if (!root) return;
            const reveal = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    entry.target.addEventListener('transitionend', () => entry.target.classList.remove('upac-reveal', 'is-visible'), { once: true });
                    reveal.unobserve(entry.target);
                });
            }, { threshold: 0.1 });
            root.querySelectorAll('.upac-reveal').forEach((el) => reveal.observe(el));
        })();
    </script>
</div>
