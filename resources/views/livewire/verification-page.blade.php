<div>
@section('meta_tags')
    <meta name="description" content="Vérifiez en ligne l'authenticité d'un diplôme ou d'une attestation délivré par l'Université Panafricaine du Congo, grâce à son code ou à son QR code.">
    <meta name="robots" content="noindex">
@endsection

<x-upac-hero
    :kicker="__('Authenticité des documents')"
    :title="__('Vérifier un <em>diplôme</em>')"
    :subtitle="__('Employeurs, institutions, universités : vérifiez en quelques secondes qu\'un diplôme ou une attestation a bien été délivré par l\'UPAC.')"
    :image="asset('storage/pages/seed/15ans-collation-2024-2025.jpg')"
    :crumbs="['Vérification des diplômes']" />

<section class="upac-verif">
    <div class="container">
        <div class="upac-verif-card">
            <form wire:submit="check" class="upac-verif-form">
                <label for="verif-code">{{ __('Code de vérification') }}</label>
                <div class="upac-verif-row">
                    <input id="verif-code" type="text" wire:model="code" placeholder="{{ __('UPAC-XXXX-XXXX') }}" autocomplete="off" autocapitalize="characters" maxlength="40">
                    <button type="submit" wire:loading.attr="disabled"><span wire:loading.remove wire:target="check"><i class="ri-shield-check-line"></i> {{ __('Vérifier') }}</span><span wire:loading wire:target="check">{{ __('Vérification…') }}</span></button>
                </div>
                @error('code')<p class="upac-verif-error">{{ $message }}</p>@enderror
                <p class="upac-verif-help"><i class="ri-qr-code-line"></i> {{ __('Le code figure sur le document, à côté du QR code. Scanner le QR code avec un téléphone ouvre directement cette page.') }}</p>
            </form>

            @if($throttled)
                <div class="upac-verif-result is-warn"><i class="ri-time-line"></i><div><strong>{{ __('Trop de vérifications') }}</strong><p>{{ __('Merci de patienter une minute avant de réessayer.') }}</p></div></div>
            @elseif($result && $result['state'] === 'valid')
                <div class="upac-verif-result is-valid">
                    <i class="ri-checkbox-circle-fill"></i>
                    <div>
                        <strong>{{ __('Document authentique') }}</strong>
                        <p>{{ __('Ce document a bien été délivré par l\'Université Panafricaine du Congo.') }}</p>
                        <dl>
                            <dt>{{ __('Document') }}</dt><dd>{{ $result['type'] }}</dd>
                            <dt>{{ __('Titulaire') }}</dt><dd>{{ $result['holder'] }}</dd>
                            <dt>{{ __('Intitulé') }}</dt><dd>{{ $result['program'] }}</dd>
                            @if($result['department'])<dt>{{ __('Filière') }}</dt><dd>{{ $result['department'] }}</dd>@endif
                            @if($result['mention'])<dt>{{ __('Mention') }}</dt><dd>{{ $result['mention'] }}</dd>@endif
                            @if($result['year'])<dt>{{ __('Année académique') }}</dt><dd>{{ $result['year'] }}</dd>@endif
                            <dt>{{ __('Délivré le') }}</dt><dd>{{ $result['issued'] }}</dd>
                            <dt>{{ __('Code') }}</dt><dd class="is-mono">{{ $result['code'] }}</dd>
                        </dl>
                        <p class="upac-verif-small">{{ __('Vérifiez que ces informations correspondent exactement au document présenté.') }}</p>
                    </div>
                </div>
            @elseif($result && $result['state'] === 'revoked')
                <div class="upac-verif-result is-revoked">
                    <i class="ri-close-circle-fill"></i>
                    <div>
                        <strong>{{ __('Document annulé') }}</strong>
                        <p>{{ __('Ce code correspond à un document qui a été annulé par l\'université et n\'est plus valable.') }}</p>
                        @if($result['reason'])<p><em>Motif : {{ $result['reason'] }}</em></p>@endif
                        <p class="upac-verif-small">{{ __('Pour toute question, contactez le service académique via la') }} <a href="{{ route('contact') }}">{{ __('page Contact') }}</a>.</p>
                    </div>
                </div>
            @elseif($result && $result['state'] === 'unknown')
                <div class="upac-verif-result is-warn">
                    <i class="ri-error-warning-fill"></i>
                    <div>
                        <strong>{{ __('Code introuvable') }}</strong>
                        <p>{{ __('Aucun document ne correspond au code') }} <span class="is-mono">{{ $searched }}</span>{{ __('. Vérifiez la saisie. Si le code est correct, le document n\'a peut-être pas été émis par l\'UPAC, ou il est antérieur à ce service : contactez le service académique via la') }} <a href="{{ route('contact') }}">{{ __('page Contact') }}</a>.</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="upac-verif-why">
            <div><i class="ri-shield-keyhole-line"></i><h3>{{ __('Fiable') }}</h3><p>{{ __('Les informations proviennent directement du registre de l\'université.') }}</p></div>
            <div><i class="ri-flashlight-line"></i><h3>{{ __('Instantané') }}</h3><p>{{ __('Un code ou un QR code suffit, sans inscription ni démarche.') }}</p></div>
            <div><i class="ri-lock-line"></i><h3>{{ __('Discret') }}</h3><p>{{ __('Seules les informations imprimées sur le document sont affichées.') }}</p></div>
        </div>
    </div>
</section>

<style>
    .upac-verif { padding: 10px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-verif-card { max-width: 760px; margin: -60px auto 0; position: relative; z-index: 2; padding: 38px 40px; border-radius: 26px; background: #fff; box-shadow: 0 30px 60px -30px rgba(0, 31, 56, .35); }
    .upac-verif-form label { display: block; margin-bottom: 8px; font-weight: 700; color: var(--upac-navy, #001F38); }
    .upac-verif-row { display: flex; gap: 10px; }
    .upac-verif-row input { flex: 1; min-width: 0; height: 54px; padding: 0 18px; border: 2px solid #dde3ec; border-radius: 14px; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: 18px; letter-spacing: 1px; text-transform: uppercase; outline: none; }
    .upac-verif-row input:focus { border-color: var(--upac-navy, #001F38); }
    .upac-verif-row button { flex: none; height: 54px; padding: 0 24px; border: 0; border-radius: 14px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; cursor: pointer; }
    .upac-verif-error { margin: 8px 0 0; color: #b42318; font-weight: 600; }
    .upac-verif-help { margin: 12px 0 0; color: #6b7587; font-size: 14px; }
    .upac-verif-result { display: flex; gap: 16px; margin-top: 26px; padding: 22px 24px; border-radius: 18px; }
    .upac-verif-result > i { flex: none; font-size: 38px; line-height: 1; }
    .upac-verif-result strong { display: block; font-size: 20px; margin-bottom: 4px; }
    .upac-verif-result p { margin: 0 0 8px; }
    .upac-verif-result.is-valid { background: #ecfdf3; color: #054f31; } .upac-verif-result.is-valid > i { color: #12b76a; }
    .upac-verif-result.is-revoked { background: #fef3f2; color: #7a271a; } .upac-verif-result.is-revoked > i { color: #d92d20; }
    .upac-verif-result.is-warn { background: #fffaeb; color: #7a4a05; } .upac-verif-result.is-warn > i { color: #dc8a06; }
    .upac-verif-result dl { display: grid; grid-template-columns: 160px 1fr; gap: 8px 16px; margin: 14px 0; padding: 16px; border-radius: 12px; background: #fff; color: #1d2433; }
    .upac-verif-result dt { color: #6b7587; font-weight: 600; }
    .upac-verif-result dd { margin: 0; font-weight: 600; }
    .is-mono { font-family: ui-monospace, SFMono-Regular, Consolas, monospace; }
    .upac-verif-small { font-size: 13px; opacity: .85; }
    .upac-verif-why { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; max-width: 980px; margin: 50px auto 0; }
    .upac-verif-why > div { padding: 24px; border-radius: 18px; background: #fff; text-align: center; }
    .upac-verif-why i { font-size: 30px; color: #b9860a; }
    .upac-verif-why h3 { margin: 8px 0 6px; font-size: 18px; color: var(--upac-navy, #001F38); }
    .upac-verif-why p { margin: 0; color: #5d6778; font-size: 14.5px; }
    @media (max-width: 767px) {
        .upac-verif-card { margin-top: -40px; padding: 26px 20px; }
        .upac-verif-row { flex-direction: column; }
        .upac-verif-result dl { grid-template-columns: 1fr; gap: 2px; }
        .upac-verif-result dd { margin-bottom: 8px; }
        .upac-verif-why { grid-template-columns: 1fr; }
    }
</style>
</div>
