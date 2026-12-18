{{-- Écran de suivi après l'envoi d'un dossier : code, état du paiement des frais, paiement ultérieur. --}}
@php($dossier = $this->dossier)
<div class="upac-dossier" @if($waitingPayment && ! $this->waitingExpired) wire:poll.10s="checkPayment" @endif>
    @if(! $dossier)
        <div class="upac-dossier-head">
            <span class="upac-dossier-icon is-warn"><i class="ri-error-warning-line"></i></span>
            <h2>{{ __('Dossier introuvable') }}</h2>
            <p>{{ __('Ce dossier n\'existe pas ou plus.') }}</p>
        </div>
    @else
        <div class="upac-dossier-head">
            <span class="upac-dossier-icon {{ $dossier->isPaid() ? 'is-ok' : 'is-sent' }}"><i class="{{ $dossier->isPaid() ? 'ri-checkbox-circle-line' : 'ri-mail-send-line' }}"></i></span>
            <span class="upac-admission__eyebrow">{{ __('Dossier d\'admission') }}</span>
            <h2>{{ $dossier->isPaid() ? 'Dossier complet, merci ' : 'Dossier bien reçu, ' }}{{ $dossier->first_name }} !</h2>
            <p>{{ __('Un email de confirmation avec votre carte d\'admission a été envoyé. Conservez votre code de dossier :') }}</p>
            <div class="upac-dossier-code" x-data="{ copied: false }">
                <strong>{{ $dossier->code }}</strong>
                <button type="button" x-on:click="navigator.clipboard?.writeText('{{ $dossier->code }}'); copied = true; setTimeout(() => copied = false, 1800)">
                    <i class="ri-file-copy-line" x-show="! copied"></i><i class="ri-check-line" x-show="copied" x-cloak></i>
                    <span x-text="copied ? 'Copié' : 'Copier'">{{ __('Copier') }}</span>
                </button>
            </div>
            @if($dossier->department)
                <small class="upac-dossier-program"><i class="ri-graduation-cap-line"></i> {{ $dossier->department->name }}@if($dossier->level) · {{ $dossier->level->name }}@endif</small>
            @endif
        </div>

        <div class="upac-dossier-pay is-{{ $dossier->payment_status ?: 'unpaid' }}">
            @if($dossier->isPaid())
                <div class="upac-dossier-status">
                    <i class="ri-shield-check-fill"></i>
                    <div>
                        <strong>{{ __('Frais d\'inscription réglés') }}</strong>
                        <span>{{ number_format((float) $dossier->amount_paid, 2, ',', ' ') }} {{ $dossier->payment_currency }} · {{ \App\Models\Admission::PAYMENT_METHODS[$dossier->payment_method] ?? '' }} · {{ $dossier->paid_at?->format('d/m/Y à H:i') }}</span>
                        <span>{{ __('Un reçu vous a été envoyé par email. Votre dossier va être étudié par le Service des Admissions.') }}</span>
                    </div>
                </div>
                @if($this->receiptUrl)
                    <div class="upac-dossier-actions">
                        <a href="{{ $this->receiptUrl }}" target="_blank" rel="noopener" class="upac-dossier-btn"><i class="ri-file-download-line"></i> Télécharger le reçu (PDF)</a>
                    </div>
                @endif
            @elseif($waitingPayment)
                <div class="upac-dossier-status">
                    @if(! $this->waitingExpired)
                        <span class="upac-dossier-spinner" aria-hidden="true"></span>
                        <div>
                            <strong>{{ $dossier->payment_method === 'card' ? 'Confirmation du paiement en cours…' : 'Validez le paiement sur votre téléphone' }}</strong>
                            <span>
                                @if($dossier->payment_method === 'mobile_money')
                                    Une demande de {{ $fee }} a été envoyée au {{ \App\Models\Payment::maskPhone($dossier->payment_phone) }}. Saisissez votre code PIN pour confirmer.
                                @else
                                    Nous attendons la confirmation de FlexPay. Cette page se met à jour toute seule.
                                @endif
                            </span>
                            <small class="upac-dossier-countdown" x-data="{ s: {{ $this->remainingSeconds }} }" x-init="setInterval(() => { if (s > 0) s-- }, 1000)" wire:key="cd-{{ $this->pollCount }}">
                                {{ __('Vérification automatique : encore') }} <span x-text="Math.floor(s / 60) + ' min ' + String(s % 60).padStart(2, '0') + ' s'"></span>
                            </small>
                        </div>
                    @else
                        <i class="ri-time-line"></i>
                        <div>
                            <strong>{{ __('Paiement toujours en attente') }}</strong>
                            <span>{{ __('Nous n\'avons pas encore reçu la confirmation. Si vous avez validé, elle arrivera sous peu et vous recevrez un reçu par email.') }}</span>
                        </div>
                    @endif
                </div>
                <div class="upac-dossier-actions">
                    @if($this->waitingExpired)
                        <button type="button" wire:click="retryCheck" class="upac-dossier-btn"><i class="ri-refresh-line"></i> {{ __('Vérifier à nouveau') }}</button>
                    @endif
                    <button type="button" wire:click="stopWaiting" class="upac-dossier-btn is-ghost">{{ __('Changer de moyen de paiement') }}</button>
                </div>
            @elseif($this->lastPayment?->status === 'review')
                <div class="upac-dossier-status">
                    <i class="ri-search-eye-line"></i>
                    <div>
                        <strong>{{ __('Paiement reçu, vérification en cours') }}</strong>
                        <span>Le service Finance contrôle votre paiement ({{ $this->lastPayment->amountLabel() }}). Vous recevrez votre reçu par email dès validation.</span>
                    </div>
                </div>
            @else
                @php($failed = in_array($this->lastPayment?->status, ['failed', 'expired'], true) || $dossier->payment_status === 'failed')
                <div class="upac-dossier-status">
                    <i class="{{ $failed ? 'ri-close-circle-line' : 'ri-wallet-3-line' }}"></i>
                    <div>
                        <strong>{{ $failed ? 'Le paiement n\'a pas abouti' : 'Frais d\'inscription à régler : ' . $fee }}</strong>
                        @if($failed && $this->lastPayment?->failure_reason)
                            <span class="upac-dossier-reason"><i class="ri-information-line"></i> {{ $this->lastPayment->failure_reason }}</span>
                        @endif
                        <span>{{ $failed ? 'Aucun montant n\'a été débité. ' : '' }}Votre dossier sera étudié dès réception des frais ({{ $fee }}). Payez maintenant en ligne, ou plus tard au guichet de l'université avec votre code de dossier.</span>
                    </div>
                </div>
                @if($paymentAvailable)
                    <form wire:submit="payNow" class="upac-dossier-form">
                        @include('livewire.partials.admission-payment-fields')
                        <button type="submit" class="upac-dossier-btn is-pay" wire:loading.attr="disabled" wire:target="payNow">
                            <span wire:loading.remove wire:target="payNow"><i class="ri-lock-line"></i> {{ __('Payer :fee', ['fee' => $fee]) }}</span>
                            <span wire:loading wire:target="payNow">{{ __('Envoi de la demande…') }}</span>
                        </button>
                    </form>
                @endif
                @if(\App\Models\CompteBancaire::public()->exists())
                    <details class="upac-dossier-bank">
                        <summary><i class="ri-bank-line"></i> {{ __('Payer plutôt par virement ou dépôt bancaire') }}</summary>
                        @include('partials.how-to-pay', ['compact' => true, 'reference' => $dossier->code])
                    </details>
                @endif
            @endif
        </div>
    @endif

    <style>
        .upac-dossier-bank { margin-top: 18px; text-align: left; }
        .upac-dossier-bank > summary { cursor: pointer; padding: 12px 16px; border-radius: 14px; background: #f5f7fb; font-weight: 700; color: var(--upac-navy, #001F38); list-style: none; }
        .upac-dossier-bank > summary::-webkit-details-marker { display: none; }
        .upac-dossier-bank[open] > summary { margin-bottom: 16px; }
        .upac-dossier-bank .upac-pay-ways { grid-template-columns: 1fr; }
    </style>

    <div class="upac-dossier-foot">
        <button type="button" wire:click="nouveauDossier" class="upac-dossier-link"><i class="ri-add-line"></i> {{ __('Déposer un autre dossier') }}</button>
        <a href="{{ route('home') }}" class="upac-dossier-link">{{ __('Retour à l\'accueil') }}</a>
    </div>
</div>
