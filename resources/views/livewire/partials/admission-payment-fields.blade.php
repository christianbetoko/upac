{{-- Choix du moyen de paiement des frais d'inscription (formulaire et écran de suivi). --}}
<div class="upac-pay-box">
    <div class="upac-pay-methods" role="radiogroup" aria-label="{{ __('Moyen de paiement') }}">
        <label class="upac-pay-method {{ $payment_method === 'mobile_money' ? 'is-active' : '' }}">
            <input type="radio" wire:model.live="payment_method" value="mobile_money">
            <i class="ri-smartphone-line" aria-hidden="true"></i>
            <span><strong>{{ __('Mobile Money') }}</strong><small>{{ __('M-Pesa, Orange Money, Airtel Money, Afrimoney') }}</small></span>
        </label>
        <label class="upac-pay-method {{ $payment_method === 'card' ? 'is-active' : '' }}">
            <input type="radio" wire:model.live="payment_method" value="card">
            <i class="ri-bank-card-line" aria-hidden="true"></i>
            <span><strong>{{ __('Carte bancaire') }}</strong><small>{{ __('Visa, Mastercard') }}</small></span>
        </label>
    </div>
    @error('payment_method') <span class="text-danger small d-block mt-2">{{ $message }}</span> @enderror

    @if($payment_method === 'mobile_money')
        <div class="upac-pay-phone">
            <label for="payment_phone">{{ __('Numéro Mobile Money qui va payer') }}</label>
            <div class="upac-pay-phone-field">
                <i class="ri-phone-line" aria-hidden="true"></i>
                <input id="payment_phone" type="tel" wire:model="payment_phone" placeholder="{{ $phone ?: 'Ex : 0812345678' }}" autocomplete="tel">
            </div>
            <small>{{ __('Laissez vide pour utiliser votre numéro de téléphone. Vous recevrez une demande de confirmation sur ce téléphone.') }}</small>
            @error('payment_phone') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
        </div>
    @else
        <p class="upac-pay-note"><i class="ri-shield-check-line" aria-hidden="true"></i> Vous serez redirigé(e) vers la page de paiement sécurisée FlexPay, puis ramené(e) ici.</p>
    @endif
</div>
