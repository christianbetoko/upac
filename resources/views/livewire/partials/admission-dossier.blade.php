{{-- Écran de suivi après l'envoi d'un dossier : code, état du paiement des frais, paiement ultérieur. --}}
@php($dossier = $this->dossier)
<div class="upac-dossier" @if($waitingPayment && ! $this->waitingExpired) wire:poll.10s="checkPayment" @endif>
    @if(! $dossier)
        <div class="upac-dossier-head">
            <span class="upac-dossier-icon is-warn"><i class="ri-error-warning-line"></i></span>
            <h2>Dossier introuvable</h2>
            <p>Ce dossier n'existe pas ou plus.</p>
        </div>
    @else
        <div class="upac-dossier-head">
            <span class="upac-dossier-icon {{ $dossier->isPaid() ? 'is-ok' : 'is-sent' }}"><i class="{{ $dossier->isPaid() ? 'ri-checkbox-circle-line' : 'ri-mail-send-line' }}"></i></span>
            <span class="upac-admission__eyebrow">Dossier d'admission</span>
            <h2>{{ $dossier->isPaid() ? 'Dossier complet, merci ' : 'Dossier bien reçu, ' }}{{ $dossier->first_name }} !</h2>
            <p>Un email de confirmation avec votre carte d'admission a été envoyé. Conservez votre code de dossier :</p>
            <div class="upac-dossier-code" x-data="{ copied: false }">
                <strong>{{ $dossier->code }}</strong>
                <button type="button" x-on:click="navigator.clipboard?.writeText('{{ $dossier->code }}'); copied = true; setTimeout(() => copied = false, 1800)">
                    <i class="ri-file-copy-line" x-show="! copied"></i><i class="ri-check-line" x-show="copied" x-cloak></i>
                    <span x-text="copied ? 'Copié' : 'Copier'">Copier</span>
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
                        <strong>Frais d'inscription réglés</strong>
                        <span>{{ number_format((float) $dossier->amount_paid, 2, ',', ' ') }} {{ $dossier->payment_currency }} · {{ \App\Models\Admission::PAYMENT_METHODS[$dossier->payment_method] ?? '' }} · {{ $dossier->paid_at?->format('d/m/Y à H:i') }}</span>
                        <span>Un reçu vous a été envoyé par email. Votre dossier va être étudié par le Service des Admissions.</span>
                    </div>
                </div>
            @elseif($waitingPayment)
                <div class="upac-dossier-status">
                    @if(! $this->waitingExpired)
                        <span class="upac-dossier-spinner" aria-hidden="true"></span>
                        <div>
                            <strong>{{ $dossier->payment_method === 'card' ? 'Confirmation du paiement en cours…' : 'Validez le paiement sur votre téléphone' }}</strong>
                            <span>
                                @if($dossier->payment_method === 'mobile_money')
                                    Une demande de {{ $fee }} a été envoyée au {{ $dossier->payment_phone }}. Saisissez votre code PIN pour confirmer.
                                @else
                                    Nous attendons la confirmation de FlexPay. Cette page se met à jour toute seule.
                                @endif
                            </span>
                        </div>
                    @else
                        <i class="ri-time-line"></i>
                        <div>
                            <strong>Paiement toujours en attente</strong>
                            <span>Nous n'avons pas encore reçu la confirmation. Si vous avez validé, elle arrivera sous peu et vous recevrez un reçu par email.</span>
                        </div>
                    @endif
                </div>
                <div class="upac-dossier-actions">
                    @if($this->waitingExpired)
                        <button type="button" wire:click="retryCheck" class="upac-dossier-btn"><i class="ri-refresh-line"></i> Vérifier à nouveau</button>
                    @endif
                    <button type="button" wire:click="stopWaiting" class="upac-dossier-btn is-ghost">Changer de moyen de paiement</button>
                </div>
            @else
                <div class="upac-dossier-status">
                    <i class="{{ $dossier->payment_status === 'failed' ? 'ri-close-circle-line' : 'ri-wallet-3-line' }}"></i>
                    <div>
                        <strong>{{ $dossier->payment_status === 'failed' ? 'Le paiement n\'a pas abouti' : 'Frais d\'inscription à régler : ' . $fee }}</strong>
                        <span>Votre dossier sera étudié dès réception des frais. Payez maintenant en ligne, ou plus tard au guichet de l'université avec votre code de dossier.</span>
                    </div>
                </div>
                @if($paymentAvailable)
                    <form wire:submit="payNow" class="upac-dossier-form">
                        @include('livewire.partials.admission-payment-fields')
                        <button type="submit" class="upac-dossier-btn is-pay" wire:loading.attr="disabled" wire:target="payNow">
                            <span wire:loading.remove wire:target="payNow"><i class="ri-lock-line"></i> Payer {{ $fee }}</span>
                            <span wire:loading wire:target="payNow">Envoi de la demande…</span>
                        </button>
                    </form>
                @endif
            @endif
        </div>
    @endif

    <div class="upac-dossier-foot">
        <button type="button" wire:click="nouveauDossier" class="upac-dossier-link"><i class="ri-add-line"></i> Déposer un autre dossier</button>
        <a href="{{ route('home') }}" class="upac-dossier-link">Retour à l'accueil</a>
    </div>
</div>
