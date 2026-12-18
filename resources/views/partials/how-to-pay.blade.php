{{--
    Bloc « Comment payer » : paiement en ligne, comptes bancaires officiels (gérés au backoffice, Finance → Comptes Bancaires),
    guichet, référence à indiquer et avertissement anti-fraude.
    Paramètres : $reference (code de dossier, facultatif), $eyebrow, $title, $intro, $compact (sans en-tête).
--}}
@php
    $accounts = \App\Models\CompteBancaire::public()->get();
    $enterprise = $enterprise ?? \App\Support\Brand::enterprise();
    $reference = $reference ?? null;
    $compact = $compact ?? false;
@endphp
<div class="upac-pay" id="comment-payer" x-data="{ copied: null, copy(id, text) { navigator.clipboard?.writeText(text).then(() => { this.copied = id; setTimeout(() => this.copied = null, 2000); }); } }">
    @unless($compact)
        <div class="upac-pay-head">
            <span class="upac-pay-eyebrow">{{ $eyebrow ?? __('Paiement des frais') }}</span>
            <h2>{{ $title ?? __('Comment payer ?') }}</h2>
            <p>{{ $intro ?? __('Choisissez le moyen qui vous convient. Tous les paiements sont enregistrés par le service Finance de l\'université.') }}</p>
        </div>
    @endunless

    <div class="upac-pay-ways {{ $accounts->isEmpty() ? 'is-two' : '' }}">
        <div class="upac-pay-way is-main">
            <span class="upac-pay-way-icon"><i class="ri-smartphone-line" aria-hidden="true"></i></span>
            <strong>{{ __('En ligne') }}</strong>
            <p>{{ __('Les frais d\'inscription se paient par Mobile Money ou carte Visa / Mastercard, avec un reçu immédiat par email.') }}</p>
            <a href="{{ $reference ? route('admission', ['dossier' => $reference]) . '#paiement' : route('admission') }}">{{ __('Payer en ligne') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
        </div>
        @if($accounts->isNotEmpty())
            <div class="upac-pay-way">
                <span class="upac-pay-way-icon"><i class="ri-bank-line" aria-hidden="true"></i></span>
                <strong>{{ __('Virement ou dépôt bancaire') }}</strong>
                <p>{{ __('Sur l\'un des comptes officiels ci-dessous, en indiquant la référence de votre paiement.') }}</p>
            </div>
        @endif
        <div class="upac-pay-way">
            <span class="upac-pay-way-icon"><i class="ri-store-2-line" aria-hidden="true"></i></span>
            <strong>{{ __('Au guichet') }}</strong>
            <p>{{ __('Au service Finance de l\'université, aux heures d\'ouverture. Un reçu vous est remis sur place.') }}</p>
            <a href="{{ route('access') }}">{{ __('Plan d\'accès') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
        </div>
    </div>

    @if($accounts->isNotEmpty())
        <div class="upac-pay-accounts">
            <h3><i class="ri-shield-check-line" aria-hidden="true"></i> {{ $accounts->count() > 1 ? __('Nos comptes bancaires officiels') : __('Notre compte bancaire officiel') }}</h3>
            <div class="upac-pay-grid">
                @foreach($accounts as $account)
                    <div class="upac-pay-account" wire:key="acc-{{ $account->id }}">
                        <div class="upac-pay-account-top">
                            <span class="upac-pay-bank"><i class="ri-bank-line" aria-hidden="true"></i> {{ $account->name }}</span>
                            @if($account->currency)<span class="upac-pay-cur">{{ $account->currency }}</span>@endif
                        </div>
                        @if($account->tr('purpose'))<p class="upac-pay-purpose">{{ $account->tr('purpose') }}</p>@endif
                        <span class="upac-pay-label">{{ __('Numéro de compte') }}</span>
                        <div class="upac-pay-number">
                            <code>{{ $account->number }}</code>
                            <button type="button" @click="copy({{ $account->id }}, @js($account->number))" :class="{ 'is-done': copied === {{ $account->id }} }" aria-label="{{ __('Copier le numéro de compte') }}">
                                <i :class="copied === {{ $account->id }} ? 'ri-check-line' : 'ri-file-copy-line'" class="ri-file-copy-line" aria-hidden="true"></i>
                                <span x-text="copied === {{ $account->id }} ? @js(__('Copié !')) : @js(__('Copier'))">{{ __('Copier') }}</span>
                            </button>
                        </div>
                        <dl>
                            <div><dt>{{ __('Titulaire') }}</dt><dd>{{ $account->holderLabel() }}</dd></div>
                            @if($account->swift)<div><dt>{{ __('SWIFT / BIC') }}</dt><dd>{{ $account->swift }}</dd></div>@endif
                            @if($account->iban)<div><dt>IBAN</dt><dd>{{ $account->iban }}</dd></div>@endif
                        </dl>
                    </div>
                @endforeach
            </div>

            <div class="upac-pay-ref">
                <i class="ri-price-tag-3-line" aria-hidden="true"></i>
                <div>
                    <strong>{{ __('Référence à indiquer sur le bordereau') }}</strong>
                    @if($reference)
                        <p>{{ __('Votre nom complet et votre code de dossier :') }} <code>{{ $reference }}</code></p>
                    @else
                        <p>{{ __('Votre nom complet et votre code de dossier (ou votre numéro matricule si vous êtes déjà étudiant).') }}</p>
                    @endif
                    <small>{{ __('Après le paiement, envoyez une photo du bordereau à') }} @if($enterprise?->email)<a href="mailto:{{ $enterprise->email }}">{{ $enterprise->email }}</a>@else<a href="{{ route('contact') }}">{{ __('notre service') }}</a>@endif {{ __('pour accélérer sa validation.') }}</small>
                </div>
            </div>
        </div>
    @endif

    <div class="upac-pay-warn" role="note">
        <i class="ri-alarm-warning-line" aria-hidden="true"></i>
        <div>
            <strong>{{ __('Attention aux arnaques') }}</strong>
            <p>{{ __('L\'UPAC ne vous demandera jamais de payer sur un autre compte, ni sur un numéro Mobile Money personnel, par WhatsApp, SMS, appel ou email. Seuls les comptes affichés sur le site officiel') }} <strong>{{ \App\Support\Brand::websiteLabel() }}</strong> {{ __('sont valables. En cas de doute, contactez-nous avant de payer.') }}</p>
        </div>
    </div>
</div>

@once
<style>
    .upac-pay { color: #1d2433; text-align: left; scroll-margin-top: 150px; }
    .upac-pay-head { max-width: 720px; margin-bottom: 28px; }
    .upac-pay-eyebrow { display: inline-block; padding: 5px 14px; border-radius: 50px; background: #fff6dd; color: #8a6406; font-size: 12px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; }
    .upac-pay-head h2 { margin: 12px 0 8px; font-size: clamp(26px, 3vw, 36px); color: var(--upac-navy, #001F38); }
    .upac-pay-head p { margin: 0; color: #5b6576; font-size: 16px; }

    .upac-pay-ways { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .upac-pay-ways.is-two { grid-template-columns: repeat(2, 1fr); }
    .upac-pay-way { display: flex; flex-direction: column; gap: 6px; padding: 22px; border: 1px solid #e6ebf2; border-radius: 20px; background: #fff; }
    .upac-pay-way.is-main { border-color: transparent; background: linear-gradient(150deg, var(--upac-navy, #001F38), var(--upac-blue, #003A65)); color: #fff; box-shadow: 0 18px 40px -22px rgba(0, 31, 56, .8); }
    .upac-pay-way-icon { display: grid; place-items: center; width: 46px; height: 46px; margin-bottom: 6px; border-radius: 14px; background: #eef3f9; color: var(--upac-blue, #003A65); font-size: 22px; }
    .upac-pay-way.is-main .upac-pay-way-icon { background: var(--upac-yellow, #FDC72F); color: var(--upac-navy, #001F38); }
    .upac-pay-way strong { font-size: 18px; color: var(--upac-navy, #001F38); }
    .upac-pay-way.is-main strong { color: #fff; }
    .upac-pay-way p { margin: 0; font-size: 14.5px; line-height: 1.55; color: #5b6576; }
    .upac-pay-way.is-main p { color: rgba(255, 255, 255, .78); }
    .upac-pay-way a { margin-top: auto; padding-top: 10px; font-weight: 700; font-size: 14.5px; color: var(--upac-blue, #003A65); text-decoration: none; }
    .upac-pay-way.is-main a { color: var(--upac-yellow, #FDC72F); }
    .upac-pay-way a i { transition: transform .25s ease; display: inline-block; }
    .upac-pay-way a:hover i { transform: translateX(4px); }

    .upac-pay-accounts { margin-top: 30px; }
    .upac-pay-accounts h3 { display: flex; align-items: center; gap: 8px; margin: 0 0 14px; font-size: 19px; color: var(--upac-navy, #001F38); }
    .upac-pay-accounts h3 i { color: #12b76a; }
    .upac-pay-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
    .upac-pay-account { position: relative; padding: 20px 22px; border-radius: 20px; background: #fff; border: 1px solid #e6ebf2; border-top: 4px solid var(--upac-yellow, #FDC72F); box-shadow: 0 12px 30px -24px rgba(0, 31, 56, .5); }
    .upac-pay-account-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .upac-pay-bank { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 17px; color: var(--upac-navy, #001F38); }
    .upac-pay-bank i { color: var(--upac-blue, #003A65); }
    .upac-pay-cur { padding: 3px 10px; border-radius: 50px; background: #ecfdf3; color: #05603a; font-size: 12px; font-weight: 800; letter-spacing: .5px; }
    .upac-pay-purpose { margin: 4px 0 0; font-size: 13.5px; color: #6b7587; }
    .upac-pay-label { display: block; margin-top: 14px; font-size: 11.5px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: #8a94a6; }
    .upac-pay-number { display: flex; align-items: center; gap: 10px; margin-top: 6px; padding: 8px 8px 8px 14px; border-radius: 14px; background: #f5f7fb; }
    .upac-pay-number code { flex: 1; min-width: 0; font-family: 'Courier New', monospace; font-size: 17px; font-weight: 700; letter-spacing: 1px; color: var(--upac-navy, #001F38); background: none; padding: 0; word-break: break-all; }
    .upac-pay-number button { flex: none; display: inline-flex; align-items: center; gap: 5px; padding: 7px 12px; border: 0; border-radius: 10px; background: var(--upac-navy, #001F38); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .2s ease; }
    .upac-pay-number button.is-done { background: #12b76a; }
    .upac-pay-account dl { display: grid; gap: 4px; margin: 12px 0 0; }
    .upac-pay-account dl div { display: flex; justify-content: space-between; gap: 12px; font-size: 13.5px; }
    .upac-pay-account dt { font-weight: 400; color: #8a94a6; }
    .upac-pay-account dd { margin: 0; font-weight: 700; color: #1d2433; text-align: right; overflow-wrap: anywhere; }

    .upac-pay-ref, .upac-pay-warn { display: flex; gap: 14px; margin-top: 18px; padding: 18px 20px; border-radius: 18px; }
    .upac-pay-ref { background: #eef5fc; color: #0b3558; }
    .upac-pay-warn { background: #fff4f2; border: 1px solid #fcd5cf; color: #7a271a; }
    .upac-pay-ref > i, .upac-pay-warn > i { flex: none; font-size: 26px; }
    .upac-pay-ref > i { color: #0b5a94; }
    .upac-pay-warn > i { color: #d92d20; }
    .upac-pay-ref strong, .upac-pay-warn > div > strong { display: block; margin-bottom: 3px; font-size: 15.5px; }
    .upac-pay-ref p, .upac-pay-warn p { margin: 0; font-size: 14.5px; line-height: 1.6; color: inherit; }
    .upac-pay-ref code { padding: 2px 8px; border-radius: 6px; background: #fff; color: var(--upac-navy, #001F38); font-weight: 800; }
    .upac-pay-ref small { display: block; margin-top: 6px; font-size: 13px; opacity: .85; }
    .upac-pay-ref a { color: #0b5a94; font-weight: 700; }

    @media (max-width: 991px) { .upac-pay-ways, .upac-pay-ways.is-two { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .upac-pay-grid { grid-template-columns: 1fr; } .upac-pay-number code { font-size: 15px; } }
</style>
@endonce
